<?php
declare(strict_types=1);

$site = require __DIR__ . '/includes/site.php';
require __DIR__ . '/includes/helpers.php';
$catalogue = require __DIR__ . '/includes/pages.php';
header('Content-Type: application/xml; charset=UTF-8');

echo '<?xml version="1.0" encoding="UTF-8"?>', PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', PHP_EOL;
foreach (array_keys($catalogue['pages']) as $pageKey) {
    $url = $site['url'] . ($pageKey === 'home' ? '' : pageLink($pageKey));
    echo '  <url><loc>', htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8'), '</loc></url>', PHP_EOL;
}
echo '</urlset>', PHP_EOL;
