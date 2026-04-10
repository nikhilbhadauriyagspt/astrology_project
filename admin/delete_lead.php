<?php
require_once '../config.php';
require_once 'includes/auth_check.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $db = \App\Database::getInstance();
    $stmt = $db->prepare("DELETE FROM leads WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: leads.php?msg=deleted");
    } else {
        header("Location: leads.php?msg=error");
    }
} else {
    header("Location: leads.php");
}
exit;
