<?php defined('JEEVAN_SITE') || exit; ?>
<!doctype html>
<html lang="<?= h($pageLanguage) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4c2737">
    <title><?= h($seo['title']) ?></title>
    <meta name="description" content="<?= h($seo['description']) ?>">
    <meta name="robots" content="<?= h($seo['robots']) ?>">
    <?php if ($pageKey !== 'missing'): ?>
        <link rel="canonical" href="<?= h($seo['canonical']) ?>">
    <?php endif; ?>
    <?php foreach ($seo['hreflang'] ?? [] as $langCode => $altUrl): ?>
        <link rel="alternate" hreflang="<?= h($langCode) ?>" href="<?= h($altUrl) ?>">
    <?php endforeach; ?>
    <?php if (!empty($site['seo']['gsc_verification'])): ?>
        <meta name="google-site-verification" content="<?= h($site['seo']['gsc_verification']) ?>">
    <?php endif; ?>
    <?php if (!empty($site['seo']['bing_verification'])): ?>
        <meta name="msvalidate.01" content="<?= h($site['seo']['bing_verification']) ?>">
    <?php endif; ?>
    <meta property="og:type" content="<?= h($seo['og_type']) ?>">
    <meta property="og:site_name" content="<?= h($site['name']) ?>">
    <meta property="og:locale" content="<?= h($seo['locale']) ?>">
    <meta property="og:title" content="<?= h($seo['title']) ?>">
    <meta property="og:description" content="<?= h($seo['description']) ?>">
    <meta property="og:url" content="<?= h($seo['canonical']) ?>">
    <meta property="og:image" content="<?= h($seo['og_image']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= h($seo['title']) ?>">
    <meta name="twitter:description" content="<?= h($seo['description']) ?>">
    <meta name="twitter:image" content="<?= h($seo['og_image']) ?>">
    <link rel="icon" href="assets/images/favicon.png" type="image/png">
    <link rel="preload" href="assets/fonts/playfair.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/dm-sans.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/site.css?v=<?= @filemtime(__DIR__ . '/../../assets/site.css') ?: 1 ?>">
    <link rel="stylesheet" href="assets/editorial.css?v=<?= @filemtime(__DIR__ . '/../../assets/editorial.css') ?: 1 ?>">
    <?php if ($home): ?><link rel="stylesheet" href="assets/home.css?v=<?= @filemtime(__DIR__ . '/../../assets/home.css') ?: 1 ?>"><?php endif; ?>
    <script src="assets/site.js?v=<?= @filemtime(__DIR__ . '/../../assets/site.js') ?: 1 ?>" defer></script>
    <?php if ($jsonLd !== []): ?>
        <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endif; ?>
    <?php if (!empty($site['seo']['ga4_id'])): ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= h($site['seo']['ga4_id']) ?>"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= h($site['seo']['ga4_id']) ?>');</script>
    <?php endif; ?>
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
            <a class="header-utility header-utility-left" href="<?= h(telephone($delhi['phone'])) ?>">
                <small>Instant Appointment</small>
                <strong><?= h($delhi['phone']) ?></strong>
            </a>
            <a class="brand" href="./" aria-label="Jeevan Pluro Fertility and IVF home"<?= $home ? ' aria-current="page"' : '' ?>>
                <img src="assets/images/jeevan-mark.webp" width="46" height="46" alt="">
                <span><strong>Jeevan <b>Pluro</b></strong><small>Fertility &amp; IVF</small></span>
            </a>
            <a class="header-utility header-utility-right" href="booking.php">
                <small>Request an</small>
                <strong>Get Appointment</strong>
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
            <?php $waQuickUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $delhi['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro Fertility & IVF, I would like to book a consultation.'); ?>
            <a class="button button-primary nav-book nav-whatsapp" href="<?= h($waQuickUrl) ?>" rel="external noopener noreferrer" aria-label="Book consultation on WhatsApp"><?= icon('whatsapp', 17) ?> WhatsApp</a>
        </div>
    </div>
</header>

<main id="main">
    <?php if (!$home): require __DIR__ . '/page-banner.php'; endif; ?>
