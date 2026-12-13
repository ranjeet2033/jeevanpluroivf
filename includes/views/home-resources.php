<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-guides" id="advice" aria-labelledby="advice-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Doctor’s Advice &amp; Guides</p>
            <h2 id="advice-heading">Fertility guides <em>from <?= h($doctor['name']) ?>.</em></h2>
            <p>Practical reading in English and Hindi to help you prepare for your consultation.</p>
        </div>
        <div class="guides-five-grid">
            <?php
            $guideCards = [
                'choosing-an-ivf-centre' => ['Clinic Guide', 'Choosing an IVF Centre'],
                'early-pregnancy-symptoms' => ['Pregnancy Care', 'Early Pregnancy Symptoms'],
                'understanding-ivf-outcomes' => ['Hindi Guide', 'Understanding IVF Outcomes'],
                'unexplained-infertility-hindi' => ['Hindi Guide', 'Unexplained Infertility (Hindi)'],
                'eating-well-before-pregnancy' => ['Nutrition', 'Eating Well Before Pregnancy'],
            ];
            foreach ($guideCards as $slug => [$tag, $fallback]):
                $title = $content['groups']['articles'][$slug][0] ?? $fallback;
                $img = $media[$slug][0] ?? 'fertility-study'; ?>
                <article class="guide-mini-card">
                    <a class="guide-thumb" href="<?= h(pageLink($slug)) ?>">
                        <img src="assets/images/<?= h($img) ?>.webp" alt="" width="480" height="320" loading="lazy">
                        <span class="guide-tag"><?= h($tag) ?></span>
                    </a>
                    <div class="guide-mini-body">
                        <h3><a href="<?= h(pageLink($slug)) ?>"><?= h($title) ?></a></h3>
                        <a class="text-link" href="<?= h(pageLink($slug)) ?>">Read Guide <?= icon('arrow', 14) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="guides-cta-row">
            <a class="button button-outline" href="doctor-advice.php">Browse Patient Resources <?= icon('arrow', 16) ?></a>
            <a class="button button-outline" href="second-opinion.php">IVF Second Opinion <?= icon('out', 15) ?></a>
        </div>
    </div>
</section>

<section class="section home-education" id="resources" aria-labelledby="resource-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Fertility &amp; Health Blog</p>
            <h2 id="resource-heading">Good questions <em>to bring to your visit.</em></h2>
        </div>
        <div class="resource-grid home-article-grid">
            <?php foreach (['preparing-for-ivf' => 'Planning a visit', 'age-and-ivf' => 'Fertility planning', 'fertility-treatment-costs' => 'Practical questions'] as $slug => $category): ?>
                <?php [$title, $intro] = $content['groups']['articles'][$slug]; ?>
                <article class="resource-card editorial-card">
                    <img class="editorial-cover" src="assets/images/<?= h($media[$slug][0]) ?>.webp" alt="" width="720" height="480" loading="lazy">
                    <div class="editorial-card-body">
                        <div class="article-topic"><span><?= h($category) ?></span></div>
                        <h3><a href="<?= h(pageLink($slug)) ?>"><?= h($title) ?></a></h3>
                        <p><?= h($intro) ?></p>
                        <a class="text-link" href="<?= h(pageLink($slug)) ?>" aria-label="Read <?= h($title) ?>">Read Article <?= icon('arrow', 16) ?></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="section-center-cta">
            <a class="button button-outline" href="blog.php">View All Blog Articles <?= icon('arrow', 17) ?></a>
        </div>
    </div>
</section>
