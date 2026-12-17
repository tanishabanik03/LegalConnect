<?php
require_once '../db.php';
require_once '../includes/mailer.php';
header('Content-Type: application/json; charset=utf-8');
function login_response(array $data, int $status=200): never {
    http_response_code($status); echo json_encode($data); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') login_response(['ok'=>false,'message'=>'Invalid request.'],405);
$role = $_POST['role'] ?? '';
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
if (!in_array($role, ['client','lawyer','admin'], true)) login_response(['ok'=>false,'message'=>'Choose a valid account type.'],422);
$s=$conn->prepare('SELECT id,name,email,password,role,status,email_verified FROM users WHERE email=? AND role=? LIMIT 1');
$s->bind_param('ss',$email,$role); $s->execute(); $u=$s->get_result()->fetch_assoc();
if (!$u || !password_verify($pass,$u['password']) || $u['status']!=='active') login_response(['ok'=>false,'message'=>'Login details are incorrect or this account is not active.'],401);
if ($role==='lawyer') {
  $p=$conn->prepare('SELECT approved FROM lawyer_profiles WHERE user_id=?'); $p->bind_param('i',$u['id']); $p->execute(); $pr=$p->get_result()->fetch_assoc();
  if (!$pr || !(int)$pr['approved']) login_response(['ok'=>false,'message'=>'Your lawyer profile is awaiting administrator approval.'],403);
  session_regenerate_id(true); $_SESSION['user_id']=(int)$u['id']; $_SESSION['name']=$u['name']; $_SESSION['role']='lawyer';
  login_response(['ok'=>true,'redirect'=>BASE_URL.'/lawyer/dashboard.php','message'=>'Signed in successfully.']);
}
if ((int)$u['email_verified']!==1) login_response(['ok'=>false,'message'=>'Please verify your email address before signing in.'],403);
$_SESSION['lc_pending_login']=['id'=>(int)$u['id'],'name'=>$u['name'],'role'=>$u['role']];
if (!lc_send_otp($u['email'],$u['name'],'login')) { unset($_SESSION['lc_pending_login']); login_response(['ok'=>false,'message'=>'We could not send the OTP. Check the SMTP settings in config.php and try again.'],503); }
login_response(['ok'=>true,'otp_required'=>true,'message'=>'A 6-digit verification code has been sent to '.$u['email'].'.']);
