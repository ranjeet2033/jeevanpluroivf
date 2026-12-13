<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section profile-content">
    <div class="wrap">
        <nav class="section-jumps" aria-label="Doctor profile sections">
            <a href="#overview">Overview</a><a href="#areas-of-care">Areas of Care</a><a href="#locations">Consultation Locations</a>
        </nav>
        <div class="profile-overview reading-content" id="overview">
            <p class="eyebrow">Overview</p><h2>Consulting with <?= h($doctor['name']) ?></h2>
            <p>Dr. Priya Dahiya sees fertility patients at Jeevan Pluro in Paschim Vihar and Rohtak. At an appointment, you can review your history and any previous reports and discuss what further assessment or treatment may be appropriate.</p>
            <p>If you are already undergoing treatment, bring the most recent plan and write down what you want to understand before deciding on next steps.</p>
            <a class="text-link" href="<?= h($doctor['profile']) ?>" rel="external">View Pluro Profile <?= icon('out', 16) ?></a>
        </div>
        <section class="profile-areas" id="areas-of-care" aria-labelledby="profile-areas-heading">
            <div class="section-heading"><p class="eyebrow">Areas of Care</p><h2 id="profile-areas-heading">What you can discuss</h2></div>
            <div class="resource-grid">
                <?php foreach (['fertility-conditions' => ['scope', 'Fertility Evaluation'], 'treatments' => ['flask', 'IVF & IUI Planning'], 'second-opinion' => ['chat', 'Second Opinions']] as $key => [$symbol, $name]): ?>
                    <article class="resource-card"><span class="treatment-icon"><?= icon($symbol, 23) ?></span><h3><?= h($name) ?></h3><p><?= h($pages[$key][1]) ?></p><a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Explore <?= h($name) ?>">Explore <?= icon('arrow', 17) ?></a></article>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="profile-areas" id="locations" aria-labelledby="profile-locations-heading">
            <div class="section-heading"><h2 id="profile-locations-heading">Consultation Locations</h2><p>Ask reception for the next available appointment with <?= h($doctor['name']) ?>.</p></div>
            <div class="resource-grid resource-grid-two">
                <?php foreach ($bookableCentres as $slug => $centre): ?>
                    <article class="resource-card"><span class="treatment-icon"><?= icon('pin', 23) ?></span><h3><?= h($centre['name'] . ' (' . $centre['area'] . ')') ?></h3><p><?= h($centre['address']) ?></p><a class="text-link" href="booking.php?centre=<?= h($slug) ?>#booking">Book This Centre <?= icon('arrow', 16) ?></a></article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
