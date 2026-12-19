<?php
declare(strict_types=1);

if (!isset($pageKey)) {
    http_response_code(404);
    exit;
}

define('JEEVAN_SITE', true);
date_default_timezone_set('Asia/Kolkata');
$site = require __DIR__ . '/site.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/seo.php';
$media = require __DIR__ . '/media.php';
$catalogue = require __DIR__ . '/pages.php';
$pages = $catalogue['pages'];
$content = $catalogue['content'];
$home = $pageKey === 'home';
$delhi = $site['centres']['delhi'];
$rohtak = $site['centres']['rohtak'];
$doctor = $site['doctor'];
$associateDoctors = $site['associate_doctors'];
$bookableCentres = array_filter($site['centres'], static fn(array $centre): bool => $centre['open']);

if ($home && PHP_SAPI !== 'cli' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
    if (str_ends_with($reqPath, '/index.php')) {
        $qs = $_SERVER['QUERY_STRING'] ?? '';
        header('Location: ./' . ($qs !== '' ? '?' . $qs : ''), true, 301);
        exit;
    }
    $legacy = array_intersect_key($_GET, array_flip(['centre', 'treatment']));
    if ($legacy) {
        header('Location: booking.php?' . http_build_query($legacy) . '#booking', true, 302);
        exit;
    }
}

if (in_array($pageKey, ['booking', 'contact', 'home'], true)) {
    require __DIR__ . '/booking.php';
}

if (!isset($pages[$pageKey])) {
    http_response_code(404);
    $pageKey = 'missing';
}

