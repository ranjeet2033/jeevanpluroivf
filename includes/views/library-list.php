<?php defined('JEEVAN_SITE') || exit; ?>
<?php $collection = $pageKey === 'blog' ? 'articles' : 'conditions'; ?>
<section class="section directory-section" aria-label="<?= h($pageTitle) ?>">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill"><?= $collection === 'articles' ? 'Health Tips &amp; Blogs' : 'Infertility Causes &amp; Conditions' ?></p>
            <h2><?= $collection === 'articles' ? 'Fertility &amp; Pregnancy Articles' : 'Explore Fertility Conditions' ?></h2>
            <p><?= $collection === 'articles' ? 'Evidence-based guides on preparing for IVF, understanding scans, and reproductive health.' : 'Plain-language guides to common fertility conditions so you feel informed before your consultation.' ?></p>
        </div>
        <div class="resource-grid editorial-grid<?= $collection === 'articles' ? ' article-index' : '' ?>">
            <?php foreach ($content['groups'][$collection] as $slug => [$title, $intro]): ?>
                <?php $language = in_array($slug, ['unexplained-infertility-hindi', 'understanding-ivf-outcomes'], true) ? 'hi' : 'en'; ?>
                <article class="resource-card editorial-card about-service-card">
                    <img class="editorial-cover" src="assets/images/<?= h($media[$slug][0]) ?>.webp" alt="<?= h($title) ?>" width="720" height="480" loading="lazy" decoding="async">
                    <div class="editorial-card-body">
                        <span class="cover-category"><?= $collection === 'articles' ? ($language === 'hi' ? 'Hindi article' : 'Health article') : 'Condition guide' ?></span>
                        <h2 lang="<?= h($language) ?>"><a href="<?= h(pageLink($slug)) ?>"><?= h($title) ?></a></h2>
                        <p lang="<?= h($language) ?>"><?= h($intro) ?></p>
                        <a class="text-link" href="<?= h(pageLink($slug)) ?>" aria-label="Read <?= h($title) ?>">Read Guide <?= icon('arrow', 16) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
