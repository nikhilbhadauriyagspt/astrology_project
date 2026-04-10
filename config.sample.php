<?php

/**
 * Global Configuration File Template
 * Rename this to config.php and fill in your credentials
 */

// 1. Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');

// 2. Prokerala API Credentials
define('PROKERALA_CLIENT_ID', 'your_prokerala_client_id');
define('PROKERALA_CLIENT_SECRET', 'your_prokerala_client_secret');

// Set to false for Live Production
define('PROKERALA_SANDBOX', true);

// 3. Application Paths
define('BASE_URL', 'http://localhost/astro-kausik/');
define('ROOT_PATH', __DIR__ . '/');

// 4. Timezone & Locale
date_default_timezone_set('Asia/Kolkata');

// 5. PayPal Configuration
define('PAYPAL_CLIENT_ID', 'your_paypal_client_id');
define('PAYPAL_CLIENT_SECRET', 'your_paypal_client_secret');
define('PAYPAL_MODE', 'sandbox'); // sandbox or live
define('PAYPAL_CURRENCY', 'USD');
define('DISPLAY_CURRENCY', 'INR');

// 6. SMTP Configuration (cPanel Webmail)
define('SMTP_HOST', 'your_smtp_host');
define('SMTP_USER', 'your_smtp_email');
define('SMTP_PASS', 'your_smtp_password');
define('SMTP_PORT', 465); // SSL
define('SMTP_SECURE', 'ssl');
define('ADMIN_EMAIL', 'your_admin_email');

// 7. Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 8. Session & Language Management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('USER_LANG', $_SESSION['user_lang'] ?? $_COOKIE['user_lang'] ?? null);

// Auto-load Core Classes
spl_autoload_register(function ($class_name) {
    $file = ROOT_PATH . 'src/' . str_replace('\\', '/', $class_name) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