$page = $pages[$pageKey] ?? ['Page not found', 'Use the navigation to find a clinic page.', '404', ['missing']];
[$pageTitle, $pageIntro, $pageLabel, $views] = $page;
$parent = $page[4] ?? null;
$slot = $page[5] ?? null;
$bannerMedia = $media[$pageKey] ?? null;
$urgentGuide = in_array($pageKey, ['ectopic-pregnancy', 'early-pregnancy-symptoms'], true);
$visibleTreatments = $site['treatments'];
$visibleCentres = $home ? $bookableCentres : $site['centres'];
$nav = ['home' => 'Home', 'about' => 'About Us', 'fertility-conditions' => 'Infertility Causes?', 'treatments' => 'Fertility Treatments', 'doctor-advice' => 'More', 'blog' => 'Health Tips Blogs', 'contact' => 'Contact us'];
$navMenu = [
    'home' => ['label' => 'Home'],
    'about' => [
        'label' => 'About Us',
        'children' => [
            'about' => ['label' => 'About Jeevan Pluro'],
            'doctor' => ['label' => 'Dr. Priya Dahiya'],
            'centres' => ['label' => 'Our Centres'],
            'delhi-centre' => ['label' => 'Delhi Centre (Paschim Vihar)'],
            'rohtak-centre' => ['label' => 'Rohtak Centre (Tilak Nagar)'],
            'gallery' => ['label' => 'Clinic Gallery'],
        ],
    ],
    'fertility-conditions' => [
        'label' => 'Infertility Causes?',
        'mega' => true,
        'children' => [
            'pcos' => ['label' => 'PCOS Treatment', 'icon' => 'activity'],
            'ectopic-pregnancy' => ['label' => 'Ectopic Pregnancy', 'icon' => 'flask'],
            'ovarian-cysts' => ['label' => 'Ovarian Cysts', 'icon' => 'shield'],
            'blocked-fallopian-tubes' => ['label' => 'Blocked Fallopian Tube', 'icon' => 'scope'],
            'endometriosis' => ['label' => 'Endometriosis', 'icon' => 'heart'],
            'hormonal-imbalance' => ['label' => 'Hormonal Imbalance', 'icon' => 'activity'],
            'ovulation-disorders' => ['label' => 'Ovulation Disorders', 'icon' => 'calendar'],
            'irregular-menstrual-cycles' => ['label' => 'Irregular Menstrual Cycles', 'icon' => 'calendar'],
            'low-ovarian-reserve' => ['label' => 'Low Ovarian Reserve (Poor Egg Count)', 'icon' => 'flask'],
            'premature-ovarian-insufficiency' => ['label' => 'Premature Ovarian Insufficiency (POI)', 'icon' => 'shield'],
            'uterine-fibroids' => ['label' => 'Uterine Fibroids', 'icon' => 'scope'],
            'uterine-abnormalities' => ['label' => 'Uterine Abnormalities (Septum, Shape Issues)', 'icon' => 'scope'],
            'thin-endometrium' => ['label' => 'Thin Endometrium (Lining Issues)', 'icon' => 'heart'],
            'endometrial-polyps' => ['label' => 'Endometrial Polyps', 'icon' => 'flask'],
            'pelvic-inflammatory-disease' => ['label' => 'Pelvic Inflammatory Disease (PID)', 'icon' => 'shield'],
            'recurrent-miscarriage' => ['label' => 'Recurrent Miscarriage', 'icon' => 'heart'],
            'cervical-factors' => ['label' => 'Cervical Factors (Cervical Mucus Issues)', 'icon' => 'chat'],
            'unexplained-infertility' => ['label' => 'Unexplained Infertility', 'icon' => 'chat'],
        ],
    ],
    'treatments' => [
        'label' => 'Fertility Treatments',
        'children' => [
            'ivf' => ['label' => 'IVF (In Vitro Fertilization)'],
            'iui' => ['label' => 'IUI (Intrauterine Insemination)'],
            'icsi' => ['label' => 'ICSI (Intracytoplasmic Sperm Injection)'],
            'assisted-hatching' => ['label' => 'Laser Assisted Hatching'],
            'blastocyst-transfer' => ['label' => 'Blastocyst Culture'],
            'freezing' => ['label' => 'Oocyte (Egg) Freezing'],
            'hysteroscopy-laparoscopy' => ['label' => 'Hysteroscopy & Laparoscopic Procedures'],
            'embryo-glue' => ['label' => 'Embryo Glue Technique'],
            'frozen-embryo-transfer' => ['label' => 'Frozen Embryo Transfer (FET)'],
            'ohss-management' => ['label' => 'Ovarian Hyperstimulation Syndrome (OHSS) Management'],
            'male-fertility' => ['label' => 'Male Fertility Care'],
            'ultrasound' => ['label' => 'Obstetric Ultrasound'],
        ],
    ],
    'doctor-advice' => [
        'label' => 'More',
        'children' => [
            'doctor-advice' => ['label' => 'Fertility Advice'],
            'second-opinion' => ['label' => 'IVF Second Opinion'],
            'patient-stories' => ['label' => 'Patient Stories & Reviews'],
            'faqs' => ['label' => 'FAQs'],
            'centres' => ['label' => 'All Fertility Centres'],
        ],
    ],
    'blog' => ['label' => 'Health Tips Blogs'],
    'contact' => ['label' => 'Contact us'],
];
$faqs = [
    'What happens at the first consultation?' => 'Your specialist can discuss your health history, previous tests and what you hope to achieve. Together you can talk through whether any evaluation or treatment is appropriate.',
    'What should I bring to my visit?' => 'If you have them, bring prior fertility reports, ultrasound results and a list of current medicines. You can call reception if you are unsure what is needed.',
    'Which centres can I book with?' => 'Delhi (Paschim Vihar) and Rohtak are available to select. Please speak with reception for updates on Sonipat, Jind and Bhiwani.',
    'How will my appointment be confirmed?' => 'Reception will confirm the available time by phone. If you need an immediate update, call your preferred centre directly.',
    'Where can I find current hours and consultation fees?' => 'Call your preferred reception before you travel. The team can confirm the next available appointment and the cost of the visit.',
    'Can I bring records from another clinic?' => 'Yes. Bring the previous assessment or cycle summary and any questions you want to discuss. You can request an appointment for a second opinion.',
];
$resourceKeys = ['doctor-advice', 'second-opinion', 'faqs', 'gallery', 'blog', 'patient-stories', 'about', 'contact'];
$resourceSection = in_array($pageKey, $resourceKeys, true) || $parent === 'blog';
$pageLanguage = in_array($pageKey, ['unexplained-infertility-hindi', 'understanding-ivf-outcomes'], true) ? 'hi-IN' : 'en-IN';
$seo = buildPageSeo($pageKey, $pageTitle, $pageIntro, $parent, $slot, $site, $pages, $media, $pageLanguage);
$jsonLd = buildJsonLdSchemas($pageKey, $pageTitle, $seo, $parent, $slot, $site, $pages, $faqs, $pageLanguage);

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");

require __DIR__ . '/views/layout-top.php';
foreach ($views as $view) {
    require __DIR__ . '/views/' . $view . '.php';
}
require __DIR__ . '/views/layout-bottom.php';
