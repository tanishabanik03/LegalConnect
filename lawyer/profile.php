<?php require_once '../db.php';
require_role('lawyer');
$uid = $_SESSION['user_id'];
$s = $conn->prepare('SELECT * FROM lawyer_profiles WHERE user_id=?');
$s->bind_param('i', $uid);
$s->execute();
$p = $s->get_result()->fetch_assoc();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_profile'])) {
    check_csrf();
    $del = $conn->prepare("DELETE FROM users WHERE id=? AND role='lawyer'");
    $del->bind_param('i', $uid);
    $del->execute();
    session_unset();
    session_destroy();
    session_start();
    flash('Your lawyer account and profile have been deleted.');
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $sp = $_POST['specialisation'];
    $city = $_POST['city'];
    $exp = (int) $_POST['experience'];
    $fee = (float) $_POST['fee'];
    $qual = $_POST['qualification'];
    $desc = $_POST['description'];
    $photo = $p['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['photo']['size'] > 3 * 1024 * 1024) {
            flash('Use JPG, PNG or WEBP under 3 MB.', 'error');
            go('lawyer/profile.php');
        }
        $photo = 'lawyer_' . $uid . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../uploads/lawyers/' . $photo);
    }
    $u = $conn->prepare('UPDATE lawyer_profiles SET specialisation=?,city=?,experience=?,fee=?,qualification=?,description=?,photo=? WHERE user_id=?');
    $u->bind_param('ssidsssi', $sp, $city, $exp, $fee, $qual, $desc, $photo, $uid);
    $u->execute();
    flash('Your profile has been updated.');
    go('lawyer/profile.php');
}
$title = 'My Profile';
include '../includes/header.php'; ?>
<section class="form-page"><span class="eyebrow">MY PROFESSIONAL PROFILE</span>
    <h2>View and edit profile</h2>
    <form method="post" enctype="multipart/form-data"><?php csrf(); ?>
        <div class="form-grid">
            <div><label>Specialisation</label><input name="specialisation" value="<?= e($p['specialisation']) ?>"
                    required></div>
            <div><label>City</label><input name="city" value="<?= e($p['city']) ?>"></div>
            <div><label>Experience (years)</label><input type="number" name="experience" value="<?= $p['experience'] ?>">
            </div>
            <div><label>Consultation fee (₹)</label><input type="number" name="fee" value="<?= $p['fee'] ?>"></div>
        </div><label>Qualifications</label><input name="qualification" value="<?= e($p['qualification']) ?>"><label>About
            / profile description</label><textarea name="description"
            rows="5"><?= e($p['description']) ?></textarea><label>Profile image</label><input type="file" name="photo"
            accept="image/png,image/jpeg,image/webp"><button class="btn btn-gold full">Save Profile</button><a
            class="btn btn-outline full" href="dashboard.php">Back to Dashboard</a>
    </form>
    <form method="post"
        onsubmit="return confirm('Permanently delete your lawyer account and profile? This cannot be undone.')">
        <?php csrf(); ?><button class="btn full btn-danger" name="delete_profile"
            value="1">Delete My Profile</button></form>
</section><?php include '../includes/footer.php'; ?>