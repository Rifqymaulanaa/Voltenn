<?php /** About Section Partial */ ?>
<style>
@media (max-width: 767px) {
    #about .section-header-split { gap: 20px !important; margin-bottom: 30px !important; }
    #about h2 { font-size: 24px !important; }
    #about h3 { font-size: 18px !important; }
    #about p { font-size: 14px !important; line-height: 1.6 !important; }
    #about [style*="padding: 60px 40px"], #about [style*="padding: 50px 40px"], #about [style*="padding: 40px 30px"], #about [style*="padding: 40px"] { padding: 30px 20px !important; }
    #about .split-video, #about .split-text { min-width: 100% !important; }
    #about [style*="display: grid"] { grid-template-columns: 1fr !important; gap: 15px !important; }
    #about .reward-grid-mobile div[style*="display: grid"], #about .value-card-mobile div[style*="display: grid"], #about .reward-grid-mobile[style*="display: grid"], #about .value-card-mobile[style*="display: grid"] { grid-template-columns: 1fr 1fr !important; }
}
</style>

<div class="section-header-vertical" style="text-align: center; margin-bottom: 50px;">
    <h2 style="color: #ff0000; font-weight: 800; margin-bottom: 25px; font-size: 28px; line-height: 1.2; padding-top: 18px;">WUJUDKAN IMPIAN ANDA BERSAMA VOLTEN</h2>
    <div class="main-video" style="max-width: 900px; margin: 0 auto 30px; aspect-ratio: 16/9; border-radius: 25px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1);">
        <iframe width="100%" height="100%" src="https://www.youtube.com/embed/geojF1ncjl8" title="Volten Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
    <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <p style="font-size: 16px; line-height: 1.8; color: #1a1a2e; margin-bottom: 15px;">Bergabunglah bersama ribuan agen Volten Internasional dengan konsep <strong>NETCOMMERCE</strong>, sebuah bisnis keagenan bertaraf Internasional dengan produk berbahan dasar Jahe Hitam satu satunya di dunia yang sangat dibutuhkan masyarakat.</p>
        <p style="font-weight: 700; color: #ff0000; font-style: italic; font-size: 17px;">Dan berikut bukti nyata sudah banyak orang yang terbantu melalui Volten</p>
    </div>
</div>

<div style="background: #ffffff; padding: 40px 30px; border-radius: 25px; margin-bottom: 40px; text-align: center; border: 1px solid rgba(255,0,0,0.1); box-shadow: 0 15px 40px rgba(0,0,0,0.05);">
    <h3 style="color: #ff0000 !important; font-weight: 700; margin-bottom: 15px; font-size: 24px; line-height: 1.4;">Apakah keberhasilannya langsung terjadi tanpa hambatan?</h3>
    <h2 style="color: #ff0000 !important; font-weight: 800; font-size: 42px; margin: 0; letter-spacing: -1px;">Jawabannya Tentu Tidak!</h2>
</div>

<div class="value-card-mobile" style="background: #004e92; padding: 40px; border-radius: 25px; margin-bottom: 40px; color: white; box-shadow: 0 15px 40px rgba(0,78,146,0.3); display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
    <h2 style="color: #ffcc00 !important; text-align: center; margin-bottom: 30px; font-weight: 800; letter-spacing: 1px; grid-column: 1 / -1;">Awalnya juga mereka sama</h2>
    <?php
    $problems = [
        ['fa-circle-question', 'Ingin punya bisnis tapi bingung harus mulai dari mana'],
        ['fa-user-slash', 'Bingung masih pemula dan gak punya mentor'],
        ['fa-wallet', 'Modal terbatas tapi tetap ingin punya bisnis'],
        ['fa-triangle-exclamation', 'Sudah nyoba berbagai macam bisnis tapi gagal'],
    ];
    foreach ($problems as $p): ?>
    <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center;">
        <p style="color: white !important; margin: 0; font-size: 15px; line-height: 1.4;"><i class="fa-solid <?= $p[0] ?>" style="color: #ffcc00; margin-right: 15px; font-size: 18px;"></i> <?= $p[1] ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div style="background: #DCE9F3; padding: 50px 40px; border-radius: 25px; margin-bottom: 40px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <p style="font-size: 20px; line-height: 1.8; color: #004e92 !important; font-weight: 600; margin-bottom: 25px;"><i class="fa-solid fa-quote-left" style="opacity: 0.3; margin-right: 10px;"></i>Sampai akhirnya mereka bergabung menjadi Agen Volten, Mereka menemukan banyak solusi dari permasalahannya.</p>
        <p style="font-size: 20px; line-height: 1.8; color: #1a1a2e !important; font-weight: 500;">Mereka pun banyak mempraktekkan ilmu yang di berikan oleh volten, hingga akhirnya bisa berhasil.<i class="fa-solid fa-quote-right" style="opacity: 0.3; margin-left: 10px;"></i></p>
    </div>
</div>

