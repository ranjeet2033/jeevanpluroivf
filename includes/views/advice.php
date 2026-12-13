<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section">
    <div class="wrap resource-grid editorial-grid article-index">
        <?php foreach (['preparing-for-ivf', 'pcos', 'age-and-ivf', 'second-opinion', 'fertility-conditions', 'blog', 'faqs', 'gallery', 'patient-stories', 'contact'] as $key): ?>
            <article class="resource-card editorial-card">
                <img class="editorial-cover" src="assets/images/<?= h($media[$key][0]) ?>.webp" alt="" width="720" height="480" loading="lazy">
                <div class="editorial-card-body"><h2><a href="<?= h(pageLink($key)) ?>"><?= h($pages[$key][0]) ?></a></h2><p><?= h($pages[$key][1]) ?></p><a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Open <?= h($pages[$key][0]) ?>">Explore <?= icon('arrow', 16) ?></a></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
