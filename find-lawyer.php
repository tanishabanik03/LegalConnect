<?php require_once 'db.php';
$title = 'Find Lawyer';
$q = trim($_GET['q'] ?? '');
$sp = trim($_GET['specialisation'] ?? '');
$city = trim($_GET['city'] ?? '');
$sql = "SELECT l.*,u.name FROM lawyer_profiles l JOIN users u ON u.id=l.user_id WHERE l.approved=1";
$types = '';
$vals = [];
if ($q !== '') {
    $sql .= ' AND (u.name LIKE ? OR l.specialisation LIKE ? OR l.description LIKE ?)';
    $v = "%$q%";
    $types .= 'sss';
    array_push($vals, $v, $v, $v);
}
if ($sp !== '') {
    $sql .= ' AND l.specialisation LIKE ?';
    $types .= 's';
    $vals[] = "%$sp%";
}
if ($city !== '') {
    $sql .= ' AND l.city LIKE ?';
    $types .= 's';
    $vals[] = "%$city%";
}
$sql .= ' ORDER BY u.name';
$st = $conn->prepare($sql);
if ($types)
    $st->bind_param($types, ...$vals);
$st->execute();
$lawyers = $st->get_result();
include 'includes/header.php'; ?>
<section class="hero">
    <div><span class="eyebrow">LAWYER DIRECTORY</span>
        <h1>Find a lawyer for <span class="gold">your matter.</span></h1>
        <p>Filter by name, practice area or city to explore approved legal professionals and consultation options.</p>
        <a class="btn btn-gold" href="#lawyer-directory">Explore Lawyer Profiles</a>
    </div>
    <div class="hero-image"><img
            src="https://i.pinimg.com/1200x/bb/30/26/bb3026bc34bf71d7d2e9716814d52988.jpg"
            alt="Professional reviewing legal documents"></div>
</section>
<section class="section" id="lawyer-directory">
    <form class="filter-row"><input class="form-control" name="q" value="<?= e($q) ?>"
            placeholder="Name or keyword"><select name="specialisation">
            <option value="">All specialisations</option>
            <?php foreach (['Criminal Law', 'Family Law', 'Corporate Law', 'Property Law', 'Civil Law', 'Cyber Law', 'Labour Law', 'Intellectual Property'] as $s): ?>
                <option <?= ($sp === $s ? 'selected' : '') ?>><?= e($s) ?></option><?php endforeach; ?>
        </select><input class="form-control" name="city" value="<?= e($city) ?>" placeholder="City"><button
            class="btn btn-gold">Apply Filters</button><a class="btn btn-outline" href="find-lawyer.php">Clear</a>
    </form>
    <div class="grid"><?php if ($lawyers->num_rows):
        while ($l = $lawyers->fetch_assoc()): ?>
                <article class="card lawyer-card"><img
                        src="<?= e(lawyer_photo_url($l['photo'], 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=85')) ?>"
                        alt="Lawyer">
                    <div class="card-body">
                        <h3><?= e($l['name']) ?></h3><span class="tag"><?= e($l['specialisation']) ?></span>
                        <p class="muted"><?= e($l['city']) ?> · <?= e($l['experience']) ?> years</p>
                        <p><?= e($l['qualification']) ?></p>
                        <p class="muted"><?= e($l['description']) ?></p><b>₹<?= number_format($l['fee']) ?> / consultation</b>
                        <p><a class="btn btn-dark" href="<?= BASE_URL ?>/client/book.php?lawyer=<?= $l['user_id'] ?>">Request
                                Consultation</a></p>
                    </div>
                </article><?php endwhile; else: ?>
            <div class="empty">No approved lawyers match these filters yet.</div><?php endif; ?>
    </div>
</section><?php include 'includes/footer.php'; ?>