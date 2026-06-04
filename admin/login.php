<?php
session_start();
if (isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

require_once __DIR__ . '/../config/database.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT * FROM admin WHERE username = :u LIMIT 1');
        $stmt->execute(['u' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Volten Generator</title>
    <link rel="icon" href="/assets/images/faticon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0a0e1a;color:#fff;overflow:hidden}
        .orb{position:fixed;border-radius:50%;filter:blur(80px);opacity:.12;animation:float 8s ease-in-out infinite}
        .orb-1{width:350px;height:350px;background:#004e92;top:-120px;right:-120px}
        .orb-2{width:280px;height:280px;background:#ffcc00;bottom:-100px;left:-100px;animation-delay:-3s}
        @keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,-30px)}}
        .login-card{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);backdrop-filter:blur(20px);border-radius:24px;padding:48px 40px;width:100%;max-width:420px;position:relative;z-index:1;box-shadow:0 25px 60px rgba(0,0,0,.4)}
        .login-card h1{font-size:28px;font-weight:800;margin-bottom:8px;background:linear-gradient(135deg,#fff,#a0c4ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .login-card p{color:rgba(255,255,255,.5);font-size:14px;margin-bottom:32px}
        .form-group{margin-bottom:20px}
        .form-group label{display:block;font-size:13px;font-weight:600;color:rgba(255,255,255,.7);margin-bottom:8px;text-transform:uppercase;letter-spacing:1px}
        .form-group input{width:100%;padding:14px 16px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:12px;color:#fff;font-size:15px;font-family:'Inter',sans-serif;transition:all .3s}
        .form-group input:focus{outline:none;border-color:#004e92;box-shadow:0 0 0 3px rgba(0,78,146,.3)}
        .btn-login{width:100%;padding:15px;background:linear-gradient(135deg,#004e92,#0077cc);color:#fff;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;transition:all .3s;margin-top:8px;font-family:'Inter',sans-serif}
        .btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,78,146,.4)}
        .error-msg{background:rgba(255,0,0,.1);border:1px solid rgba(255,0,0,.3);color:#ff6b6b;padding:12px 16px;border-radius:10px;font-size:14px;margin-bottom:20px;text-align:center}
        .brand-badge{text-align:center;margin-bottom:24px}
        .brand-badge img{width:60px;height:60px;border-radius:50%;border:2px solid rgba(255,255,255,.15)}
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="login-card">
        <div class="brand-badge"><img src="/assets/images/icon.png" alt="Volten"></div>
        <h1>Admin Panel</h1>
        <p>Volten Mitra Web Generator</p>
        <?php if ($error): ?><div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
        </form>
    </div>
</body>
</html>
