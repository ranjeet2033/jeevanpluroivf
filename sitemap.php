<?php
declare(strict_types=1);

$site = require __DIR__ . '/includes/site.php';
require __DIR__ . '/includes/helpers.php';
$catalogue = require __DIR__ . '/includes/pages.php';
header('Content-Type: application/xml; charset=UTF-8');

$libraryMtime = @filemtime(__DIR__ . '/includes/library.php') ?: time();
$highPriority = ['home', 'treatments', 'fertility-conditions', 'doctor', 'centres', 'booking', 'contact'];

echo '<?xml version="1.0" encoding="UTF-8"?>', PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', PHP_EOL;
foreach ($catalogue['pages'] as $pageKey => $pageMeta) {
    if ($pageKey === 'missing') {
        continue;
    }
    if (str_ends_with($pageKey, '-centre')) {
        $cSlug = substr($pageKey, 0, -7);
        if (isset($site['centres'][$cSlug]) && !$site['centres'][$cSlug]['open']) {
            continue;
        }
    }
    $file = __DIR__ . '/' . ($pageKey === 'home' ? 'index.php' : $pageKey . '.php');
    $mtime = max(@filemtime($file) ?: $libraryMtime, $libraryMtime);
    $url = $site['url'] . ($pageKey === 'home' ? '' : pageLink($pageKey));
    $priority = $pageKey === 'home' ? '1.0' : (in_array($pageKey, $highPriority, true) ? '0.9' : ($pageKey === 'privacy' ? '0.3' : '0.8'));
    $freq = $pageKey === 'home' || $pageKey === 'blog' ? 'weekly' : 'monthly';

    echo '  <url>', PHP_EOL;
    echo '    <loc>', htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8'), '</loc>', PHP_EOL;
    echo '    <lastmod>', gmdate('Y-m-d', $mtime), '</lastmod>', PHP_EOL;
    echo '    <changefreq>', $freq, '</changefreq>', PHP_EOL;
    echo '    <priority>', $priority, '</priority>', PHP_EOL;
    echo '  </url>', PHP_EOL;
}
echo '</urlset>', PHP_EOL;
