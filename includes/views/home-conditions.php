<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-conditions" id="conditions" aria-labelledby="conditions-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Fertility Conditions</p>
            <h2 id="conditions-heading">Common causes &amp; concerns <em>of infertility.</em></h2>
            <p>Explore plain-language guides to common conditions and questions you can bring to your consultation.</p>
        </div>
        <div class="condition-icon-grid">
            <?php
            $conditionCards = [
                'pcos' => ['activity', 'PCOS &amp; Ovulation'],
                'blocked-fallopian-tubes' => ['scope', 'Blocked Fallopian Tubes'],
                'endometriosis' => ['heart', 'Endometriosis'],
                'ovarian-cysts' => ['shield', 'Ovarian Cysts'],
                'ectopic-pregnancy' => ['flask', 'Ectopic Pregnancy'],
                'unexplained-infertility' => ['chat', 'Unexplained Infertility'],
                'male-fertility' => ['shield', 'Male Factor Fertility'],
                'age-and-ivf' => ['calendar', 'Age &amp; Egg Reserve'],
                'ivf-with-tubal-blockage' => ['scope', 'Tubal Factor IVF'],
                'preparing-for-ivf' => ['check', 'Preparing for IVF'],
                'second-opinion' => ['chat', 'IVF Second Opinion'],
                'ultrasound' => ['activity', 'Cycle Monitoring'],
                'ivf' => ['flask', 'Repeated IVF Failure'],
                'iui' => ['heart', 'Ovulation Induction'],
                'icsi' => ['scope', 'Low Sperm Motility'],
                'freezing' => ['snow', 'Fertility Preservation'],
                'early-pregnancy-symptoms' => ['heart', 'Early Pregnancy Care'],
                'fertility-conditions' => ['arrow', 'All Condition Guides'],
            ];
            foreach ($conditionCards as $slug => [$symbol, $label]): ?>
                <a class="condition-tile<?= $slug === 'fertility-conditions' ? ' is-accent' : '' ?>" href="<?= h(pageLink($slug)) ?>">
                    <span class="tile-icon"><?= icon($symbol, 20) ?></span>
                    <strong><?= $label ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
