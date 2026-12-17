<?php require_once '../db.php';
require_role('admin');
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $s = $conn->prepare("DELETE FROM users WHERE id=? AND role='lawyer'");
    $s->bind_param('i', $id);
    $s->execute();
    flash('Lawyer account and profile deleted.');
    go('admin/lawyers.php');
}
$rows = $conn->query("SELECT u.id,u.name,u.email,u.phone,u.status,l.specialisation,l.city,l.experience,l.fee,l.approved FROM users u LEFT JOIN lawyer_profiles l ON l.user_id=u.id WHERE u.role='lawyer' ORDER BY u.name");
$title = 'Manage Lawyers';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <div class="dash-head">
                    <div><span class="eyebrow">LAWYER MANAGEMENT</span>
                        <h2>Add and manage lawyers</h2>
                        <p class="muted">Create profiles, upload a photo, edit details, view or remove existing profiles.</p>
                    </div><a class="btn btn-gold" href="lawyer-form.php">+ Add Lawyer</a>
                </div>
                <div class="table-wrap">
                    <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Specialisation</th>
                <th>City</th>
                <th>Experience</th>
                <th>Fee</th>
                <th>Profile Status</th>
                <th>Actions</th>
            </tr><?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['name']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= e($r['specialisation']) ?></td>
                    <td><?= e($r['city']) ?></td>
                    <td><?= e($r['experience']) ?> yrs</td>
                    <td>₹<?= number_format($r['fee']) ?></td>
                    <td><?= $r['approved'] ? 'Approved' : 'Pending' ?></td>
                    <td class="actions"><a class="btn btn-outline btn-sm" href="lawyer-form.php?id=<?= $r['id'] ?>">Edit /
                            View</a><a class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this lawyer and related profile?')"
                            href="?delete=<?= $r['id'] ?>">Delete</a></td>
                </tr><?php endwhile; ?>
                    </table>
                </div>
                <p class="muted small">The seeded sample profiles are provided for demonstration. Replace them with verified real
                    profile information before public use.</p>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>