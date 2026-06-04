<?php
/**
 * Volten Mitra Web Generator - Main Router
 * 
 * Menerima slug dari .htaccess dan render landing page mitra.
 * URL: azman.web.id/{slug}
 */

// Jika tidak ada parameter mitra, tampilkan halaman default atau 404
if (!isset($_GET['mitra']) || empty(trim($_GET['mitra']))) {
    // Redirect ke halaman mitra utama atau tampilkan 404
    // Bisa diganti ke halaman utama jika mau
    require __DIR__ . '/404.php';
    exit;
}

// Sanitize slug
$slug = preg_replace('/[^a-zA-Z0-9\-]/', '', trim($_GET['mitra']));

if (empty($slug)) {
    require __DIR__ . '/404.php';
    exit;
}

// Load database config
require_once __DIR__ . '/config/database.php';

try {
    $db = getDB();
    
    // Query mitra by slug (only active)
    $stmt = $db->prepare('SELECT * FROM mitra WHERE slug = :slug AND is_active = 1 LIMIT 1');
    $stmt->execute(['slug' => $slug]);
    $mitra = $stmt->fetch();
    
    if (!$mitra) {
        // Mitra tidak ditemukan atau nonaktif
        require __DIR__ . '/404.php';
        exit;
    }
    
    // Render landing page template dengan data mitra
    require __DIR__ . '/template/landing.php';
    
} catch (Exception $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><title>Error</title></head><body>';
    echo '<h1>Terjadi Kesalahan</h1>';
    echo '<p>Silakan coba lagi nanti.</p>';
    echo '</body></html>';
}
