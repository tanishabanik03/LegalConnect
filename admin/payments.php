<?php require_once '../db.php';
require_role('admin');
$rows = $conn->query('SELECT p.*,b.consultation_date,c.name client,l.name lawyer FROM payments p JOIN bookings b ON b.id=p.booking_id JOIN users c ON c.id=b.client_id JOIN users l ON l.id=b.lawyer_id ORDER BY p.created_at DESC');
$title = 'Payment Details';
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <h2>Payment details</h2>
                <div class="table-wrap">
                    <table>
            <tr>
                <th>Client</th>
                <th>Lawyer</th>
                <th>Booking Date</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Razorpay Payment ID</th>
                <th>Date</th>
            </tr><?php while ($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['client']) ?></td>
                    <td><?= e($r['lawyer']) ?></td>
                    <td><?= e($r['consultation_date']) ?></td>
                    <td>₹<?= number_format($r['amount'], 2) ?></td>
                    <td><?= e($r['payment_status']) ?></td>
                    <td><?= e($r['razorpay_payment_id']) ?></td>
                    <td><?= e($r['created_at']) ?></td>
                </tr><?php endwhile; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>