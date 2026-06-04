<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    
    // Sanitize slug
    $slug = strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $slug)));
    $slug = preg_replace('/-+/', '-', trim($slug, '-'));
    
    // Validate
    if (empty($nama) || empty($slug) || empty($whatsapp)) {
        $error = 'Semua field wajib diisi.';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Foto profil wajib diupload.';
    } elseif ($_FILES['foto']['size'] > MAX_UPLOAD_SIZE) {
        $error = 'Ukuran foto maksimal 2MB.';
    } elseif (!in_array($_FILES['foto']['type'], ALLOWED_TYPES)) {
        $error = 'Format foto harus JPG, PNG, atau WebP.';
    } else {
        // Check duplicate slug
        $check = $db->prepare('SELECT id FROM mitra WHERE slug = :s');
        $check->execute(['s' => $slug]);
        if ($check->fetch()) {
            $error = 'Slug "' . $slug . '" sudah digunakan. Pilih yang lain.';
        } else {
            // Upload foto
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $filename = $slug . '.' . strtolower($ext);
            $uploadPath = UPLOAD_DIR . $filename;
            
            if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0755, true); }
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath)) {
                $stmt = $db->prepare('INSERT INTO mitra (slug, nama, foto, whatsapp) VALUES (:s, :n, :f, :w)');
                $stmt->execute(['s' => $slug, 'n' => $nama, 'f' => $filename, 'w' => $whatsapp]);
                header('Location: index.php?msg=added');
                exit;
            } else {
                $error = 'Gagal mengupload foto. Periksa permission folder uploads/.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mitra | Volten Admin</title>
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
                <a href="tambah.php" class="nav-item active"><i class="fa-solid fa-user-plus"></i> Tambah Mitra</a>
            </nav>
            <div class="sidebar-footer">
                <span><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>
        <main class="main-content">
            <div class="page-header"><div><h1>Tambah Mitra Baru</h1><p class="stats">Isi data untuk generate halaman baru</p></div></div>
            <?php if ($error): ?><div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
            <div class="form-card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="namaInput" required placeholder="Contoh: Budi Santoso" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Slug URL</label>
                        <input type="text" name="slug" id="slugInput" required placeholder="budi-santoso" value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">
                        <span class="hint">Hanya huruf kecil, angka, dan dash (-)</span>
                        <span class="preview-link" id="previewLink">azman.web.id/<span id="slugPreview">...</span></span>
                    </div>
                    <div class="form-group">
                        <label>Foto Profil</label>
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
                        <span class="hint">Maks 2MB. Format: JPG, PNG, WebP</span>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" required placeholder="6281234567890" value="<?= htmlspecialchars($_POST['whatsapp'] ?? '') ?>">
                        <span class="hint">Format: 62xxx (tanpa + atau 0)</span>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><i class="fa-solid fa-check"></i> Simpan Mitra</button>
                        <a href="index.php" class="btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    <script>
    const namaInput = document.getElementById('namaInput');
    const slugInput = document.getElementById('slugInput');
    const slugPreview = document.getElementById('slugPreview');
    namaInput.addEventListener('input', function() {
        const slug = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
        slugInput.value = slug;
        slugPreview.textContent = slug || '...';
    });
    slugInput.addEventListener('input', function() {
        this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
        slugPreview.textContent = this.value || '...';
    });
    </script>
</body>
</html>
