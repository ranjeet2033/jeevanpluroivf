<?php defined('JEEVAN_SITE') || exit; ?>
<section class="page-banner<?= $pageKey === 'doctor' ? ' profile-banner' : '' ?><?= $bannerMedia ? ' has-photo' : '' ?>" aria-labelledby="page-heading">
    <div class="wrap">
        <div class="page-banner-layout">
            <div class="page-banner-copy">
                <nav class="breadcrumbs" lang="en-IN" aria-label="Breadcrumb">
                    <a href="./">Home</a>
                    <?php if ($parent !== null): ?><a href="<?= h(pageLink($parent)) ?>"><?= h($pages[$parent][0]) ?></a><?php endif; ?>
                    <span aria-current="page" lang="<?= h($pageLanguage) ?>"><?= h($pageTitle) ?></span>
                </nav>
                <?php if ($pageLabel !== ''): ?>
                    <p class="eyebrow banner-pill" lang="en-IN"><?= h($pageLabel) ?></p>
                <?php endif; ?>
                <h1 id="page-heading" lang="<?= h($pageLanguage) ?>"><?= h($pageTitle) ?></h1>
                <p class="page-intro" lang="<?= h($pageLanguage) ?>"><?= h($pageIntro) ?></p>
                <?php if ($pageKey === 'doctor'): ?>
                    <ul class="profile-locations">
                        <?php foreach ($bookableCentres as $slug => $centre): ?><li><?= icon('pin', 17) ?> <a href="<?= h($slug) ?>-centre.php"><?= h($centre['name'] . ' · ' . $centre['area']) ?></a></li><?php endforeach; ?>
                    </ul>
                    <div class="inline-links"><a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a><a class="button button-outline" href="contact.php"><?= icon('phone', 17) ?> Reception</a></div>
                <?php elseif ($urgentGuide): ?>
                    <p class="urgent-banner">Sudden severe pain, dizziness or fainting in a possible pregnancy needs immediate emergency care.</p>
                <?php elseif (!in_array($pageKey, ['booking', 'privacy', 'missing'], true)): ?>
                    <?php $bannerBookUrl = $pageKey === 'contact' ? '#booking' : ($slot === 'treatments' && isset($site['treatments'][$pageKey]) ? 'booking.php?treatment=' . $pageKey . '#booking' : 'booking.php'); ?>
                    <div class="inline-links">
                        <a class="button button-primary" href="<?= h($bannerBookUrl) ?>">Book a Consultation <?= icon('arrow', 17) ?></a>
                        <a class="button button-outline" href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 16) ?> Call <?= h($delhi['phone']) ?></a>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($bannerMedia): ?>
                <figure class="page-banner-photo">
                    <img src="assets/images/<?= h($bannerMedia[0]) ?>.webp" alt="<?= h($bannerMedia[1]) ?>" width="1440" height="960" fetchpriority="high">
                </figure>
            <?php endif; ?>
        </div>
    </div>
</section>
