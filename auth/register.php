<?php
require_once '../db.php';
require_once '../includes/mailer.php';
header('Content-Type: application/json; charset=utf-8');
function register_response(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') register_response(['ok' => false, 'message' => 'Invalid request.'], 405);
$role = $_POST['role'] ?? 'client';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$pass = $_POST['password'] ?? '';
if (!in_array($role, ['client', 'lawyer'], true) || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
    register_response(['ok' => false, 'message' => 'Please complete all fields. Password must be at least 8 characters.'], 422);
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
$conn->begin_transaction();
try {
    $status = 'active';
    $verified = 0;
    $s = $conn->prepare('INSERT INTO users(name,email,phone,password,role,status,email_verified) VALUES(?,?,?,?,?,?,?)');
    $s->bind_param('sssssss', $name, $email, $phone, $hash, $role, $status, $verified);
    $s->execute();
    $uid = $conn->insert_id;
    if ($role === 'lawyer') {
        $sp = $_POST['specialisation'] ?? 'General Practice'; $city = $_POST['city'] ?? '';
        $exp = (int)($_POST['experience'] ?? 0); $fee = (float)($_POST['fee'] ?? 1000);
        $qual = 'To be updated'; $desc = 'Profile details will be updated by the advocate.';
        $p = $conn->prepare('INSERT INTO lawyer_profiles(user_id,specialisation,city,experience,fee,qualification,description,approved) VALUES(?,?,?,?,?,?,?,0)');
        $p->bind_param('issidss', $uid, $sp, $city, $exp, $fee, $qual, $desc); $p->execute();
    }
    $conn->commit();
    $_SESSION['lc_pending_user_id'] = $uid;
    $_SESSION['lc_pending_role'] = $role;
    if (!lc_send_otp($email, $name, 'register')) {
        foreach (['lc_pending_user_id', 'lc_pending_role', 'lc_otp_hash', 'lc_otp_expiry', 'lc_otp_purpose', 'lc_otp_email', 'lc_otp_name'] as $key) {
            unset($_SESSION[$key]);
        }
        register_response(['ok' => false, 'message' => 'Your account was created, but we could not send the verification code. Please contact support before trying again.'], 503);
    }
    register_response(['ok' => true, 'otp_required' => true, 'message' => 'A 6-digit verification code has been sent to ' . $email . '.']);
} catch (Throwable $e) {
    $conn->rollback();
    error_log('Registration error: '.$e->getMessage());
    register_response(['ok' => false, 'message' => 'This email may already be registered, or registration could not be completed.'], 409);
}
