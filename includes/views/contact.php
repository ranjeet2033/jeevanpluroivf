<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill">Call or Visit</p>
            <h2>Choose your reception desk</h2>
            <p>Call your preferred centre to check current hours, consultation fees and appointment availability.</p>
        </div>
        <div class="resource-grid resource-grid-two">
            <?php foreach ($bookableCentres as $slug => $centre): ?>
                <article class="resource-card contact-card about-service-card">
                    <span class="treatment-icon"><?= icon('phone', 24) ?></span>
                    <h2><?= h($centre['name']) ?> · <?= h($centre['area']) ?></h2>
                    <p><?= h($centre['address']) ?></p>
                    <div class="inline-links">
                        <a class="button button-primary" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($centre['phone']) ?></a>
                        <a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external" aria-label="Directions to <?= h($centre['name']) ?>">Get Directions <?= icon('out', 16) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="about-services-cta">
            <div class="inline-links">
                <a class="button button-outline" href="doctor.php">Meet <?= h($doctor['name']) ?> <?= icon('arrow', 17) ?></a>
                <?php if (!empty($site['social']['instagram'])): ?>
                    <a class="button button-outline" href="<?= h($site['social']['instagram']) ?>" rel="external noopener noreferrer"><?= icon('instagram', 16) ?> Follow <?= h($site['social']['instagram_handle']) ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
