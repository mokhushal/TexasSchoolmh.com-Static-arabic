<?php
// Load Composer's autoloader
require 'vendor/autoload.php';

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Create an instance of PHPMailer
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();                                    // Set mailer to use SMTP
    $mail->Host       = 'smtp.gmail.com';             // Specify SMTP server
    $mail->SMTPAuth   = true;                           // Enable SMTP authentication
    $mail->Username   = 'support@magnumopus.in';       // SMTP username
    $mail->Password   = 'suppport@rirf23';                // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption, `PHPMailer::ENCRYPTION_SMTPS` for SSL
    $mail->Port       = 587;                            // TCP port to connect to

    //Recipients
    $mail->setFrom('support@magnumopus.in', 'Mailer');
    $mail->addAddress('khushal@magnumopus.in', 'Recipient Name');     // Add a recipient

    // Content
    $mail->isHTML(true);                                // Set email format to HTML
    $mail->Subject = 'Here is the subject';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    // Send the email
    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
