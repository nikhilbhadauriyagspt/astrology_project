<?php
require_once 'config.php';
use App\Database;

try {
    $db = Database::getInstance();
    $db->query("DELETE FROM api_tokens");
    echo "<h1>Success! Old API tokens cleared.</h1>";
    echo "<p>Now the website will use your NEW credentials to get a fresh token.</p>";
    echo "<a href='index.php'>Go to Home Page</a>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>