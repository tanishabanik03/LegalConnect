<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$adminLinks = [
    ['dashboard.php', 'Dashboard'],
    ['lawyers.php', 'Lawyers'],
    ['users.php', 'Users'],
    ['bookings.php', 'Bookings'],
    ['payments.php', 'Payments'],
    ['messages.php', 'Messages'],
];
?>
<aside class="admin-sidebar">
    <div class="admin-sidebar-heading">
        <span class="admin-sidebar-kicker">LEGALCONNECT</span>
        <strong>Admin panel</strong>
        <span>Workspace</span>
    </div>
    <nav class="admin-sidebar-nav" aria-label="Admin navigation">
        <?php foreach ($adminLinks as [$page, $label]):
            $active = $currentPage === $page || ($page === 'lawyers.php' && $currentPage === 'lawyer-form.php');
            ?>
            <a href="<?= e($page) ?>"<?= $active ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-footer">
        <span class="admin-sidebar-user"><?= e($_SESSION['name'] ?? 'Administrator') ?></span>
        <a href="<?= BASE_URL ?>/index.php">Back to website</a>
    </div>
</aside>
