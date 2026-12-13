<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section">
    <div class="wrap feature-layout">
        <div class="reading-content">
            <p class="eyebrow">Who We Are</p><h2>Fertility care in Delhi and Haryana</h2>
            <p>Jeevan Pluro offers fertility consultations in Paschim Vihar and Rohtak. Patients can review earlier reports with a specialist and discuss testing, options such as IVF and IUI, and the next steps for their circumstances.</p>
            <h2>Preparing for your first conversation</h2>
            <p>Bring any previous scan or treatment reports and a list of questions. If you have an existing plan, you can ask the specialist to review it at a second-opinion appointment.</p>
            <div class="inline-links"><a class="button button-primary" href="doctor.php">Meet Dr. Priya Dahiya <?= icon('arrow', 18) ?></a><a class="button button-outline" href="centres.php">Our Centres <?= icon('pin', 17) ?></a></div>
        </div>
        <figure class="feature-photo"><img src="assets/images/clinic-visit.webp" alt="Illustration of a fertility consultation" width="1440" height="960" loading="lazy"><figcaption>Illustrative image</figcaption></figure>
    </div>
</section>
<section class="section about-services">
    <div class="wrap">
        <div class="section-heading"><p class="eyebrow">Care at Jeevan Pluro</p><h2>Consultations and services</h2><p>Explore the options you may want to discuss with the care team.</p></div>
        <div class="resource-grid">
            <?php foreach (['ivf', 'iui', 'icsi', 'freezing', 'male-fertility', 'ultrasound'] as $key): ?>
                <article class="resource-card"><span class="treatment-icon"><?= icon($site['treatments'][$key]['icon'], 22) ?></span><h3><?= h($site['treatments'][$key]['name']) ?></h3><p><?= h($site['treatments'][$key]['detail']) ?></p><a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Explore <?= h($site['treatments'][$key]['name']) ?>">Explore <?= icon('arrow', 16) ?></a></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section">
    <div class="wrap feature-layout about-visit">
        <figure class="feature-photo"><img src="assets/images/waiting-room.webp" alt="Illustrated reception and waiting area" width="1440" height="960" loading="lazy"><figcaption>Illustrative image</figcaption></figure>
        <div class="reading-content"><p class="eyebrow">Plan a Visit</p><h2>Choose your nearest centre</h2><p>Delhi (Paschim Vihar) and Rohtak reception desks can help with appointment availability, directions and what to bring.</p><div class="inline-links"><a class="button button-primary" href="centres.php">Find Your Centre <?= icon('pin', 17) ?></a><a class="text-link" href="gallery.php">Explore the Gallery <?= icon('arrow', 17) ?></a></div></div>
    </div>
</section>