<div class="value-card-mobile kenapa-volten" style="background: #004e92; padding: 50px 40px; border-radius: 25px; margin-bottom: 40px; color: white; box-shadow: 0 20px 50px rgba(0,78,146,0.3);">
    <h2 style="color: #ffcc00 !important; text-align: center; margin-bottom: 40px; font-weight: 800; font-size: 32px;">KENAPA HARUS VOLTEN?</h2>
    <div class="points-stack" style="display: flex; flex-direction: column; gap: 15px;">
        <?php
        $reasons = [
            ['fa-globe','Perusahaan kelas dunia yang berkembang di 8 negara'],
            ['fa-file-contract','Memiliki legalitas yang sangat lengkap'],
            ['fa-diagram-project','Bisnis plan yang sangat mudah dijalankan'],
            ['fa-rocket','Produk terbukti laris dan sangat dibutuhkan'],
            ['fa-leaf','Satu-satunya produk berbahan jahe hitam'],
            ['fa-industry','Produk hasil produksi sendiri bukan makloon'],
            ['fa-microchip','100% teknologi yang digunakan milik volten sendiri'],
        ];
        foreach ($reasons as $r): ?>
        <div style="display: flex; align-items: center; gap: 20px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1);">
            <div style="font-size: 24px; color: #ffcc00; min-width: 30px;"><i class="fa-solid <?= $r[0] ?>"></i></div>
            <p style="color: white !important; font-size: 14px; font-weight: 600; margin: 0; text-transform: uppercase; line-height: 1.4;"><?= $r[1] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="reward-grid-mobile" style="background: #ffffff; padding: 50px 40px; border-radius: 25px; margin-bottom: 40px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 15px 40px rgba(0,0,0,0.05);">
    <h2 style="color: #004e92 !important; text-align: center; margin-bottom: 40px; font-weight: 800; font-size: 32px;">LEGALITAS PERUSAHAAN</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <?php
        $legalImages = [
            'SIUPL-Volten_Juni-2023_page-0001_11zon-724x1024.jpg',
            'SIUPL-Volten_Juni-2023_page-0002_11zon-724x1024.jpg',
            'SIUPL-Volten_Juni-2023_page-0004_11zon-725x1024.jpg',
            'KTA-Volten-International-Nusantara-2026_page-0001-724x1024.jpg',
        ];
        foreach ($legalImages as $img): ?>
        <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.05);">
            <img src="/assets/images/volten/<?= $img ?>" style="width: 100%; height: auto; display: block;" alt="Legalitas" loading="lazy">
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="value-card-mobile keunggulan-volten" style="background: #004e92; padding: 50px 40px; border-radius: 25px; margin-bottom: 40px; color: white; box-shadow: 0 20px 50px rgba(0,78,146,0.3);">
    <h2 style="color: #ffcc00 !important; text-align: center; margin-bottom: 40px; font-weight: 800; font-size: 32px;">KEUNGGULAN VOLTEN?</h2>
    <div class="points-stack" style="display: flex; flex-direction: column; gap: 15px;">
        <?php
        $keunggulan = [
            ['fa-users-rays','Bisnis ini bisa di wariskan ke anak cucu anda'],
            ['fa-handshake-simple','Bisnis plan volten sangat mudah sekali untuk di jalankan'],
            ['fa-scale-balanced','Tidak ada batas tutup point & kaki kanan kiri seimbang'],
            ['fa-infinity','Tidak ada batas kedalaman'],
            ['fa-fire-flame-curved','Produk terbukti sangat laris & sangat di butuhkan oleh market'],
            ['fa-store-slash','Produk tidak boleh di jual di market place manapun sehingga para agen bisa bersaing secara adil'],
        ];
        foreach ($keunggulan as $k): ?>
        <div style="background: rgba(255,255,255,0.05); padding: 20px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: flex-start; gap: 15px;">
            <i class="fa-solid <?= $k[0] ?>" style="color: #ffcc00; font-size: 24px; margin-top: 3px;"></i>
            <p style="color: white !important; font-size: 14px; font-weight: 600; margin: 0; line-height: 1.5; text-transform: uppercase;"><?= $k[1] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Produk Jahe Hitam -->
<div style="background: #ffffff; padding: 60px 40px; border-radius: 25px; margin-bottom: 40px; display: flex; flex-wrap: wrap; align-items: center; gap: 40px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 15px 40px rgba(0,0,0,0.05);">
    <div style="flex: 1; min-width: 320px;">
        <h2 style="color: #004e92; font-weight: 800; margin-bottom: 25px; font-size: 32px; line-height: 1.2;">PRODUK KAMI ADALAH PRODUK BERBAHAN DASAR JAHE HITAM NO 1 & SATU SATUNYA DI DUNIA</h2>
        <p style="font-size: 17px; line-height: 1.8; color: #1a1a2e;">Kami sangat menyadari kalau produk adalah ujung tombak dari sebuah bisnis jika ingin bisnis bertahan lama maka produknya harus berkualitas dan di butuhkan oleh pasar, terbukti produk kami terjual lebih dari <strong>40.000 Box perbulan</strong>.</p>
    </div>
    <div style="flex: 1; min-width: 320px; text-align: center; background: radial-gradient(circle, rgba(0,78,146,0.05) 0%, transparent 70%); border-radius: 50%; padding: 20px;">
        <img src="/assets/images/volten/Combination_B_11zon-removebg-preview.png" style="width: 100%; max-width: 450px; height: auto; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.1));" alt="Volten Products">
    </div>
