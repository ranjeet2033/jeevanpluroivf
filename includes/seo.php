<?php
declare(strict_types=1);

/**
 * Centralized SEO metadata and JSON-LD schema builder with automatic fallbacks.
 */
function buildPageSeo(
    string $pageKey,
    string $pageTitle,
    string $pageIntro,
    ?string $parent,
    ?string $slot,
    array $site,
    array $pages,
    array $media,
    string $pageLanguage
): array {
    $overrides = [
        'home' => [
            'title' => 'Jeevan Pluro Fertility & IVF | Best IVF Clinic in Delhi & Rohtak',
            'description' => 'Consult Dr. Priya Dahiya at Jeevan Pluro Fertility & IVF in Paschim Vihar (Delhi) and Rohtak. Evidence-based IVF, IUI, ICSI, egg freezing, and fertility care.',
        ],
        'about' => [
            'title' => 'About Jeevan Pluro Fertility & IVF | Delhi & Haryana',
            'description' => 'Learn about Jeevan Pluro Fertility & IVF, Dr. Priya Dahiya, our unhurried consultation approach, and active fertility centres in Paschim Vihar (Delhi) and Rohtak.',
        ],
        'doctor' => [
            'title' => 'Dr. Priya Dahiya | Senior Infertility & IVF Specialist in Delhi & Rohtak',
            'description' => 'Meet Dr. Priya Dahiya, Senior Infertility & IVF Specialist at Jeevan Pluro in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak). Book a private consultation.',
        ],
        'treatments' => [
            'title' => 'Fertility Treatments: IVF, IUI, ICSI & Freezing | Jeevan Pluro',
            'description' => 'Explore fertility treatments at Jeevan Pluro including IVF, IUI, ICSI, laser-assisted hatching, blastocyst culture, egg freezing, hysteroscopy, and FET.',
        ],
        'fertility-conditions' => [
            'title' => 'Infertility Causes & Fertility Conditions Guide | Jeevan Pluro',
            'description' => 'Plain-language medical guides on PCOS, blocked fallopian tubes, endometriosis, low ovarian reserve, uterine fibroids, and male & female fertility factors.',
        ],
        'centres' => [
            'title' => 'Fertility & IVF Centres in Delhi & Haryana | Jeevan Pluro',
            'description' => 'Find Jeevan Pluro Fertility & IVF centres in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak), plus upcoming branches in Sonipat, Jind, and Bhiwani.',
        ],
        'contact' => [
            'title' => 'Contact Jeevan Pluro Fertility & IVF | Delhi & Rohtak Reception',
            'description' => 'Call Jeevan Pluro reception in Paschim Vihar, New Delhi (+91 89290 50782) or Rohtak (+91 89290 50783) for clinic hours, directions, and appointments.',
        ],
        'booking' => [
            'title' => 'Book a Fertility & IVF Consultation | Jeevan Pluro Delhi & Rohtak',
            'description' => 'Schedule an appointment with Dr. Priya Dahiya at Jeevan Pluro in Delhi (Paschim Vihar) or Rohtak. Choose your preferred centre and consultation date.',
        ],
        'second-opinion' => [
            'title' => 'IVF Second Opinion Consultation | Jeevan Pluro Delhi & Rohtak',
            'description' => 'Request an objective IVF second opinion with Dr. Priya Dahiya. Review previous hormone reports, stimulation charts, and embryology summaries clearly.',
        ],
        'doctor-advice' => [
            'title' => 'Fertility Advice & Patient Resources | Jeevan Pluro',
            'description' => 'Prepare for your fertility consultation with patient guides, checklists, FAQs, and reproductive health articles from Jeevan Pluro Fertility & IVF.',
        ],
        'faqs' => [
            'title' => 'Fertility & IVF Consultation FAQs | Jeevan Pluro',
            'description' => 'Answers to common questions about your first fertility consultation, required medical reports, Delhi and Rohtak clinic bookings, and appointment confirmation.',
        ],
        'gallery' => [
            'title' => 'Clinic Gallery & Care Moments | Jeevan Pluro Fertility & IVF',
            'description' => 'View Jeevan Pluro clinic spaces, embryology care visuals, Dr. Priya Dahiya portrait, and family parenthood moments.',
        ],
        'blog' => [
            'title' => 'Fertility & Reproductive Health Blog (English & Hindi) | Jeevan Pluro',
            'description' => 'Read evidence-based articles on preparing for IVF, tubal blockage, PCOS, age and fertility, and pregnancy care in English and Hindi.',
        ],
        'patient-stories' => [
            'title' => 'Patient Stories & Clinic Reviews | Jeevan Pluro Delhi & Rohtak',
            'description' => 'Find verified Google Maps listings and patient experiences for Jeevan Pluro Fertility & IVF in Paschim Vihar (New Delhi) and Rohtak.',
        ],
        'privacy' => [
            'title' => 'Booking & Patient Privacy | Jeevan Pluro Fertility & IVF',
            'description' => 'Understand how appointment request details submitted on Jeevan Pluro Fertility & IVF are handled by our reception team.',
        ],
        'delhi-centre' => [
            'title' => 'IVF & Fertility Centre in Paschim Vihar, New Delhi | Jeevan Pluro',
            'description' => 'Visit Jeevan Pluro Fertility & IVF at Avtar Enclave, Paschim Vihar, New Delhi 110063. Call +91 89290 50782 for directions and appointments.',
        ],
        'rohtak-centre' => [
            'title' => 'IVF & Fertility Centre in Tilak Nagar, Rohtak | Jeevan Pluro',
            'description' => 'Visit Jeevan Pluro Fertility & IVF at Delhi Bypass Road, Tilak Nagar, Rohtak 124001. Call +91 89290 50783 for directions and appointments.',
        ],
        'missing' => [
            'title' => 'Page Not Found (404) | Jeevan Pluro Fertility & IVF',
            'description' => 'The requested page could not be found. Browse fertility treatments, conditions, and centres at Jeevan Pluro Fertility & IVF.',
        ],
    ];

    if (isset($overrides[$pageKey])) {
        $seoTitle = $overrides[$pageKey]['title'];
        $seoDesc = $overrides[$pageKey]['description'];
    } elseif ($slot === 'treatments') {
        $baseTitle = mb_strlen($pageTitle) > 45 ? str_replace('Ovarian Hyperstimulation Syndrome (OHSS) Management', 'OHSS Prevention & Management', $pageTitle) : $pageTitle;
        $seoTitle = $baseTitle . ' in Delhi & Rohtak | Jeevan Pluro';
        $seoDesc = mb_strlen($pageIntro) > 110
            ? $pageIntro . ' Consult Dr. Priya Dahiya in Delhi & Rohtak.'
            : $pageIntro . ' Consult Dr. Priya Dahiya at Jeevan Pluro (Delhi & Rohtak).';
    } elseif ($slot === 'conditions') {
        $baseTitle = mb_strlen($pageTitle) > 42 ? str_replace(' (Septum, Shape Issues)', '', $pageTitle) : $pageTitle;
        $seoTitle = $baseTitle . ': Causes & Care | Jeevan Pluro';
        $seoDesc = $pageIntro . ' Discuss evaluation and fertility care at Jeevan Pluro (Delhi & Rohtak).';
    } elseif ($slot === 'articles') {
        $seoTitle = $pageTitle . ' | Jeevan Pluro Blog';
        $seoDesc = mb_strlen($pageIntro) < 85
            ? $pageIntro . ' Read this patient guide from Jeevan Pluro Fertility & IVF in Delhi and Rohtak.'
            : $pageIntro;
    } elseif (str_ends_with($pageKey, '-centre')) {
        $seoTitle = $pageTitle . ' | Jeevan Pluro Fertility & IVF';
        $seoDesc = $pageTitle . ' (' . $pageIntro . '). Contact Jeevan Pluro reception for directions, clinic updates, and consultation bookings.';
    } else {
        $seoTitle = $pageTitle . ' | ' . $site['name'];
        $seoDesc = $pageIntro;
    }

    $canonical = $site['url'] . ($pageKey === 'home' ? '' : pageLink($pageKey));
    $imageFile = $media[$pageKey][0] ?? 'family-care';
    $ogImage = $site['url'] . 'assets/images/' . $imageFile . '.webp';
    $ogType = $slot === 'articles' ? 'article' : 'website';

    $isProvisionalCentre = str_ends_with($pageKey, '-centre')
        && isset($site['centres'][substr($pageKey, 0, -7)])
        && !$site['centres'][substr($pageKey, 0, -7)]['open'];

    if ($pageKey === 'missing') {
        $robots = 'noindex, nofollow';
    } elseif ($isProvisionalCentre) {
        $robots = 'noindex, follow';
    } else {
        $robots = 'index, follow, max-image-preview:large, max-snippet:-1';
    }

    $hreflang = [];
    if (in_array($pageKey, ['unexplained-infertility', 'unexplained-infertility-hindi'], true)) {
        $hreflang = [
            'en-IN' => $site['url'] . 'unexplained-infertility.php',
            'hi-IN' => $site['url'] . 'unexplained-infertility-hindi.php',
            'x-default' => $site['url'] . 'unexplained-infertility.php',
        ];
    }

    return [
        'title' => $seoTitle,
        'description' => $seoDesc,
        'canonical' => $canonical,
        'og_image' => $ogImage,
        'og_type' => $ogType,
        'robots' => $robots,
        'locale' => $pageLanguage === 'hi-IN' ? 'hi_IN' : 'en_IN',
        'hreflang' => $hreflang,
    ];
}

