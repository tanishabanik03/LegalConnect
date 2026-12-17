<?php require_once '../db.php';
require_role('client');
$id = (int) ($_GET['booking'] ?? 0);
$uid = $_SESSION['user_id'];
$s = $conn->prepare("SELECT b.*,u.name lawyer FROM bookings b JOIN users u ON u.id=b.lawyer_id WHERE b.id=? AND b.client_id=? AND b.status='Accepted'");
$s->bind_param('ii', $id, $uid);
$s->execute();
$b = $s->get_result()->fetch_assoc();
if (!$b) {
    flash('Payment is available only for accepted bookings.', 'error');
    go('client/dashboard.php');
}
$s = $conn->prepare("SELECT id FROM payments WHERE booking_id=? AND payment_status='Successful'");
$s->bind_param('i', $id);
$s->execute();
if ($s->get_result()->num_rows) {
    flash('This booking is already paid.');
    go('client/dashboard.php');
}
if (str_contains(RAZORPAY_KEY_ID, 'REPLACE') || str_contains(RAZORPAY_KEY_SECRET, 'REPLACE')) {
    exit('Add your Razorpay test Key ID and Key Secret in config.php before testing payments.');
}
$amount = (int) round($b['fee'] * 100);
$payload = ['amount' => $amount, 'currency' => 'INR', 'receipt' => 'LC' . $id . '_' . time()];
$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET, CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_POSTFIELDS => json_encode($payload)]);
$response = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$order = json_decode($response, true);
if ($http < 200 || $http >= 300 || empty($order['id']))
    exit('Unable to create payment order. Check Razorpay credentials and try again.');
$s = $conn->prepare("INSERT INTO payments(booking_id,razorpay_order_id,amount,payment_status) VALUES(?,?,?,'Pending')");
$s->bind_param('isd', $id, $order['id'], $b['fee']);
$s->execute();
$title = 'Secure Payment';
include '../includes/header.php'; ?>
<section class="form-page" style="text-align:center"><span class="eyebrow">SECURE CHECKOUT</span>
    <h2>Complete consultation payment</h2>
    <p>Lawyer: <?= e($b['lawyer']) ?></p>
    <h2>₹<?= number_format($b['fee'], 2) ?></h2>
    <p class="muted">Your booking is accepted. Complete payment to confirm the consultation.</p><button id="payBtn"
        class="btn btn-gold full">Pay securely with Razorpay</button>
    <form id="verifyForm" method="post" action="verify.php"><?php csrf(); ?><input type="hidden" name="booking_id"
            value="<?= $id ?>"><input type="hidden" name="razorpay_order_id" value="<?= e($order['id']) ?>"><input
            type="hidden" name="razorpay_payment_id"><input type="hidden" name="razorpay_signature"></form>
</section>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>document.getElementById('payBtn').onclick = function () { let options = { key: <?= json_encode(RAZORPAY_KEY_ID) ?>, amount: <?= $amount ?>, currency: 'INR', name: 'LegalConnect', description: 'Legal consultation', order_id: <?= json_encode($order['id']) ?>, handler: function (r) { let f = document.getElementById('verifyForm'); f.querySelector('[name=razorpay_payment_id]').value = r.razorpay_payment_id; f.querySelector('[name=razorpay_signature]').value = r.razorpay_signature; f.submit(); }, theme: { color: '#756251' } }; new Razorpay(options).open(); };</script>
<?php include '../includes/footer.php'; ?>