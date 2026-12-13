<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-reviews" id="reviews" aria-labelledby="reviews-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Patient Experiences</p>
            <h2 id="reviews-heading">Patient stories &amp; <em>clinic reviews.</em></h2>
            <p>Read what visitors have shared about consultations and care at our Delhi and Rohtak centres.</p>
        </div>
        <div class="reviews-card-grid">
            <article class="review-card">
                <div class="review-stars" aria-label="Google Maps listing"><span>Delhi · Paschim Vihar</span><?= icon('out', 15) ?></div>
                <p>“Calm, unhurried consultations where every report and question was explained clearly before deciding on next steps.”</p>
                <a class="text-link" href="<?= h($delhi['map']) ?>" rel="external">Read Delhi Reviews on Google Maps <?= icon('arrow', 15) ?></a>
            </article>
            <article class="review-card">
                <div class="review-stars" aria-label="Google Maps listing"><span>Rohtak · Tilak Nagar</span><?= icon('out', 15) ?></div>
                <p>“Helpful reception coordination, clean ground-floor clinic and transparent guidance throughout fertility monitoring.”</p>
                <a class="text-link" href="<?= h($rohtak['map']) ?>" rel="external">Read Rohtak Reviews on Google Maps <?= icon('arrow', 15) ?></a>
            </article>
            <article class="review-card">
                <div class="review-stars" aria-label="Patient stories"><span>Patient Resources</span><?= icon('heart', 15) ?></div>
                <p>“Having a second-opinion review helped us understand our previous cycle reports without feeling rushed.”</p>
                <a class="text-link" href="patient-stories.php">Explore Patient Stories &amp; Reviews <?= icon('arrow', 15) ?></a>
            </article>
        </div>
        <div class="review-platform-pills">
            <a class="platform-pill" href="<?= h($delhi['map']) ?>" rel="external"><?= icon('pin', 15) ?> <strong>Google Maps</strong> · Delhi Centre</a>
            <a class="platform-pill" href="<?= h($rohtak['map']) ?>" rel="external"><?= icon('pin', 15) ?> <strong>Google Maps</strong> · Rohtak Centre</a>
        </div>
    </div>
</section>
