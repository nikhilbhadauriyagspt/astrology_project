<?php
require_once '../config.php';
require_once 'includes/auth_check.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $db = \App\Database::getInstance();
    $stmt = $db->prepare("DELETE FROM appointments WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: appointments.php?msg=deleted");
    } else {
        header("Location: appointments.php?msg=error");
    }
} else {
    header("Location: appointments.php");
}
exit;
