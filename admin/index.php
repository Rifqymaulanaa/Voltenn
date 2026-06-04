<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../config/database.php';

$db = getDB();
$search = trim($_GET['q'] ?? '');
$msg = $_GET['msg'] ?? '';

if ($search) {
    $stmt = $db->prepare('SELECT * FROM mitra WHERE nama LIKE :q OR slug LIKE :q ORDER BY created_at DESC');
    $stmt->execute(['q' => "%$search%"]);
} else {
    $stmt = $db->query('SELECT * FROM mitra ORDER BY created_at DESC');
}
$mitras = $stmt->fetchAll();

$totalActive = $db->query('SELECT COUNT(*) FROM mitra WHERE is_active=1')->fetchColumn();
$totalAll = $db->query('SELECT COUNT(*) FROM mitra')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Volten Generator</title>
    <link rel="icon" href="/assets/images/faticon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <img src="/assets/images/icon.png" alt="Volten">
                <span>Volten Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item active"><i class="fa-solid fa-users"></i> Mitra</a>
                <a href="tambah.php" class="nav-item"><i class="fa-solid fa-user-plus"></i> Tambah Mitra</a>
            </nav>
            <div class="sidebar-footer">
                <span><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
                <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Daftar Mitra</h1>
                    <p class="stats"><?= $totalActive ?> aktif dari <?= $totalAll ?> mitra</p>
                </div>
                <a href="tambah.php" class="btn-primary"><i class="fa-solid fa-plus"></i> Tambah Mitra</a>
            </div>

            <?php if ($msg === 'added'): ?><div class="alert success"><i class="fa-solid fa-check-circle"></i> Mitra berhasil ditambahkan!</div><?php endif; ?>
            <?php if ($msg === 'updated'): ?><div class="alert success"><i class="fa-solid fa-check-circle"></i> Mitra berhasil diupdate!</div><?php endif; ?>
            <?php if ($msg === 'deleted'): ?><div class="alert success"><i class="fa-solid fa-check-circle"></i> Mitra berhasil dihapus!</div><?php endif; ?>
            <?php if ($msg === 'toggled'): ?><div class="alert success"><i class="fa-solid fa-check-circle"></i> Status mitra berhasil diubah!</div><?php endif; ?>

            <!-- Search -->
            <form class="search-bar" method="GET">
                <i class="fa-solid fa-search"></i>
                <input type="text" name="q" placeholder="Cari mitra..." value="<?= htmlspecialchars($search) ?>">
            </form>

            <!-- Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>URL</th>
                            <th>WhatsApp</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mitras)): ?>
                        <tr><td colspan="7" class="empty-state"><i class="fa-solid fa-inbox"></i><br>Belum ada mitra. <a href="tambah.php">Tambah sekarang</a></td></tr>
                        <?php else: ?>
                        <?php foreach ($mitras as $m): ?>
                        <tr>
                            <td><img src="/uploads/foto/<?= htmlspecialchars($m['foto']) ?>" class="avatar" alt="<?= htmlspecialchars($m['nama']) ?>"></td>
                            <td class="name-cell"><?= htmlspecialchars($m['nama']) ?></td>
                            <td><a href="/<?= htmlspecialchars($m['slug']) ?>" target="_blank" class="slug-link">/<?= htmlspecialchars($m['slug']) ?> <i class="fa-solid fa-arrow-up-right-from-square"></i></a></td>
                            <td><a href="https://wa.me/<?= htmlspecialchars($m['whatsapp']) ?>" target="_blank" class="wa-link"><i class="fa-brands fa-whatsapp"></i> <?= htmlspecialchars($m['whatsapp']) ?></a></td>
                            <td>
                                <a href="toggle.php?id=<?= $m['id'] ?>" class="status-badge <?= $m['is_active'] ? 'active' : 'inactive' ?>">
                                    <?= $m['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </a>
                            </td>
                            <td class="date-cell"><?= date('d M Y', strtotime($m['created_at'])) ?></td>
                            <td class="action-cell">
                                <a href="edit.php?id=<?= $m['id'] ?>" class="btn-icon edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="hapus.php?id=<?= $m['id'] ?>" class="btn-icon delete" title="Hapus" onclick="return confirm('Yakin hapus mitra <?= htmlspecialchars($m['nama']) ?>?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
