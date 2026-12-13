<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section article-section article-stage">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">01</span>
                <div class="guide-block-body">
                    <h2>Read public clinic reviews</h2>
                    <p>Explore verified Google Maps listings for our active centres in Delhi (Paschim Vihar) and Rohtak (Tilak Nagar) to read reviews shared by patients and families.</p>
                    <div class="inline-links">
                        <?php foreach ($bookableCentres as $centre): ?>
                            <a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external"><?= h($centre['name']) ?> on Google Maps <?= icon('out', 16) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">02</span>
                <div class="guide-block-body">
                    <h2>What patients highlight most</h2>
                    <p>Patients frequently note unhurried consultations with <?= h($doctor['name']) ?>, clear explanations of test reports, and supportive reception coordination at both centres.</p>
                </div>
            </section>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <div class="panel-doctor">
                <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="96" height="96" loading="lazy">
                <div>
                    <strong><?= h($doctor['name']) ?></strong>
                    <small><?= h($doctor['role']) ?></small>
                </div>
            </div>
            <h2>Share your experience</h2>
            <p>Contact reception if you would like to share feedback or arrange your own consultation.</p>
            <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
            <div class="panel-phones">
                <?php foreach ($bookableCentres as $centre): ?>
                    <a href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 14) ?> <span><?= h($centre['name']) ?>:</span> <?= h($centre['phone']) ?></a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</section>
