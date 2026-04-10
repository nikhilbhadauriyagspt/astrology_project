<?php
require_once '../config.php';
require_once 'includes/auth_check.php';

$db = \App\Database::getInstance();
$id = $_GET['id'] ?? null;

if ($id) {
    // Optional: Delete physical image file
    $stmt = $db->prepare("SELECT image FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
    if ($blog && $blog['image'] && file_exists("../" . $blog['image'])) {
        unlink("../" . $blog['image']);
    }

    $stmt = $db->prepare("DELETE FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: blogs.php");
exit;
