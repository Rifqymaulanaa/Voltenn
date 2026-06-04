<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $db->prepare('UPDATE mitra SET is_active = IF(is_active=1, 0, 1) WHERE id = :id');
$stmt->execute(['id' => $id]);

header('Location: index.php?msg=toggled');
exit;
