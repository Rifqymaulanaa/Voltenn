<?php /** Testimoni Section Partial */ ?>
<div class="testimonials-categories" style="margin-top: 30px;">
    <style>
        .testimoni-carousel { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: 20px; padding-bottom: 15px; scrollbar-width: thin; scrollbar-color: var(--primary) rgba(255, 255, 255, 0.1); }
        .testimoni-carousel::-webkit-scrollbar { height: 8px; }
        .testimoni-carousel::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
        .testimoni-carousel::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }
        .carousel-landscape { scroll-snap-align: start; flex: 0 0 85%; min-width: 280px; max-width: 600px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 255, 255, 0.1); transition: transform 0.3s ease; }
        @media (min-width: 768px) { .carousel-landscape { flex: 0 0 calc(50% - 10px); } }
        @media (min-width: 1024px) { .carousel-landscape { flex: 0 0 calc(33.333% - 14px); } }
        .carousel-portrait { scroll-snap-align: start; flex: 0 0 60%; min-width: 200px; max-width: 320px; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 255, 255, 0.1); transition: transform 0.3s ease; }
        @media (min-width: 768px) { .carousel-portrait { flex: 0 0 calc(33.333% - 14px); } }
        @media (min-width: 1024px) { .carousel-portrait { flex: 0 0 calc(25% - 15px); } }
    </style>

    <!-- Video Short -->
    <div class="testimoni-category" style="margin-bottom: 50px;">
        <h3 style="color: var(--primary); margin-bottom: 20px; font-size: 24px; font-family: 'Syne', sans-serif;">
            <i class="fa-solid fa-mobile-screen"></i> Video Short</h3>
        <div class="testimoni-carousel">
            <?php
            $shorts = ['5afYLvw4zSA','9PNbyI2bIfE','JtutiT8ic-E','CgSWO734nHk','RmOdTIFfEJo'];
            foreach ($shorts as $vid): ?>
            <div class="carousel-portrait">
                <iframe width="100%" style="aspect-ratio: 9/16;" src="https://www.youtube.com/embed/<?= $vid ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Video Landscape -->
    <div class="testimoni-category" style="margin-bottom: 50px;">
        <h3 style="color: var(--primary); margin-bottom: 20px; font-size: 24px; font-family: 'Syne', sans-serif;">
            <i class="fa-solid fa-video"></i> Video Landscape</h3>
        <div class="testimoni-carousel">
            <?php for ($i = 0; $i < 5; $i++): ?>
            <div class="carousel-landscape">
                <iframe width="100%" height="250" src="https://www.youtube.com/embed/3eUR7mWRt3c" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
