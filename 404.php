<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Volten International</title>
    <link rel="icon" href="/assets/images/faticon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0a0e1a;
            color: #fff;
            overflow: hidden;
        }
        .container {
            text-align: center;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }
        .error-code {
            font-size: clamp(80px, 20vw, 180px);
            font-weight: 800;
            background: linear-gradient(135deg, #004e92 0%, #00b4ff 50%, #ffcc00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 20px;
            animation: pulse 3s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.02); }
        }
        h1 {
            font-size: clamp(18px, 4vw, 28px);
            font-weight: 600;
            margin-bottom: 15px;
            color: #e0e0e0;
        }
        p {
            font-size: 16px;
            color: #888;
            margin-bottom: 30px;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        .btn-home {
            display: inline-block;
            padding: 14px 35px;
            background: linear-gradient(135deg, #004e92, #00b4ff);
            color: #fff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 25px rgba(0, 100, 200, 0.3);
        }
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(0, 100, 200, 0.5);
        }
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
        .orb-1 { width: 300px; height: 300px; background: #004e92; top: -100px; right: -100px; }
        .orb-2 { width: 250px; height: 250px; background: #ffcc00; bottom: -80px; left: -80px; animation-delay: -3s; }
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }
    </style>
</head>
<body>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="container">
        <div class="error-code">404</div>
        <h1>Halaman Tidak Ditemukan</h1>
        <p>Maaf, halaman yang Anda cari tidak tersedia atau mitra belum terdaftar.</p>
        <a href="/" class="btn-home">Kembali ke Beranda</a>
    </div>
</body>
</html>
