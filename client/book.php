<?php require_once '../db.php';
require_role('client');
$lawyer = (int) ($_GET['lawyer'] ?? 0);
$s = $conn->prepare('SELECT u.name,l.* FROM users u JOIN lawyer_profiles l ON l.user_id=u.id WHERE u.id=? AND l.approved=1');
$s->bind_param('i', $lawyer);
$s->execute();
$l = $s->get_result()->fetch_assoc();
if (!$l) {
    flash('Lawyer profile not found.', 'error');
    go('find-lawyer.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $details = trim($_POST['details'] ?? '');
    if ($date < date('Y-m-d') || !$time || strlen($details) < 10) {
        flash('Choose a future date and provide a little more detail.', 'error');
    } else {
        $fee = (float) $l['fee'];
        $s = $conn->prepare('INSERT INTO bookings(client_id,lawyer_id,consultation_date,consultation_time,details,fee) VALUES(?,?,?,?,?,?)');
        $uid = $_SESSION['user_id'];
        $s->bind_param('iisssd', $uid, $lawyer, $date, $time, $details, $fee);
        $s->execute();
        flash('Consultation request sent to ' . $l['name'] . '.');
        go('client/dashboard.php');
    }
}
$title = 'Request Consultation';
include '../includes/header.php'; ?>
<section class="form-page"><span class="eyebrow">CONSULTATION REQUEST</span>
    <h2>Request a consultation</h2>
    <h3><?= e($l['name']) ?></h3>
    <p class="muted"><?= e($l['specialisation']) ?> · <?= e($l['city']) ?> · ₹<?= number_format($l['fee']) ?></p>
    <form method="post"><?php csrf(); ?><label>Preferred date</label><input type="date" name="date"
            min="<?= date('Y-m-d') ?>" required><label>Preferred time</label><input type="time" name="time"
            required><label>Briefly describe your matter</label><textarea name="details" rows="5" minlength="10"
            required></textarea><button class="btn btn-gold full">Send Request</button></form>
</section><?php include '../includes/footer.php'; ?>