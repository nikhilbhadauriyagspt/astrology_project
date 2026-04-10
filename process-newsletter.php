<?php
require_once 'config.php';

use App\Database;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
        exit;
    }

    $db = Database::getInstance();

    try {
        // Check if already exists
        $stmt = $db->prepare("SELECT id FROM newsletters WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'info', 'message' => 'You are already subscribed!']);
            exit;
        }

        // Insert new subscription
        $stmt = $db->prepare("INSERT INTO newsletters (email) VALUES (?)");
        $stmt->execute([$email]);

        echo json_encode(['status' => 'success', 'message' => 'Thank you for subscribing!']);
    } catch (Exception $e) {
        // If table doesn't exist, create it on the fly (Safety)
        if (strpos($e->getMessage(), "doesn't exist") !== false) {
             $db->query("CREATE TABLE IF NOT EXISTS newsletters (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(150) NOT NULL UNIQUE,
                status ENUM('active', 'unsubscribed') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            // Retry insert
            $stmt = $db->prepare("INSERT INTO newsletters (email) VALUES (?)");
            $stmt->execute([$email]);
            echo json_encode(['status' => 'success', 'message' => 'Thank you for subscribing!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Something went wrong. Please try again.']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
