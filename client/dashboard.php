<?php require_once '../db.php';
require_role('client');
$title = 'My Bookings';
$uid = $_SESSION['user_id'];
$s = $conn->prepare("SELECT b.*,u.name AS lawyer_name,l.specialisation,p.payment_status FROM bookings b JOIN users u ON u.id=b.lawyer_id LEFT JOIN lawyer_profiles l ON l.user_id=u.id LEFT JOIN payments p ON p.booking_id=b.id WHERE b.client_id=? ORDER BY b.created_at DESC");
$s->bind_param('i', $uid);
$s->execute();
$rows = $s->get_result();
include '../includes/header.php'; ?>
<section class="dashboard">
    <div class="dash-head">
        <div><span class="eyebrow">CLIENT DASHBOARD</span>
            <h2>My consultation requests</h2>
            <p class="muted">Review request status and complete payment after acceptance.</p>
        </div><a class="btn btn-gold" href="../find-lawyer.php">Find a Lawyer</a>
    </div>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Lawyer</th>
                <th>Practice Area</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Action</th>
            </tr><?php if ($rows->num_rows):
                while ($b = $rows->fetch_assoc()): ?>
                    <tr>
                        <td><?= e($b['lawyer_name']) ?></td>
                        <td><?= e($b['specialisation']) ?></td>
                        <td><?= e($b['consultation_date']) ?></td>
                        <td><?= e($b['consultation_time']) ?></td>
                        <td><span class="status"><?= e($b['status']) ?></span></td>
                        <td><?= e($b['payment_status'] ?? 'Not paid') ?></td>
                        <td><?php if ($b['status'] === 'Accepted' && ($b['payment_status'] ?? '') !== 'Successful'): ?><a
                                    class="btn btn-gold btn-sm" href="../payment/pay.php?booking=<?= $b['id'] ?>">Pay
                                    ₹<?= number_format($b['fee']) ?></a><?php elseif ($b['payment_status'] === 'Successful'): ?><span
                                    class="tag">Paid</span><?php else: ?>—<?php endif; ?></td>
                    </tr><?php endwhile; else: ?>
                <tr>
                    <td colspan="7" class="empty">No consultation requests yet.</td>
                </tr><?php endif; ?>
        </table>
    </div>
    <div class="feature" style="margin-top:22px">
        <h3>Keep your matter details updated</h3>
        <p class="muted">Your lawyer may contact you using the details provided in your account.</p>
    </div>
</section><?php include '../includes/footer.php'; ?>