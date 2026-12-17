<?php require_once '../db.php';
require_role('admin');
$id = (int) ($_GET['id'] ?? 0);
$u = ['name' => '', 'email' => '', 'phone' => ''];
$p = ['specialisation' => '', 'city' => '', 'experience' => 0, 'fee' => 1000, 'qualification' => '', 'description' => '', 'photo' => '', 'approved' => 1];
if ($id) {
    $s = $conn->prepare("SELECT u.*,l.* FROM users u JOIN lawyer_profiles l ON l.user_id=u.id WHERE u.id=? AND u.role='lawyer'");
    $s->bind_param('i', $id);
    $s->execute();
    $data = $s->get_result()->fetch_assoc();
    if ($data) {
        $u = $data;
        $p = $data;
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $sp = $_POST['specialisation'];
    $city = $_POST['city'];
    $exp = (int) $_POST['experience'];
    $fee = (float) $_POST['fee'];
    $qual = $_POST['qualification'];
    $desc = $_POST['description'];
    $approved = isset($_POST['approved']) ? 1 : 0;
    $photo = $p['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['photo']['size'] > 3 * 1024 * 1024) {
            flash('Invalid image. Use JPG, PNG or WEBP under 3 MB.', 'error');
            go('admin/lawyer-form.php' . ($id ? '?id=' . $id : ''));
        }
        $photo = 'lawyer_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../uploads/lawyers/' . $photo)) {
            flash('Could not save the uploaded image. Check that the lawyer uploads folder is writable.', 'error');
            go('admin/lawyer-form.php' . ($id ? '?id=' . $id : ''));
        }
    }
    if ($id) {
        $s = $conn->prepare("UPDATE users SET name=?,email=?,phone=? WHERE id=? AND role='lawyer'");
        $s->bind_param('sssi', $name, $email, $phone, $id);
        $s->execute();
        $s = $conn->prepare('UPDATE lawyer_profiles SET specialisation=?,city=?,experience=?,fee=?,qualification=?,description=?,photo=?,approved=? WHERE user_id=?');
        $s->bind_param('ssidsssii', $sp, $city, $exp, $fee, $qual, $desc, $photo, $approved, $id);
        $s->execute();
    } else {
        $password = password_hash('Lawyer@123', PASSWORD_DEFAULT);
        $role = 'lawyer';
        $status = 'active';
        $s = $conn->prepare('INSERT INTO users(name,email,phone,password,role,status) VALUES(?,?,?,?,?,?)');
        $s->bind_param('ssssss', $name, $email, $phone, $password, $role, $status);
        $s->execute();
        $id = $conn->insert_id;
        $s = $conn->prepare('INSERT INTO lawyer_profiles(user_id,specialisation,city,experience,fee,qualification,description,photo,approved) VALUES(?,?,?,?,?,?,?,?,?)');
        $s->bind_param('issidsssi', $id, $sp, $city, $exp, $fee, $qual, $desc, $photo, $approved);
        $s->execute();
    }
    flash('Lawyer profile saved.');
    go('admin/lawyers.php');
}
$title = $id ? 'Edit Lawyer' : 'Add Lawyer';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="form-page"><span class="eyebrow">LAWYER DIRECTORY MANAGEMENT</span>
                <h2><?= $id ? 'View / Edit Lawyer' : 'Add a new lawyer' ?></h2>
                <form method="post" enctype="multipart/form-data"><?php csrf(); ?>
                    <div class="form-grid">
                        <div><label>Full name</label><input name="name" value="<?= e($u['name']) ?>" required></div>
                        <div><label>Email</label><input type="email" name="email" value="<?= e($u['email']) ?>" required></div>
                        <div><label>Phone</label><input name="phone" value="<?= e($u['phone']) ?>"></div>
                        <div><label>Specialisation</label><input name="specialisation" value="<?= e($p['specialisation']) ?>"
                                required></div>
                        <div><label>City</label><input name="city" value="<?= e($p['city']) ?>"></div>
                        <div><label>Experience</label><input type="number" name="experience" value="<?= $p['experience'] ?>"></div>
                        <div><label>Consultation fee (₹)</label><input type="number" name="fee" value="<?= $p['fee'] ?>"></div>
                        <div><label>Profile image</label><input type="file" name="photo" accept="image/*"></div>
                    </div><label>Qualifications</label><input name="qualification"
                        value="<?= e($p['qualification']) ?>"><label>Description</label><textarea name="description"
                        rows="4"><?= e($p['description']) ?></textarea><label><input type="checkbox" name="approved" value="1"
                            style="width:auto" <?= $p['approved'] ? 'checked' : '' ?>> Approve public profile</label><button
                        class="btn btn-gold full">Save Lawyer</button><a class="btn btn-outline full" href="lawyers.php">Cancel</a>
                </form>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>