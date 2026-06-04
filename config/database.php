<?php
/**
 * Database Configuration
 * Volten Mitra Web Generator
 * 
 * EDIT KREDENSIAL DI BAWAH SESUAI CPANEL KAMU
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'oayfvfik_azman_volten');       // Ganti dengan nama database di cPanel
define('DB_USER', 'oayfvfik_azman_volten');     // Ganti dengan username database di cPanel
define('DB_PASS', '0eQ.4NY5(q4Tam');   // Ganti dengan password database di cPanel

// Base URL (tanpa trailing slash)
define('BASE_URL', 'https://azman.web.id');

// Upload directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/foto/');

// Max upload size (2MB)
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

// Allowed file types
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

/**
 * Get PDO Database Connection
 */
function getDB()
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Database connection failed. Please check config/database.php');
        }
    }
    return $pdo;
}
