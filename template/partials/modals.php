<?php /** Product Modal Templates */ ?>
<?php
// Centralized product data for all modals
$products = [
    'vcafe-coffee' => [
        'title' => 'VCAFÉ Premium Brazilian Arabica Coffee',
        'img' => 'VCafe-Coffee.jpg',
        'desc' => 'VCAFÉ Premium Brazilian Arabica Coffee adalah minuman kopi premium berbahan dasar biji kopi Arabika pilihan dari Brasil yang dipadukan dengan ekstrak jahe hitam dan bahan alami lainnya.',
        'desc2' => 'Dirancang untuk memberikan energi, meningkatkan fokus, serta mendukung kesehatan tubuh secara menyeluruh.',
        'komposisi' => ['Premium Brazilian Arabica Coffee','Ekstrak Jahe Hitam (Black Ginger Extract)','Ekstrak Kulit Manggis','Nano Sweetener (Pemanis Alami)'],
        'manfaat' => ['Meningkatkan energi dan adrenalin','Membantu menurunkan berat badan','Membantu memperbaiki mood','Mencegah alergi dan peradangan','Berpotensi sebagai anti kanker','Membantu mencegah penuaan dini','Menjaga kesehatan mulut','Meningkatkan sistem kekebalan tubuh','Membantu mengurangi risiko depresi','Membantu mengurangi risiko diabetes','Menjaga kesehatan kandung empedu','Membantu menurunkan kadar kolesterol'],
        'video' => 'qid6N7Dt_JA',
    ],
    'vcafe-black-tea' => [
        'title' => 'VCAFÉ Premium Black Tea',
        'img' => 'VCafe-Black-Tea.jpg',
        'desc' => 'VCAFÉ Premium Black Tea adalah minuman teh hitam premium yang dipadukan dengan bahan alami berkualitas seperti ekstrak jahe hitam, kulit manggis, dan prebiotik inulin.',
        'desc2' => 'Dirancang untuk membantu menjaga kesehatan tubuh secara menyeluruh, terutama meningkatkan metabolisme dan melindungi tubuh dari radikal bebas.',
        'komposisi' => ['Premium Black Tea','Ekstrak Jahe Hitam','Ekstrak Kulit Manggis','Pemanis Alami Nano Sweetener','Prebiotik Inulin'],
        'manfaat' => ['Menghilangkan radikal bebas','Menjaga kesehatan usus dan perut','Melancarkan metabolisme tubuh','Meningkatkan kesehatan jantung','Mengurangi risiko diabetes','Menormalkan kadar gula darah','Berpotensi sebagai anti kanker','Mencegah obesitas','Mengurangi risiko Parkinson','Mempercepat penyembuhan saat sakit','Sumber antioksidan','Menurunkan kadar kolesterol'],
        'video' => 'FPX0kqY8Juw',
    ],
    'vpro10' => [
        'title' => 'V-PRO 10 Whey Protein Volten',
        'img' => 'VPRO10.jpg',
        'desc' => 'V-PRO 10 adalah suplemen protein berkualitas tinggi untuk membantu pembentukan massa otot, meningkatkan energi, serta mendukung program penurunan berat badan.',
        'desc2' => 'Diperkaya dengan whey protein dan ekstrak jahe hitam untuk meningkatkan performa tubuh secara optimal.',
        'komposisi' => ['Whey Protein','Ekstrak Jahe Hitam','Protein Nabati Pendukung','Nutrisi Pendukung Metabolisme'],
        'manfaat' => ['Meningkatkan massa otot','Pembakaran lemak efektif','Menekan nafsu makan','Kontrol berat badan','Blok Karbo & Lemak','Energi alami'],
        'video' => 'L7Jd-6PdwlA',
    ],
    'vr4' => [
        'title' => 'VR4 Xtra Volten',
        'img' => 'VR4.jpg',
        'desc' => 'VR4 Xtra Volten adalah minuman herbal dari bahan alami pilihan seperti ekstrak jahe hitam dan bunga chrysanthemum.',
        'desc2' => 'Dirancang untuk mendukung kestabilan gula darah, tekanan darah, serta meningkatkan stamina dan daya tahan tubuh.',
        'komposisi' => ['Ekstrak Jahe Hitam','Bunga Chrysanthemum','Herbal Alami Pilihan'],
        'manfaat' => ['Menormalkan gula darah','Menjaga tekanan darah stabil','Mendukung kesehatan jantung','Meningkatkan stamina & energi','Menjaga daya tahan tubuh','Antioksidan kuat','Mengurangi risiko penyakit degeneratif','Menjaga kesehatan tulang'],
        'video' => 'rawy5IRMJi8',
    ],
    'vemaxx' => [
        'title' => 'VEMAXX Volten – Your Energy Booster',
        'img' => 'Vemaxx.jpg',
        'desc' => 'VEMAXX adalah minuman suplemen energi berbentuk sachet dari ekstrak herbal alami seperti jahe hitam.',
        'desc2' => 'Dirancang untuk meningkatkan energi, stamina, serta performa tubuh. Praktis dikonsumsi kapan saja.',
        'komposisi' => ['Black Ginger Extract','Butea Superba','Finger Root (Temu Kunci)','Mango Juice Extract'],
        'manfaat' => ['Meningkatkan energi & stamina','Mendukung performa fisik','Meningkatkan vitalitas','Mengurangi rasa lelah','Mendukung metabolisme','Meningkatkan fokus'],
        'video' => 'pqLPa3dLz_o',
    ],
    'vinte' => [
        'title' => 'Fiber Vinté Volten',
        'img' => 'Vinte.jpg',
        'desc' => 'Fiber Vinté adalah suplemen serat premium untuk memenuhi kebutuhan serat harian tubuh secara praktis.',
        'desc2' => 'Diperkaya psyllium husk, inulin, serta ekstrak buah dan sayur untuk pencernaan optimal.',
        'komposisi' => ['Psyllium Husk','Inulin','Premix Buah & Sayur','Stevia','Ekstrak Peach','Ekstrak Aloe Vera'],
        'manfaat' => ['Menurunkan berat badan','Pencernaan sehat','Kontrol kolesterol','Meningkatkan sistem imun','Mencegah sembelit & diare','Regenerasi kulit','Mempercepat penyembuhan luka','Menjaga kesehatan usus'],
        'video' => null,
    ],
    'vtameen' => [
        'title' => 'Vtameen New Zealand Dairy Milk',
        'img' => 'Vtameen.jpg',
        'desc' => 'Vtameen adalah susu premium dari New Zealand, dipadukan dengan ekstrak sarang burung walet, jahe hitam, dan habbatussauda.',
        'desc2' => 'Dirancang untuk menjaga kesehatan, kecantikan dari dalam, serta meningkatkan daya tahan tubuh.',
        'komposisi' => ['Susu Full Cream Bubuk','Non Dairy Creamer','Nano Sweetener','Ekstrak Sarang Burung Walet','Ekstrak Jahe Hitam','Ekstrak Teratai Salju','Habbatussauda','Tri Kalsium Fosfat'],
        'manfaat' => ['Mencerahkan kulit','Mengurangi noda hitam','Kulit halus, kencang, glowing','Anti-aging','Menjaga kesehatan rambut','Sumber kalsium tulang','Meningkatkan imun','Produksi sel darah merah','Mengurangi risiko osteoporosis','Menurunkan kolesterol','Mendukung kesehatan otak','Melancarkan ASI'],
        'video' => '7tnlQzNKWdw',
    ],
];

