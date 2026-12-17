<?php $title = $title ?? 'LegalConnect'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title) ?> | LegalConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=admin-sidebar-20261213">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <header class="topbar"><a class="brand" href="<?= BASE_URL ?>/index.php"><span
                class="brand-mark">⚖</span><span>Legal<span class="gold">Connect</span><small>YOUR LEGAL
                    PARTNER</small></span></a>
        <nav id="primary-navigation" aria-label="Primary navigation"><a href="<?= BASE_URL ?>/index.php"<?= ($title ?? '') === 'Home' ? ' class="active"' : '' ?>>Home</a><a href="<?= BASE_URL ?>/about.php"<?= ($title ?? '') === 'About Us' ? ' class="active"' : '' ?>>About Us</a><a
                href="<?= BASE_URL ?>/find-lawyer.php"<?= ($title ?? '') === 'Find Lawyer' ? ' class="active"' : '' ?>>Find Lawyer</a><a href="<?= BASE_URL ?>/contact.php"<?= ($title ?? '') === 'Contact Us' ? ' class="active"' : '' ?>>Contact Us</a>
        </nav>
        <div class="nav-actions"><?php if (logged_in()): ?><span class="welcome">Welcome,
                    <b><?= e($_SESSION['name']) ?></b></span><a class="btn btn-outline"
                    href="<?= BASE_URL ?>/<?= dashboard_url() ?>">Dashboard</a><a class="btn btn-dark"
                    href="<?= BASE_URL ?>/auth/logout.php">Logout</a><?php else: ?><button class="btn btn-outline"
                    data-modal="registerModal">Registration</button><button class="btn btn-dark" data-modal="loginModal">Log
                    In</button><?php endif; ?></div><button class="menu-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation">☰</button>
    </header>
    <main class="main-wrap" id="main-content"><?php show_flash(); ?>
        <?php if (!logged_in()): ?>
            <div class="modal" id="loginModal">
                <div class="modal-box"><button class="modal-close">×</button><span class="eyebrow">WELCOME BACK</span>
                    <h2>Log in to your account</h2>
                    <div class="role-tabs"><button class="active" data-role="client">Client</button><button
                            data-role="lawyer">Lawyer</button><button data-role="admin">Admin</button></div>
                    <form id="loginForm" method="post" action="<?= BASE_URL ?>/auth/login.php"><input type="hidden" name="role"
                            id="loginRole" value="client"><label>Email address</label><input type="email" name="email"
                            required placeholder="you@example.com"><label>Password</label><input type="password"
                            name="password" required placeholder="Enter password"><button class="btn btn-gold full">Log
                            In</button></form>
                    <div id="loginOtpPanel" class="hidden">
                        <div class="otp-notice" id="loginOtpMessage">A verification code has been sent to your email.</div>
                        <form id="loginOtpForm">
                            <label for="loginOtp">6-digit email verification code</label>
                            <input id="loginOtp" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
                            <button class="btn btn-gold full" type="submit">Verify &amp; Continue</button>
                            <button class="otp-back" type="button" id="loginOtpBack">← Back to login</button>
                        </form>
                    </div>
                    <div id="loginFeedback" class="hidden" role="alert" aria-live="polite"></div>
                </div>
            </div>
            <div class="modal" id="registerModal">
                <div class="modal-box"><button class="modal-close" type="button">×</button><span class="eyebrow">JOIN LEGALCONNECT</span>
                    <h2>Create your account</h2>
                    <div class="role-tabs" id="registerRoleTabs"><button class="active" type="button" data-register-role="client">Client</button><button
                            data-register-role="lawyer">Lawyer</button></div>
                    <form id="registerForm" method="post" action="<?= BASE_URL ?>/auth/register.php" enctype="multipart/form-data"><input
                            type="hidden" name="role" id="registerRole" value="client"><label>Full name</label><input
                            name="name" required><label>Email address</label><input type="email" name="email"
                            required><label>Phone number</label><input name="phone" required>
                        <div class="lawyer-only hidden"><label>Specialisation</label><select name="specialisation">
                                <option>Criminal Law</option>
                                <option>Family Law</option>
                                <option>Corporate Law</option>
                                <option>Property Law</option>
                                <option>Civil Law</option>
                                <option>Cyber Law</option>
                                <option>Labour Law</option>
                                <option>Intellectual Property</option>
                            </select><label>City</label><input name="city"><label>Years of experience</label><input
                                type="number" name="experience" min="0" value="1"><label>Consultation fee (₹)</label><input
                                type="number" name="fee" min="0" value="1000"></div><label>Password</label><input
                            type="password" name="password" minlength="8" required><button class="btn btn-gold full" type="submit">Create
                            Account</button>
                        <div class="google-auth-divider"><span>OR</span></div>
                        <a class="google-auth-button" href="<?= BASE_URL ?>/google_auth.php" aria-label="Continue with Google">
                            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="">
                            <span>Continue with Google</span>
                        </a>
                        <p class="small muted">Lawyer profiles are reviewed by the administrator before appearing publicly.
                        </p>
                    </form>
                    <div id="registerOtpPanel" class="hidden">
                        <div class="otp-notice" id="registerOtpMessage"></div>
                        <form id="registerOtpForm">
                            <label for="registerOtp">6-digit email verification code</label>
                            <input id="registerOtp" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required>
                            <button class="btn btn-gold full" type="submit">Verify email</button>
                        </form>
                    </div>
                    <div id="registerSuccess" class="hidden">
                        <div class="alert" id="registerSuccessMessage" role="status"></div>
                        <button class="btn btn-dark full" id="registerLoginButton" type="button">Continue to log in</button>
                    </div>
                    <div id="registerFeedback" class="hidden" role="alert" aria-live="polite"></div>
                </div>
            </div><?php endif; ?>