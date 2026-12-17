<?php
function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function lawyer_photo_url($photo, $fallback)
{
    $photo = trim((string) $photo);
    if ($photo === '')
        return $fallback;
    if (preg_match('~^https?://~i', $photo))
        return $photo;
    return BASE_URL . '/uploads/lawyers/' . rawurlencode(basename($photo));
}
function logged_in()
{
    return isset($_SESSION['user_id']);
}
function role_is($r)
{
    return logged_in() && ($_SESSION['role'] ?? '') === $r;
}
function go($p)
{
    header('Location: ' . BASE_URL . '/' . $p);
    exit;
}
function require_role($r)
{
    if (!role_is($r)) {
        flash('Please sign in with the correct account.', 'error');
        go('index.php');
    }
}
function flash($m, $t = 'success')
{
    $_SESSION['flash'] = ['m' => $m, 't' => $t];
}
function show_flash()
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert ' . e($f['t']) . '">' . e($f['m']) . '</div>';
        unset($_SESSION['flash']);
    }
}
function csrf()
{
    if (empty($_SESSION['csrf']))
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function check_csrf()
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Session expired. Please go back and try again.');
    }
}
function dashboard_url()
{
    return match ($_SESSION['role'] ?? '') { 'admin' => 'admin/dashboard.php', 'lawyer' => 'lawyer/dashboard.php', 'client' => 'client/dashboard.php', default => 'index.php'};
}
function initials($name)
{
    $p = preg_split('/\s+/', trim($name));
    return strtoupper(substr($p[0] ?? 'L', 0, 1) . substr($p[1] ?? '', 0, 1));
}
