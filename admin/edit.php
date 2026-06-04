<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $db->prepare('SELECT * FROM mitra WHERE id = :id');
$stmt->execute(['id' => $id]);
$mitra = $stmt->fetch();
if (!$mitra) { header('Location: index.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', trim($_POST['slug'] ?? ''))));
    $slug = preg_replace('/-+/', '-', trim($slug, '-'));
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    
    if (empty($nama) || empty($slug) || empty($whatsapp)) {
        $error = 'Semua field wajib diisi.';
    } else {
        // Check slug uniqueness (exclude current)
        $check = $db->prepare('SELECT id FROM mitra WHERE slug = :s AND id != :id');
        $check->execute(['s' => $slug, 'id' => $id]);
        if ($check->fetch()) {
            $error = 'Slug sudah digunakan.';
        } else {
            $filename = $mitra['foto'];
            // Handle new foto upload
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                if ($_FILES['foto']['size'] > MAX_UPLOAD_SIZE) {
                    $error = 'Ukuran foto maksimal 2MB.';
                } elseif (!in_array($_FILES['foto']['type'], ALLOWED_TYPES)) {
                    $error = 'Format foto harus JPG, PNG, atau WebP.';
                } else {
                    // Delete old foto
                    $oldPath = UPLOAD_DIR . $mitra['foto'];
                    if (file_exists($oldPath)) unlink($oldPath);
                    
                    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                    $filename = $slug . '.' . strtolower($ext);
                    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                    move_uploaded_file($_FILES['foto']['tmp_name'], UPLOAD_DIR . $filename);
                }
            }
            
            if (!$error) {
                $stmt = $db->prepare('UPDATE mitra SET slug=:s, nama=:n, foto=:f, whatsapp=:w WHERE id=:id');
                $stmt->execute(['s'=>$slug, 'n'=>$nama, 'f'=>$filename, 'w'=>$whatsapp, 'id'=>$id]);
                header('Location: index.php?msg=updated');
                exit;
            }
        }
    }
    // Refresh mitra data for form
    $mitra['nama'] = $nama;
    $mitra['slug'] = $slug;
    $mitra['whatsapp'] = $whatsapp;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mitra | Volten Admin</title>
    <link rel="icon" href="/assets/images/faticon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-brand"><img src="/assets/images/icon.png" alt="Volten"><span>Volten Admin</span></div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item"><i class="fa-solid fa-users"></i> Mitra</a>
                <a href="tambah.php" class="nav-item"><i class="fa-solid fa-user-plus"></i> Tambah Mitra</a>
            </nav>
            <div class="sidebar-footer">
                <span><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>
        <main class="main-content">
            <div class="page-header"><div><h1>Edit Mitra</h1><p class="stats"><?= htmlspecialchars($mitra['nama']) ?></p></div></div>
            <?php if ($error): ?><div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="form-card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" required value="<?= htmlspecialchars($mitra['nama']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Slug URL</label>
                        <input type="text" name="slug" id="slugInput" required value="<?= htmlspecialchars($mitra['slug']) ?>">
                        <span class="warning"><i class="fa-solid fa-triangle-exclamation"></i> Mengubah slug akan mengubah URL mitra</span>
                        <span class="preview-link">azman.web.id/<span id="slugPreview"><?= htmlspecialchars($mitra['slug']) ?></span></span>
                    </div>
                    <div class="form-group">
                        <label>Foto Profil (kosongkan jika tidak diganti)</label>
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="current-foto"><img src="/uploads/foto/<?= htmlspecialchars($mitra['foto']) ?>" alt="Current"></div>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" required value="<?= htmlspecialchars($mitra['whatsapp']) ?>">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><i class="fa-solid fa-save"></i> Update</button>
                        <a href="index.php" class="btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
    document.getElementById('slugInput').addEventListener('input', function() {
        this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
        document.getElementById('slugPreview').textContent = this.value || '...';
    });
    </script>
</body>
</html>
