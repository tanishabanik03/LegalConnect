<?php require_once '../db.php';
require_role('admin');
$rows = $conn->query('SELECT b.*,c.name client,l.name lawyer FROM bookings b JOIN users c ON c.id=b.client_id JOIN users l ON l.id=b.lawyer_id ORDER BY b.created_at DESC');
$title = 'All Bookings';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <h2>All consultation bookings</h2>
                <div class="table-wrap">
                    <table>
            <tr>
                <th>Client</th>
                <th>Lawyer</th>
                <th>Date</th>
                <th>Time</th>
                <th>Details</th>
                <th>Status</th>
                <th>Fee</th>
            </tr><?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['client']) ?></td>
                    <td><?= e($r['lawyer']) ?></td>
                    <td><?= e($r['consultation_date']) ?></td>
                    <td><?= e($r['consultation_time']) ?></td>
                    <td><?= e($r['details']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td>₹<?= number_format($r['fee']) ?></td>
                </tr><?php endwhile; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>