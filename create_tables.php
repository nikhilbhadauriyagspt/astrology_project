<?php
require_once 'config.php';
use App\Database;

$db = Database::getInstance();

try {
    // 1. Contact Queries Table
    $db->query("CREATE TABLE IF NOT EXISTS contact_queries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        phone VARCHAR(20),
        subject VARCHAR(150),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<h3>1. Table 'contact_queries' created successfully!</h3>";

    // 2. Blogs Table
    $db->query("CREATE TABLE IF NOT EXISTS blogs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        slug VARCHAR(255) UNIQUE,
        content TEXT,
        excerpt TEXT,
        image VARCHAR(255),
        category VARCHAR(50),
        author VARCHAR(100) DEFAULT 'Rajeev Kaushik',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<h3>2. Table 'blogs' created successfully!</h3>";

    // 3. Insert some initial blog data if empty
    $count = $db->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
    if ($count == 0) {
        $blogs = [
            ['Importance of Kundli Matching', 'importance-of-kundli-matching', 'Vedic insights on marriage.', 'Full content here...', 'assets/images/blog1.jpg', 'Marriage'],
            ['Planets and Career', 'planets-career', 'How Saturn affects your job.', 'Full content here...', 'assets/images/blog2.jpg', 'Career']
        ];
        foreach ($blogs as $b) {
            $stmt = $db->prepare("INSERT INTO blogs (title, slug, excerpt, content, image, category) VALUES (?,?,?,?,?,?)");
            $stmt->execute($b);
        }
        echo "<h3>3. Initial blog data inserted!</h3>";
    }

    echo "<br><a href='admin/index.php' style='padding:10px 20px; background:#f37335; color:#fff; text-decoration:none; border-radius:5px;'>Go to Admin Dashboard</a>";

} catch (Exception $e) {
    echo "<h2 style='color:red;'>Error creating tables:</h2> " . $e->getMessage();
}