function buildJsonLdSchemas(
    string $pageKey,
    string $pageTitle,
    array $seo,
    ?string $parent,
    ?string $slot,
    array $site,
    array $pages,
    array $faqs,
    string $pageLanguage
): array {
    if ($pageKey === 'missing') {
        return [];
    }

    $clinicId = $site['url'] . '#organization';
    $websiteId = $site['url'] . '#website';

    $departments = [];
    foreach ($site['centres'] as $c) {
        if (!$c['open']) {
            continue;
        }
        $departments[] = [
            '@type' => 'MedicalClinic',
            'name' => $site['name'] . ' — ' . $c['name'],
            'telephone' => $c['phone'],
            'hasMap' => $c['map'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $c['address'],
                'addressLocality' => $c['name'],
                'addressRegion' => $c['region'],
                'addressCountry' => 'IN',
            ],
        ];
    }

    $graph = [
        [
            '@type' => 'MedicalClinic',
            '@id' => $clinicId,
            'name' => $site['name'],
            'url' => $site['url'],
            'logo' => $site['url'] . 'assets/images/jeevan-mark.webp',
            'image' => $site['url'] . 'assets/images/family-care.webp',
            'telephone' => $site['centres']['delhi']['phone'],
            'medicalSpecialty' => 'ReproductiveMedicine',
            'areaServed' => ['New Delhi', 'Rohtak', 'Haryana'],
            'sameAs' => array_values(array_filter([$site['social']['instagram'] ?? ''])),
            'department' => $departments,
            'contactPoint' => array_map(static fn(array $c): array => [
                '@type' => 'ContactPoint',
                'telephone' => $c['phone'],
                'contactType' => 'appointments',
                'areaServed' => $c['name'],
                'availableLanguage' => ['English', 'Hindi'],
            ], array_values(array_filter($site['centres'], static fn(array $c): bool => $c['open']))),
        ],
        [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $site['url'],
            'name' => $site['name'],
            'publisher' => ['@id' => $clinicId],
            'inLanguage' => ['en-IN', 'hi-IN'],
        ],
    ];

    $pageNode = [
        '@type' => match ($pageKey) {
            'about' => 'AboutPage',
            'contact' => 'ContactPage',
            'gallery' => 'ImageGallery',
            default => 'WebPage',
        },
        '@id' => $seo['canonical'] . '#webpage',
        'url' => $seo['canonical'],
        'name' => $seo['title'],
        'description' => $seo['description'],
        'inLanguage' => $pageLanguage,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $clinicId],
    ];
    $graph[] = $pageNode;

    if ($pageKey !== 'home') {
        $crumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url']],
        ];
        if ($parent !== null && isset($pages[$parent])) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $pages[$parent][0], 'item' => $site['url'] . pageLink($parent)];
            $crumbs[] = ['@type' => 'ListItem', 'position' => 3, 'name' => $pageTitle, 'item' => $seo['canonical']];
        } else {
            $crumbs[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $pageTitle, 'item' => $seo['canonical']];
        }
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => $crumbs,
        ];
    }

    if ($pageKey === 'doctor') {
        $graph[] = [
            '@type' => 'Physician',
            'name' => $site['doctor']['name'],
            'jobTitle' => $site['doctor']['role'],
            'description' => $site['doctor']['qualifications'] . '. ' . $site['doctor']['experience'] . '.',
            'image' => $site['url'] . $site['doctor']['photo'],
            'url' => $seo['canonical'],
            'sameAs' => array_values(array_filter([$site['doctor']['profile'], $site['social']['instagram'] ?? ''])),
            'worksFor' => ['@id' => $clinicId],
            'medicalSpecialty' => 'ReproductiveMedicine',
        ];
        foreach ($site['associate_doctors'] ?? [] as $docSlug => $assoc) {
            $graph[] = [
                '@type' => 'Physician',
                'name' => $assoc['name'],
                'jobTitle' => $assoc['role'],
                'description' => $assoc['qualifications'] . '. ' . $assoc['experience'] . '.',
                'image' => $site['url'] . $assoc['photo'],
                'url' => $seo['canonical'] . '#' . $docSlug,
                'worksFor' => ['@id' => $clinicId],
                'medicalSpecialty' => 'ReproductiveMedicine',
            ];
        }
    } elseif ($slot === 'treatments') {
        $graph[] = [
            '@type' => 'MedicalProcedure',
            'name' => $pageTitle,
            'description' => $seo['description'],
            'url' => $seo['canonical'],
            'howPerformed' => 'Performed and supervised by fertility specialists at Jeevan Pluro Fertility & IVF.',
        ];
    } elseif ($slot === 'conditions') {
        $graph[] = [
            '@type' => 'MedicalCondition',
            'name' => $pageTitle,
            'description' => $seo['description'],
            'url' => $seo['canonical'],
        ];
    } elseif ($slot === 'articles') {
        $graph[] = [
            '@type' => 'BlogPosting',
            'headline' => $pageTitle,
            'description' => $seo['description'],
            'image' => $seo['og_image'],
            'url' => $seo['canonical'],
            'inLanguage' => $pageLanguage,
            'datePublished' => '2026-12-12',
            'dateModified' => '2026-12-14',
            'author' => ['@type' => 'Organization', 'name' => $site['name']],
            'publisher' => ['@id' => $clinicId],
        ];
    }

    if (in_array($pageKey, ['home', 'faqs'], true) && $faqs !== []) {
        $faqEntities = [];
        foreach ($faqs as $q => $a) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
            ];
        }
        $graph[] = [
            '@type' => 'FAQPage',
            'mainEntity' => $faqEntities,
        ];
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
}
