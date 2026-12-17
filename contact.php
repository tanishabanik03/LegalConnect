<?php
require_once 'db.php';
require_once 'includes/mailer.php';
$title = 'Contact Us';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? ''); $message = trim($_POST['message'] ?? '');
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$subject || !$message) {
        flash('Please complete every field with a valid email address.', 'error'); go('contact.php');
    }
    $s = $conn->prepare('INSERT INTO contact_messages(name,email,subject,message) VALUES(?,?,?,?)');
    $s->bind_param('ssss', $name, $email, $subject, $message); $s->execute();
    $safe = fn($v) => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    $html = '<h2>New LegalConnect contact message</h2><p><b>Name:</b> '.$safe($name).'</p><p><b>Email:</b> '.$safe($email).'</p><p><b>Subject:</b> '.$safe($subject).'</p><p><b>Message:</b><br>'.nl2br($safe($message)).'</p>';
    $sent = lc_send_mail(ADMIN_EMAIL, 'Contact form: '.$subject, $html, $email, $name);
    flash($sent ? 'Your message has been sent successfully.' : 'Your message was saved, but the email could not be delivered. Please contact the administrator about SMTP settings.', $sent ? 'success' : 'error');
    go('contact.php');
}
include 'includes/header.php'; ?>
<section class="hero">
    <div><span class="eyebrow">WE ARE HERE TO HELP</span>
        <h1>Contact <span class="gold">LegalConnect.</span></h1>
        <p>Send a message about your account, consultation request or general enquiry. Our team will help guide your next step.</p>
        <a class="btn btn-gold" href="#contact-form">Send a Message</a>
    </div>
    <div class="hero-image"><img
            src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=88"
            alt="Modern professional office"></div>
</section>
<section class="section" id="contact-form"><div class="split"><div><div class="contact-card"><h3>Get in touch</h3><p>✉ <?= e(ADMIN_EMAIL) ?></p><p>☎ +91 98765 43210</p><p>⌖ Kolkata, West Bengal, India</p><p>Mon – Sat · 9:00 AM – 6:00 PM</p></div><div class="feature" style="margin-top:18px"><h3>Private enquiries</h3><p class="muted">Please avoid sharing highly sensitive personal documents through the general contact form.</p></div></div>
<form class="contact-card" method="post"><?php csrf(); ?><h2>Send us a message</h2><label>Your name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Subject</label><input name="subject" required><label>Message</label><textarea name="message" rows="5" required></textarea><button class="btn btn-gold full">Send Message</button></form></div></section>
<section class="section section-tinted" style="text-align:center"><h2>Need to find a legal professional?</h2><p class="muted">Browse lawyer profiles and send a consultation request.</p><a class="btn btn-dark" href="find-lawyer.php">Find a Lawyer</a></section>
<?php include 'includes/footer.php'; ?>
