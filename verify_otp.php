<?php
require_once 'db.php';
require_once 'includes/mailer.php';
if (empty($_SESSION['lc_otp_hash']) || empty($_SESSION['lc_otp_purpose'])) {
    flash('Please start the sign-in or registration process again.', 'error');
    go('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['otp'] ?? '');
    if (time() > ($_SESSION['lc_otp_expiry'] ?? 0)) {
        $error = 'Your OTP has expired. Please start again.';
    } elseif (!password_verify($code, $_SESSION['lc_otp_hash'])) {
        $error = 'The OTP is incorrect. Please try again.';
    } else {
        $purpose = $_SESSION['lc_otp_purpose'];
        if ($purpose === 'register') {
            $uid = (int)$_SESSION['lc_pending_user_id'];
            $s = $conn->prepare('UPDATE users SET email_verified=1 WHERE id=?');
            $s->bind_param('i', $uid);
            $s->execute();
            $role = $_SESSION['lc_pending_role'];
            unset($_SESSION['lc_pending_user_id'], $_SESSION['lc_pending_role']);
            $message = $role === 'lawyer' ? 'Email verified. Your lawyer profile is awaiting administrator approval.' : 'Email verified. Your account is ready; please log in.';
            unset($_SESSION['lc_otp_hash'], $_SESSION['lc_otp_expiry'], $_SESSION['lc_otp_purpose'], $_SESSION['lc_otp_email'], $_SESSION['lc_otp_name']);
            flash($message);
            go('index.php');
        } elseif ($purpose === 'login') {
            $u = $_SESSION['lc_pending_login'];
            session_regenerate_id(true);
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['name'] = $u['name'];
            $_SESSION['role'] = $u['role'];
            unset($_SESSION['lc_pending_login'], $_SESSION['lc_otp_hash'], $_SESSION['lc_otp_expiry'], $_SESSION['lc_otp_purpose'], $_SESSION['lc_otp_email'], $_SESSION['lc_otp_name']);
            flash('Email verified. Welcome, ' . $u['name'] . '!');
            go(dashboard_url());
        }
    }
}
$title = 'Verify Email';
include 'includes/header.php';
?>
<section class="form-page"><h1>Verify your email</h1><p>We sent a 6-digit code to <?= e($_SESSION['lc_otp_email']) ?>. It is valid for 10 minutes.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="contact-card"><label>Verification OTP</label><input name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required><button class="btn btn-gold full">Verify OTP</button></form></section>
<?php include 'includes/footer.php'; ?>
