<?php
require_once 'config.php';
use App\Database;

$db = Database::getInstance();
try {
    $db->query("ALTER TABLE leads ADD COLUMN raw_response LONGTEXT NULL");
    echo "<h1>Database Updated: raw_response column added!</h1>";
} catch (Exception $e) {
    echo "Error or Already Updated: " . $e->getMessage();
}
?>