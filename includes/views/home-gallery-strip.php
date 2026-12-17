<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-clinic-gallery" id="clinic-gallery" aria-labelledby="home-gallery-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Our Clinics in Delhi &amp; Rohtak</p>
            <h2 id="home-gallery-heading">Inside Jeevan Pluro <em>Fertility &amp; IVF</em></h2>
            <p>Take a look inside our active fertility centres in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak).</p>
        </div>
        <div class="gallery-grid">
            <?php
            $homeGallery = [
                ['real-delhi-reception', 'Jeevan Pluro Delhi Reception · Paschim Vihar'],
                ['real-rohtak-exterior', 'Jeevan Pluro Rohtak Centre · Delhi Bypass Road'],
                ['real-delhi-consultation', 'Private Specialist Consultation Room'],
                ['real-rohtak-lab', 'Embryology Lab & Incubator · Rohtak'],
                ['real-delhi-ultrasound', 'Ultrasound & Cycle Monitoring Suite'],
                ['real-rohtak-ot', 'OT & Procedure Suite · Rohtak'],
            ];
            foreach ($homeGallery as [$gImg, $gCap]): ?>
                <figure>
                    <img src="assets/images/<?= h($gImg) ?>.webp" alt="<?= h($gCap) ?>" width="1200" height="800" loading="lazy" decoding="async">
                    <figcaption><?= h($gCap) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <div class="section-center-cta">
            <a class="button button-primary" href="gallery.php">View All Clinic Photos <?= icon('arrow', 17) ?></a>
        </div>
    </div>
</section>
