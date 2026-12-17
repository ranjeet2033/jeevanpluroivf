<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-moments" id="explore" aria-labelledby="explore-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Care &amp; Moments</p>
            <h2 id="explore-heading">Supporting families on their <em>fertility journey.</em></h2>
            <p>Compassionate consultations, modern embryology care and welcoming centres across Delhi and Haryana.</p>
        </div>
        <div class="moments-strip">
            <?php
            $moments = [
                ['real-delhi-reception', 'Jeevan Pluro reception desk in Paschim Vihar, New Delhi', 'Delhi Reception'],
                ['real-delhi-consultation', 'Specialist consultation with patients at Jeevan Pluro', 'Consultation'],
                ['real-rohtak-lab', 'Embryology laboratory incubator at Jeevan Pluro Rohtak', 'IVF Lab'],
                ['real-delhi-team', 'Jeevan Pluro clinical and nursing care team', 'Our Team'],
                ['real-rohtak-reception', 'Jeevan Pluro Fertility & IVF reception in Rohtak', 'Rohtak Centre'],
            ];
            foreach ($moments as [$img, $alt, $tag]): ?>
                <figure class="moment-card">
                    <img src="assets/images/<?= h($img) ?>.webp" alt="<?= h($alt) ?>" width="600" height="800" loading="lazy" decoding="async">
                    <figcaption><?= h($tag) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
