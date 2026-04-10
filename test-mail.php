<?php
require_once 'config.php';

echo "<h2>Testing Email Delivery to: " . ADMIN_EMAIL . "</h2>";

$to = ADMIN_EMAIL;
$subject = "Test Email from Astro Website - " . date('Y-m-d H:i:s');
$body = "<h3>This is a test email.</h3>
         <p>If you see this, your email system is working correctly.</p>
         <p><strong>Time:</strong> " . date('d M Y, h:i A') . "</p>
         <hr>
         <p>Sent from your website: " . BASE_URL . "</p>";

if (\App\Services\SmtpSender::send($to, $subject, $body)) {
    echo "<h3 style='color:green;'>SUCCESS: Mail has been accepted by your server!</h3>";
    echo "<p>Please check your inbox (and Spam/Junk folder) for the message: <b>$subject</b></p>";
} else {
    echo "<h3 style='color:red;'>FAILED: Your server rejected the email.</h3>";
    echo "<p>Please check your cPanel mail logs or contact your host's support.</p>";
}
?>