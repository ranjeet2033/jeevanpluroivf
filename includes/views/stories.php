<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section article-section">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <h2>Read public clinic reviews</h2>
            <p>Open a centre’s Google Maps listing to read reviews shared there by patients and visitors.</p>
            <div class="inline-links">
                <?php foreach ($bookableCentres as $centre): ?><a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external"><?= h($centre['name']) ?> on Google Maps <?= icon('out', 16) ?></a><?php endforeach; ?>
            </div>
        </article>
        <aside class="detail-panel"><span class="treatment-icon"><?= icon('heart', 23) ?></span><h2>Share your experience</h2><p>Contact reception if you would like to discuss sharing your story with the clinic.</p><a class="text-link" href="contact.php">Contact Us <?= icon('arrow', 16) ?></a></aside>
    </div>
</section>
