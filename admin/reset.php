<?php
/**
 * DIAGNOSTIC & RESET TOOL
 * Upload ke server, buka di browser sekali, lalu HAPUS file ini!
 * URL: azman.web.id/admin/reset.php
 */

// Proteksi sederhana
$secret = $_GET['key'] ?? '';
if ($secret !== 'resetvolten2026') {
    die('Akses ditolak. Tambahkan ?key=resetvolten2026 di URL.');
}

require_once __DIR__ . '/../config/database.php';

$messages = [];
$errors = [];

try {
    $db = getDB();
    $messages[] = "✅ Koneksi database BERHASIL.";

    // Cek isi tabel admin
    $rows = $db->query("SELECT id, username, password, created_at FROM admin")->fetchAll();
    $messages[] = "📋 Jumlah akun admin di database: " . count($rows);

    foreach ($rows as $r) {
        $isHash = (substr($r['password'], 0, 4) === '$2y$');
        $messages[] = "👤 ID:{$r['id']} | Username: <strong>{$r['username']}</strong> | Password adalah hash bcrypt: " . ($isHash ? '✅ Ya' : '❌ BUKAN HASH (ini masalahnya!)');
    }

    // Reset / insert akun admin baru dengan password yang benar
    $newHash = password_hash('volten2026', PASSWORD_BCRYPT);
    
    // Hapus semua admin lama dan buat baru yang bersih
    $db->exec("DELETE FROM admin");
    $stmt = $db->prepare("INSERT INTO admin (username, password) VALUES ('admin', ?)");
    $stmt->execute([$newHash]);
    
    $messages[] = "🔄 Password admin berhasil di-reset!";
    $messages[] = "✅ Akun baru dibuat: <strong>username=admin</strong>, <strong>password=volten2026</strong>";
    $messages[] = "🔑 Hash baru yang digunakan: <code style='font-size:11px'>" . htmlspecialchars($newHash) . "</code>";

    // Verifikasi
    $verify = password_verify('volten2026', $newHash);
    $messages[] = $verify ? "✅ Verifikasi password: BERHASIL — login seharusnya sudah bisa!" : "❌ Verifikasi gagal — ada masalah di server.";

} catch (Exception $e) {
    $errors[] = "❌ Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosis & Reset | Volten Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0a0e1a; color: #e0e0e0; padding: 40px 20px; }
        .card { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 30px; max-width: 700px; margin: 0 auto; }
        h1 { color: #4da6ff; margin-bottom: 24px; }
        .msg { padding: 12px 16px; border-radius: 8px; margin-bottom: 10px; background: rgba(0,200,83,.08); border: 1px solid rgba(0,200,83,.2); font-size: 14px; line-height: 1.6; }
        .err { background: rgba(255,0,0,.1); border-color: rgba(255,0,0,.3); color: #ff6b6b; }
        .next { margin-top: 24px; padding: 20px; background: rgba(255,204,0,.08); border: 1px solid rgba(255,204,0,.3); border-radius: 12px; }
        .next h2 { color: #ffcc00; margin-bottom: 12px; }
        .btn { display: inline-block; margin-top: 16px; padding: 12px 28px; background: linear-gradient(135deg,#004e92,#0077cc); color: #fff; text-decoration: none; border-radius: 10px; font-weight: 700; }
        code { background: rgba(255,255,255,.1); padding: 2px 6px; border-radius: 4px; font-size: 12px; word-break: break-all; }
    </style>
</head>
<body>
<div class="card">
    <h1>🔧 Diagnosis & Reset Admin</h1>
    <?php foreach ($messages as $m): ?>
        <div class="msg"><?= $m ?></div>
    <?php endforeach; ?>
    <?php foreach ($errors as $e): ?>
        <div class="msg err"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <?php if (empty($errors)): ?>
    <div class="next">
        <h2>✅ Langkah Selanjutnya:</h2>
        <ol style="padding-left:20px; line-height:2; font-size:14px;">
            <li>Buka halaman login: <a href="/admin/login.php" style="color:#4da6ff">/admin/login.php</a></li>
            <li>Login dengan <strong>username: admin</strong> dan <strong>password: volten2026</strong></li>
            <li>Setelah berhasil login, <strong>segera hapus file reset.php ini dari server!</strong></li>
        </ol>
        <a href="/admin/login.php" class="btn">→ Coba Login Sekarang</a>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
