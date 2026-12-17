<?php require_once '../db.php';
require_role('lawyer');
$uid = $_SESSION['user_id'];
$s = $conn->prepare('SELECT * FROM lawyer_profiles WHERE user_id=?');
$s->bind_param('i', $uid);
$s->execute();
$profile = $s->get_result()->fetch_assoc();
$b = $conn->prepare('SELECT b.*,u.name AS client_name,u.email,u.phone FROM bookings b JOIN users u ON u.id=b.client_id WHERE b.lawyer_id=? ORDER BY b.created_at DESC');
$b->bind_param('i', $uid);
$b->execute();
$rows = $b->get_result();
$title = 'Lawyer Dashboard';
include '../includes/header.php'; ?>
<section class="dashboard">
    <div class="dash-head">
        <div><span class="eyebrow">LAWYER DASHBOARD</span>
            <h2>Welcome, <?= e($_SESSION['name']) ?></h2>
            <p class="muted">Review consultation requests and manage your professional profile.</p>
        </div><a class="btn btn-gold" href="profile.php">Edit My Profile</a>
    </div>
    <div class="dash-stats">
        <div class="dash-stat"><b><?= $rows->num_rows ?></b><span>Total requests</span></div>
        <div class="dash-stat"><b><?= e($profile['specialisation']) ?></b><span>Practice area</span></div>
        <div class="dash-stat"><b>₹<?= number_format($profile['fee']) ?></b><span>Consultation fee</span></div>
        <div class="dash-stat"><b><?= e($profile['city']) ?></b><span>Primary city</span></div>
    </div>
    <h3>Client consultation requests</h3>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Client</th>
                <th>Contact</th>
                <th>Date</th>
                <th>Time</th>
                <th>Matter</th>
                <th>Status</th>
                <th>Action</th>
            </tr><?php if ($rows->num_rows):
                while ($r = $rows->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($r['client_name']) ?></td>
                        <td><?= e($r['email']) ?><br><?= e($r['phone']) ?></td>
                        <td><?= e($r['consultation_date']) ?></td>
                        <td><?= e($r['consultation_time']) ?></td>
                        <td><?= e($r['details']) ?></td>
                        <td><span class="status"><?= e($r['status']) ?></span></td>
                        <td><?php if ($r['status'] === 'Pending'): ?>
                                <form class="actions" method="post" action="request-action.php"><?php csrf(); ?><input type="hidden"
                                        name="id" value="<?= $r['id'] ?>"><button class="btn btn-gold btn-sm" name="action"
                                        value="Accepted">Accept</button><button class="btn btn-outline btn-sm" name="action"
                                        value="Rejected">Reject</button></form><?php else: ?>—<?php endif; ?>
                        </td>
                    </tr><?php endwhile; else: ?>
                <tr>
                    <td colspan="7" class="empty">No client requests yet.</td>
                </tr><?php endif; ?>
        </table>
    </div>
    <div class="feature" style="margin-top:25px">
        <h3>Profile controls</h3>
        <p class="muted">You can view and update your public profile, consultation fee and profile photo.</p><a
            class="btn btn-dark" href="profile.php">View / Edit Profile</a>
    </div>
</section><?php include '../includes/footer.php'; ?>