<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $service = $_POST['service'] ?? '';
    $date = $_POST['date'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($phone) && !empty($date)) {
        $db = \App\Database::getInstance();
        $stmt = $db->prepare("INSERT INTO appointments (name, phone, email, service, appointment_date, message) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $phone, $email, $service, $date, $message])) {
            // Send Email Notification
            $to = ADMIN_EMAIL;
            $email_subject = "New Appointment Booking: $name";
            $email_body = "<h3>New Appointment Details</h3>
                          <p><strong>Name:</strong> $name</p>
                          <p><strong>Phone:</strong> $phone</p>
                          <p><strong>Email:</strong> $email</p>
                          <p><strong>Service:</strong> $service</p>
                          <p><strong>Preferred Date:</strong> $date</p>
                          <p><strong>Message:</strong><br>$message</p>";
            
            \App\Services\SmtpSender::send($to, $email_subject, $email_body);

            // Success - Redirect with success message
            header("Location: appointment.php?status=success");
        } else {
            // Error
            header("Location: appointment.php?status=error");
        }
    } else {
        header("Location: appointment.php?status=missing");
    }
} else {
    header("Location: index.php");
}
exit;
?>