foreach ($products as $id => $p): ?>
<template id="tmpl-<?= $id ?>">
    <div class="modal-header-image"><img src="/assets/images/product/<?= $p['img'] ?>" alt="<?= $p['title'] ?>"></div>
    <div class="modal-content-text">
        <h2 style="color: #cc0000 !important; font-size: 32px; margin-bottom: 15px;"><?= $p['title'] ?></h2>
        <p style="font-weight: 600; color: #1a1a2e; margin-bottom: 10px;"><?= $p['desc'] ?></p>
        <p><?= $p['desc2'] ?></p>
        <div style="margin-top: 25px; padding: 20px; background: rgba(47,164,215,0.05); border-radius: 20px; border: 1px solid rgba(47,164,215,0.1);">
            <h3 style="color: #2FA4D7; font-size: 18px; margin-bottom: 15px;"><i class="fa-solid fa-leaf"></i> Komposisi</h3>
            <ul style="list-style: none; padding: 0; margin: 0;">
                <?php foreach ($p['komposisi'] as $k): ?>
                <li style="margin-bottom: 8px;"><i class="fa-solid fa-circle-check" style="color: #075e54; margin-right: 10px;"></i> <?= $k ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div style="margin-top: 25px;">
            <h3 style="color: #2FA4D7; font-size: 18px; margin-bottom: 15px;"><i class="fa-solid fa-bolt"></i> Manfaat</h3>
            <ul style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 5px;">
                <?php foreach ($p['manfaat'] as $m): ?>
                <li style="margin-bottom: 8px; font-size: 14px;"><i class="fa-solid fa-circle-check" style="color: #075e54; margin-right: 10px;"></i> <?= $m ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php if ($p['video']): ?>
        <div style="margin-top: 30px;">
            <h3 style="color: #2FA4D7; font-size: 18px; margin-bottom: 15px;"><i class="fa-solid fa-play"></i> Video Produk</h3>
            <div style="aspect-ratio: 16/9; background: #000; border-radius: 15px; overflow: hidden;">
                <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?= $p['video'] ?>" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
        <?php endif; ?>
    </div>
</template>
<?php endforeach; ?>
