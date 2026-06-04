<?php
/**
 * Landing Page Template - Volten Mitra
 * Data $mitra tersedia dari index.php (router)
 * Fields: nama, foto, whatsapp, slug
 */
$nama = htmlspecialchars($mitra['nama']);
$namaUpper = htmlspecialchars(strtoupper($mitra['nama']));
$foto = '/uploads/foto/' . htmlspecialchars($mitra['foto']);
$wa = htmlspecialchars($mitra['whatsapp']);
$waLink = 'https://wa.me/' . $wa;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nama ?> - Mitra Bisnis Volten International</title>
    <link rel="icon" href="/assets/images/faticon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/main.css">
</head>

<body>
    <!-- Loading Screen -->
    <div class="loading-screen" id="loadingScreen">
        <div class="loader-ring"></div>
        <div class="loading-text">Initializing Experience...</div>
    </div>

    <!-- Ambient Background -->
    <div class="ambient-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- Grid Overlay -->
    <div class="grid-overlay"></div>

    <!-- Main Container -->
    <div class="container">
        <div class="home-wrapper" id="homeWrapper">
            <!-- Header -->
            <div class="header" id="mainHeader">
                <div class="logo">
                    <img src="<?= $foto ?>" alt="<?= $nama ?> Logo" loading="lazy">
                </div>
                <h1 class="brand-name"><?= $namaUpper ?></h1>
                <h2 class="sub-brand">Mitra Bisnis Volten International</h2>
                
                <style>
                    .hero-benefit-item {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 10px;
                        flex: 1;
                        min-width: 80px;
                        transition: all 0.3s ease;
                        cursor: default;
                    }
                    .hero-benefit-item:hover {
                        transform: translateY(-5px);
                    }
                    .benefit-badge {
                        width: 60px;
                        height: 60px;
                        border-radius: 50%;
                        background: radial-gradient(circle at 40% 30%, rgba(0, 180, 255, 0.4), rgba(0, 51, 102, 0.6));
                        border: 2px solid rgba(0, 180, 255, 0.45);
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        box-shadow: 0 4px 20px rgba(0, 150, 220, 0.5), inset 0 1px 0 rgba(255,255,255,0.25);
                        position: relative;
                        transition: all 0.4s ease;
                    }
                    .benefit-badge::after {
                        content: '';
                        position: absolute;
                        inset: -3px;
                        border-radius: 50%;
                        border: 2px solid transparent;
                        border-top-color: #FFDF00;
                        border-right-color: rgba(255, 223, 0, 0.5);
                        opacity: 0;
                        transition: opacity 0.4s ease;
                    }
                    .hero-benefit-item:hover .benefit-badge {
                        background: rgba(255, 223, 0, 0.15);
                        border-color: rgba(255, 223, 0, 0.5);
                        transform: scale(1.1);
                    }
                    .hero-benefit-item:hover .benefit-badge::after {
                        opacity: 1;
                        animation: badgeSpin 2s linear infinite;
                    }
                    .benefit-badge i {
                        background: linear-gradient(135deg, #FFD700 0%, #FFF8DC 50%, #FFD700 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                        font-size: 1.4rem;
                        text-shadow: 0 0 15px rgba(255, 255, 255, 0.4);
                    }
                    .benefit-title {
                        font-size: 10px;
                        font-weight: 600;
                        color: rgba(255, 255, 255, 0.8);
                        text-transform: uppercase;
                        letter-spacing: 2px;
                        line-height: 1.4;
                        transition: all 0.3s ease;
                    }
                    .hero-benefit-item:hover .benefit-title {
                        color: #ffffff;
                        letter-spacing: 3px;
                    }
                    .gold-gradient-text {
                        background: linear-gradient(135deg, #FFD700 0%, #FFF8DC 50%, #FFD700 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                    }
                    @media (max-width: 480px) {
                        .hero-benefit-item {
                            min-width: 85px;
                            gap: 8px;
                        }
                        .benefit-badge {
                            width: 55px;
                            height: 55px;
                        }
                        .benefit-badge i {
                            font-size: 1.2rem;
                        }
                        .benefit-title {
                            font-size: 0.65rem;
                        }
                        .hero-benefits h3 {
                            font-size: 0.9rem !important;
                            letter-spacing: 0.5px !important;
                        }
                    }
                </style>
                <div class="hero-benefits" style="margin-top: 14px; text-align: center; opacity: 0; animation: fadeUp 0.8s ease-out 1.2s forwards; width: 100%;">
                    <h3 class="gold-gradient-text" style="font-size: 1.15rem; font-weight: 800; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 1px;">BANGUN BISNIS - BANTU BANYAK ORANG</h3>
                    <p style="color: #ffffff; font-size: 0.95rem; font-weight: 400; margin-bottom: 14px; opacity: 0.9;">Wujudkan Kebebasan Waktu &amp; Finansial</p>
                    <div style="display: flex; flex-direction: row; justify-content: center; gap: 0; background: rgba(255,255,255,0.05); border: 1.5px solid rgba(255,215,0,0.35); border-radius: 18px; padding: 16px 10px; width: 100%;">
                        <div class="hero-benefit-item">
                            <div class="benefit-badge">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <span class="benefit-title">Sistem Bisnis<br>Terbukti</span>
                        </div>
                        <div class="hero-benefit-item">
                            <div class="benefit-badge">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span class="benefit-title">Komunitas<br>Solid</span>
                        </div>
                        <div class="hero-benefit-item">
                            <div class="benefit-badge">
                                <i class="fa-solid fa-heart"></i>
                            </div>
                            <span class="benefit-title">Melayani<br>Dengan Hati</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Menu Grid -->
            <div class="menu-grid" id="menuGrid">
                <style>
                    @keyframes badgeBlinkGlow {
                        0%, 100% {
                            box-shadow: 0 0 10px rgba(91, 192, 235, 0.5), inset 0 0 5px rgba(91, 192, 235, 0.3);
                            transform: scale(1);
                        }
                        50% {
                            box-shadow: 0 0 25px #5BC0EB, inset 0 0 15px rgba(91, 192, 235, 0.6);
                            transform: scale(1.05);
                        }
                    }
                    .volten-animated-badge {
                        animation: badgeBlinkGlow 2s ease-in-out infinite !important;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        width: 68px !important;
                        height: 68px !important;
                        border-radius: 50% !important;
                        overflow: hidden !important;
                    }
                    .volten-animated-badge img {
                        width: 48px !important;
                        height: 48px !important;
                        object-fit: contain;
                        filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.8));
                    }
                    @media (max-width: 768px) {
                        .volten-animated-badge {
                            width: 56px !important;
                            height: 56px !important;
                            min-width: 56px !important;
                            min-height: 56px !important;
                            border-radius: 50% !important;
                            overflow: hidden !important;
                        }
                        .volten-animated-badge img {
                            width: 38px !important;
                            height: 38px !important;
                        }
                    }
                </style>
                <div class="menu-item initial-load" data-section="about">
                    <div class="menu-badge volten-animated-badge">
                        <img src="/assets/images/icon.png" alt="Volten Icon">
                    </div>
                    <div class="menu-title">Volten</div>
                    <div class="menu-desc">Informasi lengkap tentang Volten</div>
                </div>
                <div class="menu-item initial-load" data-section="services">
                    <div class="menu-badge"><i class="fa-solid fa-box-open"></i></div>
                    <div class="menu-title">Produk</div>
                    <div class="menu-desc">Jelajahi produk unggulan kami</div>
                </div>
                <div class="menu-item initial-load" data-section="gallery">
                    <div class="menu-badge"><i class="fa-solid fa-sitemap"></i></div>
                    <div class="menu-title">Marketing</div>
                    <div class="menu-desc">Materi dan tools pemasaran</div>
                </div>
                <div class="menu-item initial-load" data-section="clients">
                    <div class="menu-badge"><i class="fa-solid fa-circle-question"></i></div>
                    <div class="menu-title">F.A.Q</div>
                    <div class="menu-desc">Temukan jawaban seputar Volten</div>
                </div>
                <div class="menu-item initial-load" data-section="testimonials">
                    <div class="menu-badge"><i class="fa-solid fa-star"></i></div>
                    <div class="menu-title">Testimoni</div>
                    <div class="menu-desc">Kisah nyata dari para mitra</div>
                </div>
                <div class="menu-item initial-load" data-section="contact">
                    <div class="menu-badge"><i class="fa-solid fa-user-plus"></i></div>
                    <div class="menu-title">Bergabung</div>
                    <div class="menu-desc">Mulai perjalanan bisnis Anda</div>
                </div>
            </div>
        </div>

        <!-- Content Sections -->
        <div id="contentArea">

            <!-- Services Section (Produk) -->
            <div class="content-section" id="services">
                <div class="section-header">
                    <h2 class="section-title">Produk</h2>
                    <p class="section-subtitle">Comprehensive solutions for the digital age</p>
                </div>
                <div class="programs-grid">
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/VCafe-Coffee.jpg" alt="V Café Coffee" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>VCAFÉ Brazilian Arabica Coffee</h3><button class="cta-button email" onclick="openProgramModal('vcafe-coffee')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/VCafe-Black-Tea.jpg" alt="V Café Black Tea" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>VCAFÉ Premium Black Tea</h3><button class="cta-button email" onclick="openProgramModal('vcafe-black-tea')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/VPRO10.jpg" alt="VPRO10" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>V-PRO 10 Whey Protein</h3><button class="cta-button email" onclick="openProgramModal('vpro10')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/VR4.jpg" alt="VR4" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>VR4 Xtra Volten</h3><button class="cta-button email" onclick="openProgramModal('vr4')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/Vemaxx.jpg" alt="Vemaxx" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>VEMAXX Volten</h3><button class="cta-button email" onclick="openProgramModal('vemaxx')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/Vtameen.jpg" alt="Vtameen" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>Vtameen Dairy Milk</h3><button class="cta-button email" onclick="openProgramModal('vtameen')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                    <div class="program-card">
                        <div class="program-visual"><img src="/assets/images/product/Vinte.jpg" alt="Vinte" loading="lazy"></div>
                        <div class="program-info" style="text-align: center; padding-bottom: 30px;">
                            <h3>Fiber Vinté</h3><button class="cta-button email" onclick="openProgramModal('vinte')" style="margin: 20px auto 0; padding: 10px 25px; border-radius: 30px;">Detail</button>
                        </div>
                    </div>
                </div>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>

            <!-- Gallery Section (Marketing Plan) -->
            <div class="content-section" id="gallery">
                <div class="section-header">
                    <h2 class="section-title">Marketing Plan</h2>
                    <p class="section-subtitle">Moments of excellence from our various training programs</p>
                </div>
                <div class="gallery-grid">
                    <div class="gallery-item" style="grid-column: 1 / -1; border-radius: 25px; overflow: hidden; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); border: 1px solid rgba(255, 255, 255, 0.1); aspect-ratio: 16/9; background: #000;">
                        <iframe width="100%" height="100%" src="https://www.youtube.com/embed/Vs5ouInCQNQ" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>

            <!-- Testimonials Section -->
            <div class="content-section" id="testimonials">
                <div class="section-header">
                    <h2 class="section-title">Testimoni</h2>
                    <p class="section-subtitle">Dapatkan bantuan dan informasi lebih lanjut dari kami</p>
                </div>
                <?php require __DIR__ . '/partials/testimoni.php'; ?>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>

            <!-- Clients Section (FAQ) -->
            <div class="content-section" id="clients">
                <div class="section-header">
                    <h2 class="section-title">F.a.q</h2>
                    <p class="section-subtitle">Pertanyaan yang sering diajukan seputar Volten International</p>
                </div>
                <?php require __DIR__ . '/partials/faq.php'; ?>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>

            <!-- About Section (Volten) -->
            <div class="content-section" id="about">
                <?php require __DIR__ . '/partials/about.php'; ?>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>

            <!-- Contact Section (Paket Keagenan) -->
            <div class="content-section" id="contact">
                <?php require __DIR__ . '/partials/paket.php'; ?>
                <?php require __DIR__ . '/partials/cta-wa.php'; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer" id="mainFooter">
            <p>&copy; 2025 Mitra Bisnis Volten International. Crafted with passion.</p>
        </footer>

        <!-- Sticky Bottom Navigation -->
        <nav class="sticky-nav">
            <a href="javascript:void(0)" class="sticky-nav-item active" onclick="handleStickyNav('home')">
                <div class="sticky-icon-box"><i class="fa-solid fa-house"></i></div>
                <span>Home</span>
            </a>
            <a href="javascript:void(0)" class="sticky-nav-item" onclick="handleStickyNav('services')">
                <div class="sticky-icon-box"><i class="fa-solid fa-box-open"></i></div>
                <span>Produk</span>
            </a>
            <a href="javascript:void(0)" class="sticky-nav-item nav-program" onclick="handleStickyNav('about')">
                <div class="sticky-icon-box program-logo-box">
                    <img src="/assets/images/icon.png" alt="Volten">
                </div>
                <span>Volten</span>
            </a>
            <a href="javascript:void(0)" class="sticky-nav-item" onclick="handleStickyNav('testimonials')">
                <div class="sticky-icon-box"><i class="fa-solid fa-star"></i></div>
                <span>Testimoni</span>
            </a>
            <a href="javascript:void(0)" class="sticky-nav-item" onclick="handleStickyNav('contact')">
                <div class="sticky-icon-box"><i class="fa-solid fa-user-plus"></i></div>
                <span>Bergabung</span>
            </a>
        </nav>
    </div>

    <!-- Program Modal -->
    <div class="program-modal" id="programModal">
        <div class="modal-overlay" onclick="closeProgramModal()"></div>
        <div class="modal-container">
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer">
                <a href="#testimonials" class="modal-btn modal-consult" onclick="closeProgramModal(); handleStickyNav('testimonials');">
                    <i class="fa-solid fa-star"></i> Testimoni
                </a>
                <button class="modal-btn modal-back" onclick="closeProgramModal()">
                    <i class="fa-solid fa-layer-group"></i> Produk Lain
                </button>
            </div>
            <?php require __DIR__ . '/partials/modals.php'; ?>
        </div>
    </div>

    <script src="/assets/js/main.js"></script>
</body>

</html>
