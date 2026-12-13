<?php defined('JEEVAN_SITE') || exit; ?>
<?php if ($home): ?>
    <section class="section home-treatments-band" id="treatments" aria-labelledby="treatments-heading">
        <div class="wrap">
            <div class="section-heading centered-heading">
                <p class="eyebrow">Treatments &amp; Services</p>
                <h2 id="treatments-heading">Our Fertility <em>Treatments</em></h2>
                <p>Explore clinical procedures and laboratory options you can discuss with <?= h($doctor['name']) ?>.</p>
            </div>
            <div class="treatment-overlay-grid">
                <?php
                $treatmentCards = [];
                foreach ($visibleTreatments as $key => $treatment) {
                    $treatmentCards[$key] = [$treatment['name'], $treatment['icon'], $media[$key][0] ?? 'embryology'];
                }
                foreach (array_diff_key($content['groups']['treatments'], $site['treatments']) as $slug => [$title]) {
                    $treatmentCards[$slug] = [$title, 'scope', $media[$slug][0] ?? 'microscope-detail'];
                }
                $treatmentCards['second-opinion'] = ['IVF Second Opinion', 'chat', 'consultation'];
                $treatmentCards['ivf-pregnancy-care'] = ['IVF Pregnancy Care', 'heart', 'pregnancy-care'];
                foreach ($treatmentCards as $slug => [$title, $sym, $img]): ?>
                    <a class="treatment-overlay-card" href="<?= h(pageLink($slug)) ?>">
                        <img src="assets/images/<?= h($img) ?>.webp" alt="" width="480" height="360" loading="lazy">
                        <div class="treatment-overlay-scrim"></div>
                        <div class="treatment-overlay-content">
                            <span class="overlay-icon"><?= icon($sym, 18) ?></span>
                            <h3><?= h($title) ?></h3>
                            <span class="overlay-more">Learn more <?= icon('arrow', 14) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="section-center-cta">
                <a class="button button-outline" href="treatments.php">View All Treatments &amp; Guides <?= icon('arrow', 17) ?></a>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="section treatments" id="treatments" aria-labelledby="page-heading">
        <div class="wrap">
            <h2 class="sr-only">Consultation Options</h2>
            <div class="treatment-grid">
                <?php foreach ($visibleTreatments as $key => $treatment): ?>
                    <article class="treatment-card editorial-card">
                        <img class="editorial-cover" src="assets/images/<?= h($media[$key][0]) ?>.webp" alt="" width="720" height="480" loading="lazy">
                        <div class="editorial-card-body">
                            <span class="editorial-icon"><?= icon($treatment['icon'], 21) ?></span>
                            <h3><a href="<?= h($key) ?>.php"><?= h($treatment['name']) ?></a></h3>
                            <p><?= h($treatment['detail']) ?></p>
                            <a class="text-link" href="<?= h($key) ?>.php" aria-label="Learn about <?= h($treatment['name']) ?>">View Treatment <?= icon('arrow', 16) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="supplemental-guides">
                <h2>Lab Procedure Guides</h2>
                <p>Learn about procedures that can come up during IVF and ask your centre about availability.</p>
                <div class="inline-links">
                    <?php foreach (array_diff_key($content['groups']['treatments'], $site['treatments']) as $slug => [$title]): ?>
                        <a class="button button-outline" href="<?= h(pageLink($slug)) ?>"><?= h($title) ?> <?= icon('arrow', 16) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <p class="treatment-source">Learn more from <a href="https://www.reproductivefacts.org/news-and-publications/fact-sheets-and-infographics/" rel="external">ASRM patient education <?= icon('out', 13) ?></a></p>
        </div>
    </section>
<?php endif; ?>
