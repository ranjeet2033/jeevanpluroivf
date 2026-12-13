<?php defined('JEEVAN_SITE') || exit; ?>
<!doctype html>
<html lang="<?= h($pageLanguage) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4c2737">
    <title><?= h($home ? $site['name'] . ' | Delhi & Rohtak' : $pageTitle . ' | ' . $site['name']) ?></title>
    <meta name="description" content="<?= h($pageIntro) ?>">
    <?php if ($pageKey === 'missing'): ?>
        <meta name="robots" content="noindex">
    <?php else: ?>
        <link rel="canonical" href="<?= h($site['url'] . ($home ? '' : pageLink($pageKey))) ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= h($home ? $site['name'] : $pageTitle) ?>">
    <meta property="og:description" content="<?= h($pageIntro) ?>">
    <meta property="og:image" content="<?= h($site['url'] . 'assets/images/' . ($bannerMedia[0] ?? 'family-care') . '.webp') ?>">
    <link rel="icon" href="assets/images/favicon.png" type="image/png">
    <link rel="preload" href="assets/fonts/playfair.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/site.css">
    <link rel="stylesheet" href="assets/editorial.css">
    <?php if ($home): ?><link rel="stylesheet" href="assets/home.css"><?php endif; ?>
    <script src="assets/site.js" defer></script>
</head>
<body id="top" class="<?= $home ? 'home-page' : 'inner-page' ?>">
<a class="skip" href="#main">Skip to content</a>
<header lang="en-IN">
    <div class="topbar">
        <div class="wrap topbar-inner">
            <a class="service-region" href="centres.php"><?= icon('pin', 15) ?> Fertility centres in Delhi &amp; Haryana</a>
            <div class="top-phones">
                <a href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 14) ?> <span>Delhi</span> <?= h($delhi['phone']) ?></a>
                <a href="<?= h(telephone($rohtak['phone'])) ?>"><span>Rohtak</span> <?= h($rohtak['phone']) ?></a>
            </div>
        </div>
    </div>
    <div class="navigation">
        <div class="wrap nav-inner">
            <a class="brand" href="./" aria-label="Jeevan Pluro Fertility and IVF home"<?= $home ? ' aria-current="page"' : '' ?>>
                <img src="assets/images/jeevan-mark.webp" width="46" height="46" alt="">
                <span><strong>Jeevan <b>Pluro</b></strong><small>Fertility &amp; IVF</small></span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" hidden><?= icon('menu', 24) ?> <span class="sr-only">Open menu</span></button>
            <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
                <?php foreach ($navMenu as $key => $item):
                    $children = $item['children'] ?? [];
                    $hasChildren = $children !== [];
                    $isMega = !empty($item['mega']);
                    $active = $key === $pageKey || $key === $parent || isset($children[$pageKey]) || ($key === 'doctor-advice' && $resourceSection && !isset($navMenu[$pageKey]) && $parent !== 'blog');
                ?>
                    <div class="nav-item<?= $hasChildren ? ' has-dropdown' : '' ?><?= $isMega ? ' is-mega' : '' ?>">
                        <div class="nav-link-row">
                            <a href="<?= h(pageLink($key)) ?>"<?= $key === $pageKey ? ' aria-current="page"' : ($active ? ' class="nav-active"' : '') ?>><?= h($item['label']) ?></a>
                            <?php if ($hasChildren): ?>
                                <button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Toggle <?= h($item['label']) ?> submenu"><?= icon('chevron', 14) ?></button>
                            <?php endif; ?>
                        </div>
                        <?php if ($hasChildren): ?>
                            <div class="nav-dropdown<?= $isMega ? ' mega-menu' : '' ?>">
                                <?php foreach ($children as $subKey => $sub): ?>
                                    <a href="<?= h(pageLink($subKey)) ?>"<?= $subKey === $pageKey ? ' aria-current="page"' : '' ?>>
                                        <?php if (!empty($sub['icon'])): ?>
                                            <span class="mega-icon"><?= icon($sub['icon'], 17) ?></span>
                                        <?php endif; ?>
                                        <span><?= h($sub['label']) ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>
            <a class="button button-primary nav-book" href="booking.php"<?= $pageKey === 'booking' ? ' aria-current="page"' : '' ?>><?= icon('calendar', 17) ?> Book a Visit</a>
        </div>
    </div>
</header>

<main id="main">
    <?php if (!$home): require __DIR__ . '/page-banner.php'; endif; ?>
