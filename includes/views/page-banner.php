<?php defined('JEEVAN_SITE') || exit; ?>
<section class="page-banner<?= $pageKey === 'doctor' ? ' profile-banner' : '' ?><?= $bannerMedia ? ' has-photo' : '' ?>" aria-labelledby="page-heading">
    <div class="wrap">
        <nav class="breadcrumbs" lang="en-IN" aria-label="Breadcrumb">
            <a href="./">Home</a>
            <?php if ($parent !== null): ?><a href="<?= h(pageLink($parent)) ?>"><?= h($pages[$parent][0]) ?></a><?php endif; ?>
            <span aria-current="page" lang="<?= h($pageLanguage) ?>"><?= h($pageTitle) ?></span>
        </nav>
        <div class="page-banner-layout">
            <div class="page-banner-copy">
                <p class="eyebrow" lang="en-IN"><?= h($pageLabel) ?></p>
                <h1 id="page-heading"><?= h($pageTitle) ?></h1>
                <p class="page-intro"><?= h($pageIntro) ?></p>
                <?php if ($pageKey === 'doctor'): ?>
                    <ul class="profile-locations">
                        <?php foreach ($bookableCentres as $slug => $centre): ?><li><?= icon('pin', 17) ?> <a href="<?= h($slug) ?>-centre.php"><?= h($centre['name'] . ' · ' . $centre['area']) ?></a></li><?php endforeach; ?>
                    </ul>
                    <div class="inline-links"><a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a><a class="button button-outline" href="contact.php"><?= icon('phone', 17) ?> Reception</a></div>
                <?php elseif (in_array($pageKey, ['about', 'second-opinion', 'contact'], true)): ?>
                    <div class="inline-links"><a class="button button-primary" href="<?= $pageKey === 'contact' ? '#booking' : 'booking.php' ?>">Book a Visit <?= icon('arrow', 17) ?></a><a class="text-link" href="centres.php">Find a Centre <?= icon('pin', 17) ?></a></div>
                <?php elseif ($urgentGuide): ?>
                    <p class="urgent-banner">Sudden severe pain, dizziness or fainting in a possible pregnancy needs immediate emergency care.</p>
                <?php endif; ?>
            </div>
            <?php if ($bannerMedia): ?>
                <figure class="page-banner-photo"><img src="assets/images/<?= h($bannerMedia[0]) ?>.webp" alt="<?= h($bannerMedia[1]) ?>" width="1440" height="960" fetchpriority="high"><?php if ($pageKey !== 'doctor'): ?><figcaption>Illustrative image</figcaption><?php endif; ?></figure>
            <?php endif; ?>
        </div>
    </div>
</section>