</div>

<!-- Bio Teknologi -->
<div style="background: #004e92; padding: 60px 40px; border-radius: 25px; margin-bottom: 40px; display: flex; flex-wrap: wrap; align-items: center; gap: 40px; color: white; box-shadow: 0 20px 50px rgba(0,78,146,0.3);">
    <div style="flex: 1; min-width: 320px;">
        <h2 style="color: #ffcc00 !important; font-weight: 800; margin-bottom: 25px; font-size: 32px; line-height: 1.2;">BIO TEKNOLOGI SUPER EXSTRAKSI YANG DI GUNAKAN VOLTEN 100% MILIK VOLTEN</h2>
        <p style="font-size: 17px; line-height: 1.8; color: white !important;">Bio teknologi super Exstraksi ini adalah Teknologi Exstrak Terbaik di dunia. Teknologi ini tidak hanya menghasilkan ekstrak terbaik, tetapi juga menghasilkan rasio konsentrasi yang belum pernah terjadi sebelumnya <strong>( 10:1 )</strong>.</p>
    </div>
    <div style="flex: 1; min-width: 320px; text-align: center;">
        <img src="/assets/images/volten/Teknologi_11zon-1024x1024.png" style="width: 100%; max-width: 450px; height: auto; border-radius: 20px; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.3));" alt="Volten Technology">
    </div>
</div>

<!-- Jurnal Saintifik -->
<div style="background: #ffffff; padding: 60px 40px; border-radius: 25px; margin-bottom: 40px; text-align: center; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 15px 40px rgba(0,0,0,0.05);">
    <h2 style="color: #004e92 !important; font-weight: 800; margin-bottom: 10px; font-size: 32px;">DI DUKUNG JURNAL SAINTIFIK</h2>
    <p style="color: #ff0000 !important; font-weight: 700; margin-bottom: 40px; font-size: 18px; letter-spacing: 1px;">SCOPUS MEDICAL JOURNAL YANG DI AKUI DUNIA</p>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
        <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);"><img src="/assets/images/volten/20_11zon-1024x1024.png" style="width: 100%; height: auto; display: block;" alt="Jurnal 1"></div>
        <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.1);"><img src="/assets/images/volten/21_11zon-1024x1024.png" style="width: 100%; height: auto; display: block;" alt="Jurnal 2"></div>
    </div>
</div>

<!-- Bukti Nyata -->
<div style="background: #eef2f7; padding: 60px 40px; border-radius: 25px; margin-bottom: 40px; text-align: center;">
    <h2 style="color: #ff0000 !important; font-weight: 800; margin-bottom: 15px; font-size: 28px; text-transform: uppercase;">BUKTI NYATA KALAU BISNIS VOLTEN MUDAH UNTUK DI JALANKAN !</h2>
    <p style="color: #1a1a2e !important; font-size: 16px; line-height: 1.6; margin-bottom: 40px; font-weight: 500;">Belum 3 Bulan Volten Masuk Ke Indonesia sudah banyak yang berhasil mendapatkan Reward Puluhan hingga ratusan Juta</p>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; max-width: 900px; margin: 0 auto;">
        <?php foreach (['38-1024x715.png','44-1024x715.png','59-1024x715.png','41-1-1024x715.png'] as $img): ?>
        <div style="border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);"><img src="/assets/images/volten/<?= $img ?>" style="width: 100%; height: auto; display: block;" alt="Reward Proof" loading="lazy"></div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 11 Alasan -->
<div style="background: #004e92; padding: 60px 40px; border-radius: 30px; margin-bottom: 40px; text-align: center; color: white; box-shadow: 0 20px 40px rgba(0,78,146,0.2);">
    <h2 style="color: #ffcc00 !important; font-weight: 800; margin-bottom: 25px; font-size: 28px; line-height: 1.3;">Terus Apa Saja Keuntungan Yang Akan Kamu Dapatkan Ketika Jadi Agen Volten?</h2>
    <p style="font-size: 18px; line-height: 1.6; color: rgba(255,255,255,0.9) !important; font-weight: 500;">11 Alasan Kenapa Kamu Harus Jadi Agen Volten Karena Punya potensi UNTUNG BERLIMPAH Untuk JANGKA PANJANG</p>
</div>

<?php require __DIR__ . '/about-details.php'; ?>
