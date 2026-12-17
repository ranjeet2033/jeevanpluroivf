<?php defined('JEEVAN_SITE') || exit; ?>
<?php
$realGallery = require dirname(__DIR__) . '/real-gallery.php';
$captions = [
    'real-delhi-reception.webp' => 'Delhi Reception · Paschim Vihar',
    'real-delhi-lounge.webp' => 'Waiting Lounge · Paschim Vihar',
    'real-delhi-frontdesk.webp' => 'Reception & Patient Support Desk',
    'real-delhi-consultation.webp' => 'Private Specialist Consultation Room',
    'real-delhi-ultrasound.webp' => 'Ultrasound & Cycle Monitoring Suite',
    'real-delhi-procedure.webp' => 'Sterile Procedure Suite · Delhi',
    'real-delhi-team.webp' => 'Jeevan Pluro Clinical Team · Delhi',
    'real-delhi-recovery.webp' => 'Patient Recovery Ward · Delhi',
    'real-delhi-familywall.webp' => 'Patient Family & Gratitude Wall',
    'real-rohtak-exterior.webp' => 'Rohtak Centre Exterior · Delhi Bypass Road',
    'real-rohtak-reception.webp' => 'Rohtak Reception Desk',
    'real-rohtak-specialist.webp' => 'Clinical Specialist · Rohtak',
    'real-rohtak-lab.webp' => 'Embryology Lab & Incubator · Rohtak',
    'real-rohtak-ot.webp' => 'OT & Ultrasound Suite · Rohtak',
    'real-rohtak-pharmacy.webp' => 'In-House Pharmacy · Rohtak',
];
?>
<section class="section directory-section">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill">Delhi Centre · Paschim Vihar</p>
            <h2>Paschim Vihar Clinic &amp; Care Team (<?= count($realGallery['delhi']) + 1 ?> Photos)</h2>
            <p>Real photographs from our Paschim Vihar, New Delhi fertility centre, consultation rooms, ultrasound suite, and clinical team.</p>
        </div>
        <div class="gallery-grid">
            <figure><img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="882" height="874"><figcaption><?= h($doctor['name']) ?> · Lead Specialist</figcaption></figure>
            <?php foreach ($realGallery['delhi'] as $idx => $file):
                $cap = $captions[$file] ?? ('Paschim Vihar Fertility Centre · Photo ' . ($idx + 1));
            ?>
                <figure><img src="assets/images/<?= h($file) ?>" alt="<?= h($cap) ?>" width="1080" height="720" loading="lazy" decoding="async"><figcaption><?= h($cap) ?></figcaption></figure>
            <?php endforeach; ?>
        </div>

        <div class="section-heading centered-heading gallery-section-gap">
            <p class="eyebrow banner-pill">Rohtak Centre · Tilak Nagar</p>
            <h2>Rohtak Clinic, Lab &amp; Facilities (<?= count($realGallery['rohtak']) ?> Photos)</h2>
            <p>Real photographs from our Tilak Nagar, Rohtak fertility centre, embryology incubator, pharmacy, and OT suite.</p>
        </div>
        <div class="gallery-grid">
            <?php foreach ($realGallery['rohtak'] as $idx => $file):
                $cap = $captions[$file] ?? ('Rohtak Fertility Centre · Photo ' . ($idx + 1));
            ?>
                <figure><img src="assets/images/<?= h($file) ?>" alt="<?= h($cap) ?>" width="1080" height="720" loading="lazy" decoding="async"><figcaption><?= h($cap) ?></figcaption></figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
