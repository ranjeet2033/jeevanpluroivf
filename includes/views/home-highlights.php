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
                ['family-care', 'Family-centred fertility care', 'Consultation'],
                ['consultation', 'One-on-one specialist discussion', 'Guidance'],
                ['parenthood', 'Supporting your path to parenthood', 'Parenthood'],
                ['embryology', 'Dedicated embryology laboratory', 'IVF Lab'],
                ['waiting-room', 'Calm, private clinic spaces', 'Centres'],
            ];
            foreach ($moments as [$img, $alt, $tag]): ?>
                <figure class="moment-card">
                    <img src="assets/images/<?= h($img) ?>.webp" alt="<?= h($alt) ?>" width="600" height="450" loading="lazy">
                    <figcaption><?= h($tag) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
