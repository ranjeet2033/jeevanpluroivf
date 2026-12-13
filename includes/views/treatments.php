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
                $treatmentCards = [
                    'ivf' => ['IVF (In Vitro Fertilization)', 'flask', 'treatment-ivf'],
                    'iui' => ['IUI (Intrauterine Insemination)', 'heart', 'treatment-iui'],
                    'icsi' => ['ICSI (Intracytoplasmic Sperm Injection)', 'scope', 'treatment-icsi'],
                    'assisted-hatching' => ['Laser Assisted Hatching', 'activity', 'treatment-hatching'],
                    'blastocyst-transfer' => ['Blastocyst Culture', 'flask', 'treatment-blastocyst'],
                    'freezing' => ['Oocyte (Egg) Freezing', 'snow', 'treatment-freezing'],
                    'hysteroscopy-laparoscopy' => ['Hysteroscopy &amp; Laparoscopic Procedures', 'scope', 'treatment-hysteroscopy'],
                    'embryo-glue' => ['Embryo Glue Technique', 'flask', 'treatment-embryo-glue'],
                    'frozen-embryo-transfer' => ['Frozen Embryo Transfer (FET)', 'heart', 'treatment-fet'],
                    'ohss-management' => ['Ovarian Hyperstimulation Syndrome (OHSS) Management', 'shield', 'treatment-ohss'],
                ];
                foreach ($treatmentCards as $slug => [$title, $sym, $img]): ?>
                    <a class="treatment-overlay-card" href="<?= h(pageLink($slug)) ?>">
                        <img src="assets/images/<?= h($img) ?>.webp" alt="<?= h(strip_tags($title)) ?>" width="480" height="480" loading="lazy">
                        <div class="treatment-overlay-scrim"></div>
                        <div class="treatment-overlay-content">
                            <h3><?= $title ?></h3>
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
            <div class="section-heading centered-heading">
                <p class="eyebrow banner-pill">Treatments &amp; Procedures</p>
                <h2>Comprehensive Fertility Treatments</h2>
                <p>Explore clinical procedures, laboratory techniques, and supportive fertility care options you can discuss with <?= h($doctor['name']) ?>.</p>
            </div>
            <div class="treatment-grid">
                <?php foreach ($content['groups']['treatments'] as $slug => [$title, $intro]):
                    $tIcon = $site['treatments'][$slug]['icon'] ?? 'scope';
                    $tImg = $media[$slug][0] ?? 'treatment-ivf';
                ?>
                    <article class="treatment-card editorial-card about-service-card">
                        <img class="editorial-cover" src="assets/images/<?= h($tImg) ?>.webp" alt="<?= h($title) ?>" width="720" height="480" loading="lazy">
                        <div class="editorial-card-body">
                            <span class="editorial-icon"><?= icon($tIcon, 20) ?></span>
                            <h3><a href="<?= h(pageLink($slug)) ?>"><?= h($title) ?></a></h3>
                            <p><?= h($intro) ?></p>
                            <a class="text-link" href="<?= h(pageLink($slug)) ?>" aria-label="Learn about <?= h($title) ?>">Read Treatment Guide <?= icon('arrow', 16) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="treatment-source">Learn more from <a href="https://www.reproductivefacts.org/news-and-publications/fact-sheets-and-infographics/" rel="external">ASRM patient education <?= icon('out', 13) ?></a></p>
        </div>
    </section>
<?php endif; ?>
