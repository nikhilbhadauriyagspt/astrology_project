<?php
require_once 'config.php';
use App\Database;

$db = Database::getInstance();
try {
    $db->query("ALTER TABLE leads ADD COLUMN payment_status ENUM('pending', 'paid') DEFAULT 'pending'");
    $db->query("ALTER TABLE leads ADD COLUMN amount DECIMAL(10,2) DEFAULT 0.00");
    $db->query("ALTER TABLE leads ADD COLUMN stripe_session_id VARCHAR(255) NULL");
    echo "<h1>Database Updated Successfully!</h1>";
} catch (Exception $e) {
    echo "Error or Already Updated: " . $e->getMessage();
}
?>