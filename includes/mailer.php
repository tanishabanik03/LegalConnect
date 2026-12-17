<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../vendor/autoload.php';

function lc_mailer(): PHPMailer {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = MAIL_USERNAME;
    $mail->Password = MAIL_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = MAIL_PORT;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom(MAIL_USERNAME, MAIL_FROM_NAME);
    $mail->isHTML(true);
    return $mail;
}
function lc_send_mail(string $to, string $subject, string $html, ?string $replyEmail = null, ?string $replyName = null): bool {
    try {
        $mail = lc_mailer();
        $mail->addAddress($to);
        if ($replyEmail && filter_var($replyEmail, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($replyEmail, $replyName ?: '');
        }
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = trim(strip_tags(str_replace(['<br>', '<br/>', '</p>'], "\n", $html)));
        $mail->send();
        return true;
    } catch (Throwable $e) {
        error_log('LegalConnect mail error: ' . $e->getMessage());
        return false;
    }
}
function lc_send_otp(string $email, string $name, string $purpose): bool {
    $otp = (string) random_int(100000, 999999);
    $_SESSION['lc_otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
    $_SESSION['lc_otp_expiry'] = time() + 600;
    $_SESSION['lc_otp_purpose'] = $purpose;
    $_SESSION['lc_otp_email'] = $email;
    $_SESSION['lc_otp_name'] = $name;
    $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    return lc_send_mail($email, 'Your LegalConnect verification code',
        '<h2>Email verification</h2><p>Hello ' . $safeName . ',</p><p>Your one-time verification code is:</p><h1 style="letter-spacing:5px">' . $otp . '</h1><p>This code expires in 10 minutes. Do not share it.</p>');
}
