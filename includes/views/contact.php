<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section">
    <div class="wrap">
        <div class="section-heading"><p class="eyebrow">Call or Visit</p><h2>Choose your reception desk</h2><p>Call your preferred centre to check current hours, consultation fees and appointment availability.</p></div>
        <div class="resource-grid resource-grid-two">
            <?php foreach ($bookableCentres as $slug => $centre): ?>
                <article class="resource-card contact-card">
                    <span class="treatment-icon"><?= icon('phone', 24) ?></span>
                    <h2><?= h($centre['name']) ?> Reception</h2>
                    <p><?= h($centre['address']) ?></p>
                    <a class="button button-primary" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($centre['phone']) ?></a>
                    <a class="text-link" href="<?= h($centre['map']) ?>" aria-label="Directions to <?= h($centre['name']) ?>">Get Directions <?= icon('out', 16) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="section-more inline-links"><a class="button button-outline" href="#booking">Request a Consultation <?= icon('arrow', 17) ?></a><a class="text-link" href="doctor.php">Meet Your Specialist <?= icon('out', 16) ?></a></div>
    </div>
</section>
