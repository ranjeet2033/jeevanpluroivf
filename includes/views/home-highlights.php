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
                ['moment-1', 'Fertility specialist holding newborn twins in the clinic', 'Twin Joy'],
                ['moment-2', 'Specialist cradling swaddled newborns at the fertility centre', 'New Beginnings'],
                ['moment-3', 'Clinician smiling with a newborn baby in the consultation room', 'Personal Care'],
                ['moment-4', 'Happy parents and doctor celebrating their newborn at the clinic', 'Family Care'],
                ['moment-5', 'Doctor and mother holding her newborn baby in the clinic office', 'Parenthood'],
            ];
            foreach ($moments as [$img, $alt, $tag]): ?>
                <figure class="moment-card">
                    <img src="assets/images/<?= h($img) ?>.webp" alt="<?= h($alt) ?>" width="600" height="800" loading="lazy">
                    <figcaption><?= h($tag) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
