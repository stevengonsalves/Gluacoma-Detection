<?php
// Prevent direct access
if (!defined('BASE_PATH')) {
    die('Direct access not allowed');
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Check if using Composer or manual installation
if (file_exists('../vendor/autoload.php')) {
    // Composer installation
    require '../vendor/autoload.php';
} else {
    // Manual installation
    require_once '../libraries/PHPMailer/src/Exception.php';
    require_once '../libraries/PHPMailer/src/PHPMailer.php';
    require_once '../libraries/PHPMailer/src/SMTP.php';
}

/**
 * Send an email using PHPMailer
 *
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $body Email body (HTML)
 * @param string $name Recipient name
 * @return array [success, message]
 */
function send_email($to, $subject, $body, $name = '') {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        // Uncomment the line below for debugging
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        
        // Use SMTP for sending
        $mail->isSMTP();
        
        // SMTP settings - Update these with your email provider details
        $mail->Host       = 'smtp.gmail.com';  // SMTP server (e.g., smtp.gmail.com for Gmail)
        $mail->SMTPAuth   = true;              // Enable SMTP authentication
        $mail->Username   = 'soujanya0323@gmail.com'; // SMTP username
        $mail->Password   = 'xuns gmxl ggif xkma';    // SMTP password (app password for Gmail)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = 587;               // TCP port to connect to (587 for TLS)
        
        // Recipients
        $mail->setFrom(SITE_EMAIL, 'EyeCare'); // From email and name
        $mail->addAddress($to, $name);         // Add a recipient
        
        // Content
        $mail->isHTML(true);                   // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags(str_replace(['<br>', '</p>'], ["\n", "\n\n"], $body)); // Plain text version
        
        $mail->send();
        return [true, 'Email sent successfully'];
        
    } catch (Exception $e) {
        error_log("Failed to send email: {$mail->ErrorInfo}");
        return [false, "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
    }
}
