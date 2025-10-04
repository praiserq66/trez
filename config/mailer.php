<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require_once __DIR__ . '/../vendor/autoload.php';


function send_notification($name, $email, $message) {
$mail = new PHPMailer(true);
try {
$mail->isSMTP();
$mail->Host = getenv('SMTP_HOST');
$mail->Port = getenv('SMTP_PORT') ?: 587;
$mail->SMTPAuth = true;
$mail->Username = getenv('SMTP_USER');
$mail->Password = getenv('SMTP_PASS');
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;


$mail->setFrom(getenv('SMTP_FROM'), getenv('SMTP_FROMNAME') ?: 'Treznetwork');
$mail->addAddress(getenv('SMTP_TO'));


$mail->Subject = 'New Contact Form Submission';
$body = "A new contact form submission was received:\n\n".
"Name: $name\n".
"Email: $email\n".
"Message:\n$message";
$mail->Body = $body;


$mail->send();
return true;
} catch (Exception $e) {
error_log('Mailer Error: ' . $mail->ErrorInfo);
return false;
}
}