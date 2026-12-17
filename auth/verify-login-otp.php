<?php
require_once '../db.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['lc_pending_login']) || ($_SESSION['lc_otp_purpose'] ?? '') !== 'login') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Your sign-in session expired. Please start again.']);
    exit;
}
$code = trim($_POST['otp'] ?? '');
if (time() > (int) ($_SESSION['lc_otp_expiry'] ?? 0)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Your OTP has expired. Please sign in again.']);
    exit;
}
if (!preg_match('/^[0-9]{6}$/', $code) || !password_verify($code, $_SESSION['lc_otp_hash'] ?? '')) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'The OTP is incorrect. Please try again.']);
    exit;
}
$u = $_SESSION['lc_pending_login'];
session_regenerate_id(true);
$_SESSION['user_id'] = $u['id'];
$_SESSION['name'] = $u['name'];
$_SESSION['role'] = $u['role'];
foreach (['lc_pending_login', 'lc_otp_hash', 'lc_otp_expiry', 'lc_otp_purpose', 'lc_otp_email', 'lc_otp_name'] as $key)
    unset($_SESSION[$key]);
echo json_encode(['ok' => true, 'redirect' => BASE_URL . '/' . dashboard_url(), 'message' => 'Email verified. Welcome!']);
