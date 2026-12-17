<?php
require_once '../db.php';
require_once '../includes/mailer.php';
require_role('client');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('client/dashboard.php');
check_csrf();
$bid = (int)($_POST['booking_id'] ?? 0); $oid = $_POST['razorpay_order_id'] ?? '';
$pid = $_POST['razorpay_payment_id'] ?? ''; $sig = $_POST['razorpay_signature'] ?? '';
$uid = $_SESSION['user_id'];
$s = $conn->prepare("SELECT p.id,p.amount,u.name client_name,u.email client_email,b.fee,l.name lawyer_name FROM payments p JOIN bookings b ON b.id=p.booking_id JOIN users u ON u.id=b.client_id JOIN users l ON l.id=b.lawyer_id WHERE p.booking_id=? AND b.client_id=? AND p.razorpay_order_id=? AND p.payment_status='Pending' LIMIT 1");
$s->bind_param('iis', $bid, $uid, $oid); $s->execute(); $p = $s->get_result()->fetch_assoc();
$expected = hash_hmac('sha256', $oid . '|' . $pid, RAZORPAY_KEY_SECRET);
if (!$p || !$pid || !$sig || !hash_equals($expected, $sig)) { flash('Payment verification failed. No successful payment was recorded.', 'error'); go('client/dashboard.php'); }
$s = $conn->prepare("UPDATE payments SET razorpay_payment_id=?,payment_status='Successful',paid_at=NOW() WHERE id=? AND payment_status='Pending'");
$s->bind_param('si', $pid, $p['id']); $s->execute();
if ($s->affected_rows === 1) {
    $html = '<h2>Payment confirmed – LegalConnect</h2><p>Hello '.e($p['client_name']).',</p><p>Your consultation booking has been successfully paid and confirmed.</p><p><b>Booking ID:</b> '.(int)$bid.'</p><p><b>Lawyer:</b> '.e($p['lawyer_name']).'</p><p><b>Amount paid:</b> ₹'.number_format((float)$p['amount'], 2).'</p><p><b>Payment ID:</b> '.e($pid).'</p><p>Thank you for using LegalConnect.</p>';
    if (!lc_send_mail($p['client_email'], 'Booking and payment confirmation – LegalConnect', $html)) {
        error_log('Payment confirmation email failed for booking '.$bid);
    }
}
flash('Payment verified successfully. A confirmation email has been sent to your registered email address.');
go('client/dashboard.php');
