<?php
require_once '../db.php';
header('Content-Type: application/json; charset=utf-8');

function register_otp_response(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
    || empty($_SESSION['lc_pending_user_id'])
    || ($_SESSION['lc_otp_purpose'] ?? '') !== 'register'
) {
    register_otp_response(['ok' => false, 'message' => 'Your registration session expired. Please start again.'], 400);
}

$code = trim($_POST['otp'] ?? '');
if (time() > (int)($_SESSION['lc_otp_expiry'] ?? 0)) {
    register_otp_response(['ok' => false, 'message' => 'Your verification code expired. Please contact support to continue.'], 400);
}
if (!preg_match('/^[0-9]{6}$/', $code) || !password_verify($code, $_SESSION['lc_otp_hash'] ?? '')) {
    register_otp_response(['ok' => false, 'message' => 'The verification code is incorrect. Please try again.'], 422);
}

$uid = (int)$_SESSION['lc_pending_user_id'];
$stmt = $conn->prepare('UPDATE users SET email_verified=1 WHERE id=?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$role = $_SESSION['lc_pending_role'] ?? 'client';
foreach (['lc_pending_user_id', 'lc_pending_role', 'lc_otp_hash', 'lc_otp_expiry', 'lc_otp_purpose', 'lc_otp_email', 'lc_otp_name'] as $key) {
    unset($_SESSION[$key]);
}

$message = $role === 'lawyer'
    ? 'Email verified. Your lawyer profile is awaiting administrator approval.'
    : 'Email verified. Your account is ready; please log in.';
register_otp_response(['ok' => true, 'message' => $message]);
