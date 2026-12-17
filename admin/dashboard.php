<?php require_once '../db.php';
require_role('admin');
$title = 'Admin Dashboard';
$counts = [];
foreach (['users' => 'role="client"', 'lawyers' => 'role="lawyer"', 'bookings' => '1=1', 'payments' => '1=1'] as $t => $w) {
    $table = $t === 'lawyers' ? 'users' : $t;
    $r = $conn->query("SELECT COUNT(*) c FROM $table WHERE $w");
    $counts[$t] = $r->fetch_assoc()['c'];
}
$paid = $conn->query("SELECT COALESCE(SUM(amount),0) a FROM payments WHERE payment_status='Successful'")->fetch_assoc()['a'];
$recent = $conn->query('SELECT b.*,c.name client,l.name lawyer FROM bookings b JOIN users c ON c.id=b.client_id JOIN users l ON l.id=b.lawyer_id ORDER BY b.created_at DESC LIMIT 8');
include '../includes/header.php'; ?>
<section class="admin-page-shell">
    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <section class="dashboard">
                <div class="dash-head">
                    <div><span class="eyebrow">ADMINISTRATION</span>
                        <h2>Admin dashboard</h2>
                        <p class="muted">A clear overview of your legal services platform.</p>
                    </div>
                    <div class="admin-dashboard-date"><?= e(date('F j, Y')) ?></div>
                </div>
                <div class="dash-stats">
                    <div class="dash-stat"><b><?= $counts['users'] ?></b><span>Registered clients</span></div>
                    <div class="dash-stat"><b><?= $counts['lawyers'] ?></b><span>Lawyer accounts</span></div>
                    <div class="dash-stat"><b><?= $counts['bookings'] ?></b><span>Consultation requests</span></div>
                    <div class="dash-stat"><b>₹<?= number_format($paid, 2) ?></b><span>Successful payments</span></div>
                </div>
                <div class="admin-section-heading">
                    <div>
                        <h3>Recent consultation requests</h3>
                        <p class="muted">Latest activity across your platform.</p>
                    </div>
                    <a class="btn btn-gold" href="bookings.php">View all bookings</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Client</th>
                            <th>Lawyer</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Fee</th>
                        </tr><?php while ($r = $recent->fetch_assoc()): ?>
                            <tr>
                                <td><?= e($r['client']) ?></td>
                                <td><?= e($r['lawyer']) ?></td>
                                <td><?= e($r['consultation_date']) ?></td>
                                <td><?= e($r['status']) ?></td>
                                <td>₹<?= number_format($r['fee']) ?></td>
                            </tr><?php endwhile; ?>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section><?php include '../includes/footer.php'; ?>