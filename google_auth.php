<?php

session_start();

function googleOauthFailure($message, $details, $statusCode = 400)
{
    error_log('Google OAuth error: ' . $details);
    http_response_code($statusCode);
    echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    exit;
}

$config = require __DIR__ . '/google_oauth_config.php';
if (empty($config['client_id']) || empty($config['client_secret']) || empty($config['redirect_uri'])) {
    googleOauthFailure('Google sign-in is not configured. Please check the Google OAuth settings.', 'Google OAuth configuration is incomplete.', 503);
}

if (!function_exists('curl_init')) {
    googleOauthFailure('Google sign-in is unavailable because PHP cURL is not enabled.', 'PHP cURL extension is unavailable.', 500);
}

if (!isset($_GET['code'])) {
    if (isset($_GET['error'])) {
        googleOauthFailure('Google sign-in was cancelled or could not be completed.', 'Google returned an OAuth error.');
    }

    $state = bin2hex(random_bytes(32));
    $_SESSION['google_oauth_state'] = $state;

    $authorizationUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => $config['client_id'],
        'redirect_uri' => $config['redirect_uri'],
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $state,
        'prompt' => 'select_account'
    ]);

    header('Location: ' . $authorizationUrl, true, 302);
    exit;
}

$authorizationCode = $_GET['code'];
if (!is_string($authorizationCode) || $authorizationCode === '') {
    googleOauthFailure('Google sign-in could not be completed. Please try again.', 'Google authorization code was invalid.');
}

$expectedState = $_SESSION['google_oauth_state'] ?? '';
unset($_SESSION['google_oauth_state']);
$returnedState = $_GET['state'] ?? '';
if ($expectedState === '' || !is_string($returnedState) || !hash_equals($expectedState, $returnedState)) {
    googleOauthFailure('Google sign-in could not be verified. Please try again.', 'OAuth state validation failed.');
}

$tokenRequest = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($tokenRequest, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'code' => $authorizationCode,
        'client_id' => $config['client_id'],
        'client_secret' => $config['client_secret'],
        'redirect_uri' => $config['redirect_uri'],
        'grant_type' => 'authorization_code'
    ]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_TIMEOUT => 15
]);
$tokenResponse = curl_exec($tokenRequest);
$tokenHttpStatus = curl_getinfo($tokenRequest, CURLINFO_HTTP_CODE);
$tokenCurlError = curl_error($tokenRequest);
curl_close($tokenRequest);

if ($tokenResponse === false) {
    googleOauthFailure('Could not contact Google. Please try again.', $tokenCurlError, 502);
}
$tokenData = json_decode($tokenResponse, true);
if ($tokenHttpStatus < 200 || $tokenHttpStatus >= 300 || !is_array($tokenData) || empty($tokenData['access_token'])) {
    googleOauthFailure('Google sign-in failed. Please try again.', 'Google token exchange failed with HTTP ' . $tokenHttpStatus . '.', 502);
}

$profileRequest = curl_init('https://openidconnect.googleapis.com/v1/userinfo');
curl_setopt_array($profileRequest, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tokenData['access_token']],
    CURLOPT_TIMEOUT => 15
]);
$profileResponse = curl_exec($profileRequest);
$profileHttpStatus = curl_getinfo($profileRequest, CURLINFO_HTTP_CODE);
$profileCurlError = curl_error($profileRequest);
curl_close($profileRequest);

if ($profileResponse === false) {
    googleOauthFailure('Could not retrieve your Google profile. Please try again.', $profileCurlError, 502);
}
$profile = json_decode($profileResponse, true);
if ($profileHttpStatus < 200 || $profileHttpStatus >= 300 || !is_array($profile) || empty($profile['sub']) || empty($profile['email']) || empty($profile['email_verified']) || empty($profile['name'])) {
    googleOauthFailure('Google did not provide a verified email and profile. Please try another account.', 'Google profile response was incomplete or unverified.', 403);
}

require_once __DIR__ . '/db.php';
$email = strtolower(trim($profile['email']));
$sql = 'SELECT id, name, email, role, status FROM users WHERE email = ? LIMIT 1';
$stmt = $conn->prepare($sql);
if (!$stmt) {
    googleOauthFailure('Could not sign you in. Please try again later.', $conn->error, 500);
}
$stmt->bind_param('s', $email);
if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    googleOauthFailure('Could not sign you in. Please try again later.', $error, 500);
}
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    $name = trim($profile['name']);
    $randomPassword = bin2hex(random_bytes(32));
    $passwordHash = password_hash($randomPassword, PASSWORD_DEFAULT);
    // Google-created accounts use the existing LegalConnect client role and active status.
    $insertSql = "INSERT INTO users (name, email, password, role, status, email_verified) VALUES (?, ?, ?, 'client', 'active', 1)";
    $insertStmt = $conn->prepare($insertSql);
    if (!$insertStmt) {
        googleOauthFailure('Could not create your account. Please try again later.', $conn->error, 500);
    }
    $insertStmt->bind_param('sss', $name, $email, $passwordHash);
    if (!$insertStmt->execute()) {
        $error = $insertStmt->error;
        $insertStmt->close();
        googleOauthFailure('Could not create your account. Please try again later.', $error, 500);
    }
    $user = [
        'id' => $conn->insert_id,
        'name' => $name,
        'email' => $email,
        'role' => 'client',
        'status' => 'active'
    ];
    $insertStmt->close();
}

if ($user['status'] !== 'active') {
    googleOauthFailure('This account is not active. Please contact the administrator.', 'Google sign-in attempted for inactive account ' . $email . '.', 403);
}

$conn->close();
session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];

require_once __DIR__ . '/includes/functions.php';
header('Location: ' . BASE_URL . '/' . dashboard_url());
exit;
