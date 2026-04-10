<?php
require_once 'config.php';

try {
    $db = \App\Database::getInstance();

    // 1. Create table if not exists
    $db->exec("CREATE TABLE IF NOT EXISTS `admin_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `email` VARCHAR(100),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Clear old admin and create new one with admin123
    $db->exec("DELETE FROM admin_users WHERE username = 'admin'");
    
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    echo "<div style='font-family:sans-serif; padding:20px; border:1px solid #ccc; border-radius:10px; width:400px; margin:50px auto; text-align:center;'>
            <h2 style='color:green;'>Success!</h2>
            <p>Admin user has been reset.</p>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> admin123</p>
            <hr>
            <a href='admin/login.php' style='display:inline-block; padding:10px 20px; background:#f37335; color:#fff; text-decoration:none; border-radius:5px;'>Go to Login</a>
            <p style='color:red; font-size:12px; margin-top:20px;'>Please delete 'fix_admin.php' after login.</p>
          </div>";

} catch (Exception $e) {
    echo "<div style='color:red; padding:20px;'>Error: " . $e->getMessage() . "<br>Make sure you have created the database 'astro_kausik_db' in phpMyAdmin.</div>";
}
?>