<?php require_once 'db.php';
$title = 'About Us';
include 'includes/header.php'; ?>
<section class="hero">
    <div><span class="eyebrow">ABOUT LEGALCONNECT</span>
        <h1>Bringing people and legal professionals closer.</h1>
        <p>We make the first steps of finding legal support more organised, understandable and accessible.</p><a
            class="btn btn-gold" href="find-lawyer.php">Explore Lawyers</a>
    </div>
    <div class="hero-image"><img
            src="https://i.pinimg.com/736x/01/e2/46/01e246d22cc564773321a94f6455102e.jpg"
            alt="Legal professionals meeting"></div>
</section>
<section class="section">
    <div class="section-head"><span class="eyebrow">OUR PURPOSE</span>
        <h2>Legal support should feel easier to approach</h2>
        <p>LegalConnect provides a convenient place to discover lawyer profiles and manage consultation requests.</p>
    </div>
    <div class="grid">
        <div class="feature">
            <h3>Accessible discovery</h3>
            <p class="muted">Search profiles using specialisation, city and experience.</p>
        </div>
        <div class="feature">
            <h3>Clear communication</h3>
            <p class="muted">Share a short description of your matter with a lawyer.</p>
        </div>
        <div class="feature">
            <h3>Organised follow-up</h3>
            <p class="muted">Review request, payment and case progress from your dashboard.</p>
        </div>
    </div>
</section>
<section class="section section-tinted" id="process">
    <div class="section-head"><span class="eyebrow">HOW IT WORKS</span>
        <h2>From search to consultation</h2>
    </div>
    <div class="grid">
        <div class="feature">
            <h3>01 · Browse</h3>
            <p class="muted">Choose a practice area and review lawyer profiles.</p>
        </div>
        <div class="feature">
            <h3>02 · Request</h3>
            <p class="muted">Sign in and submit your preferred date and matter summary.</p>
        </div>
        <div class="feature">
            <h3>03 · Confirm</h3>
            <p class="muted">The lawyer reviews the request and accepts or declines it.</p>
        </div>
        <div class="feature">
            <h3>04 · Pay & follow</h3>
            <p class="muted">Once accepted, complete the consultation payment and follow updates.</p>
        </div>
    </div>
</section>
<section class="section">
    <div class="split">
        <div><span class="eyebrow">FOR CLIENTS AND LAWYERS</span>
            <h2>One platform, two helpful dashboards</h2>
            <p class="muted">Clients can manage bookings and payments. Lawyers can review consultation requests,
                maintain their professional profile and keep client matters organised.</p>
        </div><img src="https://i.pinimg.com/736x/03/80/77/03807784004e84b26e05a7a1ca1905ef.jpg"
            alt="Client and lawyer reviewing work together">
    </div>
</section>
<section class="section section-tinted" id="faq">
    <div class="section-head">
        <h2>Frequently asked questions</h2>
    </div>
    <div class="grid">
        <div class="feature">
            <h3>Can I browse without an account?</h3>
            <p class="muted">Yes. You can browse public lawyer profiles. Sign-in is needed to send a consultation
                request.</p>
        </div>
        <div class="feature">
            <h3>When do I pay?</h3>
            <p class="muted">Payment becomes available after the lawyer accepts your request.</p>
        </div>
        <div class="feature">
            <h3>Is a legal outcome guaranteed?</h3>
            <p class="muted">No. Outcomes depend on the facts and applicable law. A platform listing is not a guarantee
                or legal advice.</p>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>