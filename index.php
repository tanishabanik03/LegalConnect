<?php require_once 'db.php';
$title = 'Home';
$res = $conn->query("SELECT l.*,u.name,u.email FROM lawyer_profiles l JOIN users u ON u.id=l.user_id WHERE l.approved=1 ORDER BY l.id DESC LIMIT 3");
include 'includes/header.php'; ?>
<section class="hero">
    <div><span class="eyebrow">LEGAL SUPPORT, MADE ACCESSIBLE</span>
        <h1>Find the right lawyer.<br><span class="gold">Move forward with clarity.</span></h1>
        <p>Connect with legal professionals, request a consultation and keep your matters organised in one convenient
            place.</p>
        <form class="search-panel" action="find-lawyer.php"><input name="q"
                placeholder="Search by name or legal issue"><select name="specialisation">
                <option value="">All practice areas</option>
                <?php foreach (['Criminal Law', 'Family Law', 'Corporate Law', 'Property Law', 'Civil Law', 'Cyber Law', 'Labour Law', 'Intellectual Property'] as $s)
                    echo '<option>' . e($s) . '</option>'; ?>
            </select><button class="btn btn-gold">Find a Lawyer</button></form>
    </div>
    <div class="hero-image"><img
            src="https://images.unsplash.com/photo-1589578527966-fdac0f44566c?auto=format&fit=crop&w=1200&q=88"
            alt="Lawyer working in a professional office"></div>
</section>
<section class="stats">
    <div><b>8+</b><span>Practice-ready profiles</span></div>
    <div><b>8</b><span>Legal specialisations</span></div>
    <div><b>24/7</b><span>Submit enquiries anytime</span></div>
    <div><b>1 place</b><span>Track your requests</span></div>
</section>
<section class="section">
    <div class="section-head"><span class="eyebrow">WHAT DO YOU NEED HELP WITH?</span>
        <h2>Explore legal practice areas</h2>
        <p>Start with the area that best describes your matter.</p>
    </div>
    <div class="grid">
        <?php foreach ([['Family & Divorce', 'Family matters, separation and custody'], ['Criminal Law', 'Criminal defence and legal proceedings'], ['Property Law', 'Property, tenancy and land matters'], ['Corporate Law', 'Business agreements and compliance'], ['Civil Law', 'Civil disputes and documentation'], ['Cyber Law', 'Online fraud, privacy and digital matters']] as $x): ?><a
                class="feature"
                href="find-lawyer.php?specialisation=<?= urlencode($x[0] === 'Family & Divorce' ? 'Family Law' : $x[0]) ?>">
                <h3><?= e($x[0]) ?></h3>
                <p class="muted"><?= e($x[1]) ?></p><span class="gold">Explore lawyers →</span>
            </a><?php endforeach; ?></div>
</section>
<section class="section section-tinted">
    <div class="section-head"><span class="eyebrow">MEET LEGAL PROFESSIONALS</span>
        <h2>Featured lawyers</h2>
        <p>Review practice areas, experience and consultation fees before sending a request.</p>
    </div>
    <div class="grid"><?php if ($res)
        while ($l = $res->fetch_assoc()): ?>
                <article class="card lawyer-card"><img
                        src="<?= e(lawyer_photo_url($l['photo'], 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=85')) ?>"
                        alt="Lawyer profile">
                    <div class="card-body">
                        <h3><?= e($l['name']) ?></h3><span class="tag"><?= e($l['specialisation']) ?></span>
                        <p class="muted"><?= e($l['city']) ?> · <?= e($l['experience']) ?> years experience</p>
                        <p><b>₹<?= number_format($l['fee']) ?></b> / consultation</p><a class="btn btn-dark"
                            href="find-lawyer.php">View profile & request</a>
                    </div>
                </article><?php endwhile; ?>
    </div>
    <div class="section-actions"><a class="btn btn-gold" href="find-lawyer.php">View all lawyers</a>
    </div>
</section>
<section class="section">
    <div class="split"><img
            src="https://images.unsplash.com/photo-1521791055366-0d553872125f?auto=format&fit=crop&w=1200&q=88"
            alt="Professional legal consultation">
        <div><span class="eyebrow">A SIMPLE PROCESS</span>
            <h2>Legal support in a few clear steps</h2>
            <p class="muted">Find a professional, explain what you need and follow the status of your consultation from
                your account.</p>
            <p>✓ Browse by legal specialisation and city</p>
            <p>✓ Send a private consultation request</p>
            <p>✓ Review approval and payment status</p>
            <p>✓ Keep track of case updates</p><a class="btn btn-gold" href="about.php#process">How it works</a>
        </div>
    </div>
</section>
<section class="section cta-section"><span class="eyebrow">TAKE THE NEXT
        STEP</span>
    <h2>A clearer way to connect with legal help</h2>
    <p>Explore lawyer profiles and send a consultation request when you are ready.</p><a class="btn btn-gold"
        href="find-lawyer.php">Find a Lawyer</a>
</section>
<?php include 'includes/footer.php'; ?>