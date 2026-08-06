<?php
/**
 * AURA Restaurant Management System
 * Database Configuration
 */

declare(strict_types=1);

// -----------------------------
// Session
// -----------------------------
if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = session_save_path();

    if ($sessionPath === '' || !is_writable($sessionPath)) {
        $localSessionPath = __DIR__ . '/../tmp';

        if (!is_dir($localSessionPath)) {
            mkdir($localSessionPath, 0777, true);
        }

        session_save_path($localSessionPath);
    }

    session_start();
}

// -----------------------------
// Timezone
// -----------------------------
date_default_timezone_set('Asia/Kolkata');

// -----------------------------
// Database Credentials
// -----------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'aura_restaurant');
define('DB_USER', 'root');
define('DB_PASS', '');

// -----------------------------
// Base URL
// Change this if your folder name changes
// -----------------------------
define('BASE_URL', '/Codveda-Web-Development-Internship/Level-3/AURA_Restaurant_Management_System/');

// -----------------------------
// PDO Connection + App Bootstrap
// -----------------------------
try {

    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            phone VARCHAR(20),
            password VARCHAR(255) NOT NULL,
            role ENUM('admin','user') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS menu_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NOT NULL,
            name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            image VARCHAR(255),
            status ENUM('Available','Unavailable') DEFAULT 'Available',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reservations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            customer_name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            guests INT NOT NULL,
            reservation_date DATE NOT NULL,
            reservation_time TIME NOT NULL,
            special_request TEXT,
            status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            subject VARCHAR(200),
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $adminCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

    if ($adminCount === 0) {
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (:name, :email, :password, 'admin')
        ");

        $stmt->execute([
            ':name' => 'AURA Admin',
            ':email' => 'admin@aura.com',
            ':password' => password_hash('admin123', PASSWORD_DEFAULT)
        ]);
    }

} catch (PDOException $e) {

    die("Database Connection Failed. Please start MySQL in XAMPP and reload the page.");

}
?>
