<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

// Get mitra data to delete foto
$stmt = $db->prepare('SELECT foto FROM mitra WHERE id = :id');
$stmt->execute(['id' => $id]);
$mitra = $stmt->fetch();

if ($mitra) {
    // Delete foto file
    $fotoPath = UPLOAD_DIR . $mitra['foto'];
    if (file_exists($fotoPath)) { unlink($fotoPath); }
    
    // Delete record
    $del = $db->prepare('DELETE FROM mitra WHERE id = :id');
    $del->execute(['id' => $id]);
}

header('Location: index.php?msg=deleted');
exit;
