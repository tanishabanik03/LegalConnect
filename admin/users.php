<?php require_once '../db.php';
require_role('admin');
$rows = $conn->query('SELECT id,name,email,phone,role,status,created_at FROM users ORDER BY created_at DESC');
$title = 'Registered Users';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <h2>Registered users and lawyers</h2>
                <div class="table-wrap">
                    <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registered</th>
            </tr><?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['name']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= e($r['phone']) ?></td>
                    <td><?= e($r['role']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td><?= e($r['created_at']) ?></td>
                </tr><?php endwhile; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>