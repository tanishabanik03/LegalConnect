<?php require_once '../db.php';
require_role('admin');
$rows = $conn->query('SELECT * FROM contact_messages ORDER BY created_at DESC');
$title = 'Messages';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <h2>Contact messages</h2>
                <div class="table-wrap">
                    <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
            </tr><?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['name']) ?></td>
                    <td><?= e($r['email']) ?></td>
                    <td><?= e($r['subject']) ?></td>
                    <td><?= e($r['message']) ?></td>
                    <td><?= e($r['created_at']) ?></td>
                </tr><?php endwhile; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>