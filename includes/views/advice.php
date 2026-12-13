<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill">Patient Resources</p>
            <h2>Guides, checklists &amp; clinic resources</h2>
            <p>Everything you need to prepare for a fertility consultation, understand options, and connect with our centres.</p>
        </div>
        <div class="resource-grid editorial-grid article-index">
            <?php foreach (['preparing-for-ivf', 'pcos', 'age-and-ivf', 'second-opinion', 'fertility-conditions', 'blog', 'faqs', 'gallery', 'patient-stories', 'contact'] as $key): ?>
                <article class="resource-card editorial-card about-service-card">
                    <img class="editorial-cover" src="assets/images/<?= h($media[$key][0]) ?>.webp" alt="<?= h($pages[$key][0]) ?>" width="720" height="480" loading="lazy" decoding="async">
                    <div class="editorial-card-body">
                        <span class="cover-category"><?= h($pages[$key][2] ?: 'Resource') ?></span>
                        <h2><a href="<?= h(pageLink($key)) ?>"><?= h($pages[$key][0]) ?></a></h2>
                        <p><?= h($pages[$key][1]) ?></p>
                        <a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Open <?= h($pages[$key][0]) ?>">Explore <?= icon('arrow', 16) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
