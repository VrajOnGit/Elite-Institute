<?php
/**
 * Database connection using PDO.
 * Automatically boots and creates the database and tables if not already present.
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'elite_institute');

try {
    // Connect to MySQL server (without specifying DB name) to create database if not exists
    $pdo_init = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo_init->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create DB with UTF8 character set
    $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Connect to the specific database
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // Create admissions table if not exists
    $conn->exec("CREATE TABLE IF NOT EXISTS admissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        course VARCHAR(100) NOT NULL,
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Create admin_users table if not exists
    $conn->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    
    // Seed default admin user: admin / admin123 if table is empty
    $stmt = $conn->query("SELECT COUNT(*) FROM admin_users");
    if ($stmt->fetchColumn() == 0) {
        $defaultHash = password_hash('admin@123', PASSWORD_DEFAULT);
        $stmt_seed = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (:username, :password)");
        $stmt_seed->execute([
            ':username' => 'admin',
            ':password' => $defaultHash
        ]);
    }

    // Create rankers table if not exists
    $conn->exec("CREATE TABLE IF NOT EXISTS rankers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        department VARCHAR(100) NOT NULL,
        spi VARCHAR(20) NOT NULL,
        rank_title VARCHAR(50) NOT NULL,
        rank_order INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Seed default rankers if table is empty
    $stmt_rankers = $conn->query("SELECT COUNT(*) FROM rankers");
    if ($stmt_rankers->fetchColumn() == 0) {
        $seed_rankers = [
            ['Prajapati Henika', 'BCA Department', '10 / 10', 'GTU Rank 1', 1],
            ['Panchal Disha', 'BCA Department', '9.73 / 10', 'GTU Rank 2', 2],
            ['Shah Kanal', 'BCA Department', '9.45 / 10', 'GTU Rank 3', 3]
        ];
        $stmt_seed_r = $conn->prepare("INSERT INTO rankers (name, department, spi, rank_title, rank_order) VALUES (?, ?, ?, ?, ?)");
        foreach ($seed_rankers as $r) {
            $stmt_seed_r->execute($r);
        }
    }

    // Create gallery table if not exists
    $conn->exec("CREATE TABLE IF NOT EXISTS gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image_path VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Seed default gallery items if table is empty
    $stmt_gallery = $conn->query("SELECT COUNT(*) FROM gallery");
    if ($stmt_gallery->fetchColumn() == 0) {
        $seed_gallery = [
            ['Tech Hackathon 2026', 'A 24-hour coding marathon where students collaborated and engineered innovative digital solutions.', 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80'],
            ['Annual Cultural Fest 2026', 'A vibrant celebration of music, theater, and dance showcasing the diverse talents of Elite students.', 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=1200&q=80'],
            ['Cloud & AI Seminar 2026', 'Distinguished industry leaders and computer architects speaking on emergent paradigms in cloud and machine learning.', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80'],
            ['Sports Meet Championship', 'Elite students demonstrating teamwork, endurance, and sporting excellence during our annual athletics meet.', 'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=1200&q=80']
        ];
        $stmt_seed_g = $conn->prepare("INSERT INTO gallery (title, description, image_path) VALUES (?, ?, ?)");
        foreach ($seed_gallery as $g) {
            $stmt_seed_g->execute($g);
        }
    }

    // Create site_settings table if not exists
    $conn->exec("CREATE TABLE IF NOT EXISTS site_settings (
        setting_key VARCHAR(50) PRIMARY KEY,
        setting_value TEXT,
        setting_label VARCHAR(100) NOT NULL,
        category VARCHAR(50) DEFAULT 'general'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

    // Seed default site settings if table is empty
    $stmt_settings = $conn->query("SELECT COUNT(*) FROM site_settings");
    if ($stmt_settings->fetchColumn() == 0) {
        $seed_settings = [
            ['site_phone', '+91 7041662208', 'Phone Number', 'contact'],
            ['site_email', 'eliteinstitutebca@gmail.com', 'Email Address', 'contact'],
            ['site_address', 'B.V.D school campus, Ghanshyamnagar, Canal Road, Ghodasar, Ahmedabad, Gujarat - 380050', 'Campus Address', 'contact'],
            ['site_hours', '8:00 AM to 1:00 PM (Monday to Saturday)', 'Office Hours', 'contact'],
            ['site_whatsapp', '917041662208', 'WhatsApp Link Number', 'contact'],
            ['social_facebook', '#', 'Facebook URL', 'social'],
            ['social_twitter', '#', 'Twitter URL', 'social'],
            ['social_instagram', '#', 'Instagram URL', 'social'],
            ['social_linkedin', '#', 'LinkedIn URL', 'social'],
            ['map_embed_url', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d229.57045385942686!2d72.611605!3d22.9823473!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e85006022bccb%3A0x19bad0261245c599!2sELITE%20INSTITUTE!5e0!3m2!1sen!2sin!4v1781371962498!5m2!1sen!2sin', 'Google Maps Embed iframe URL', 'general'],
            ['stat_established', '2025', 'Year Established', 'stats'],
            ['stat_mentors', '3', 'Expert Mentors Count', 'stats'],
            ['stat_passing_rate', '100%', 'GTU Passing Rate', 'stats']
        ];
        $stmt_seed_s = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_label, category) VALUES (?, ?, ?, ?)");
        foreach ($seed_settings as $s) {
            $stmt_seed_s->execute($s);
        }
    }

    // Load all site settings
    $site_settings = [];
    $settings_stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
    while ($row = $settings_stmt->fetch()) {
        $site_settings[$row['setting_key']] = $row['setting_value'];
    }

    // Helper function to get setting
    if (!function_exists('get_setting')) {
        function get_setting($key, $default = '') {
            global $site_settings;
            return isset($site_settings[$key]) ? $site_settings[$key] : $default;
        }
    }

} catch (PDOException $e) {
    // In production, log error details and show user-friendly message.
    die("Database Connection / Bootstrap Failed: " . $e->getMessage());
}
?>
