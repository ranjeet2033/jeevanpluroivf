<?php
declare(strict_types=1);

return [
    'name' => 'Jeevan Pluro Fertility & IVF',
    'url' => 'https://jeevanpluroivf.in/',
    // Use an existing private directory outside the website root to enable submissions.
    'booking_directory' => getenv('JEEVAN_BOOKING_DIR') ?: '',
    'seo' => [
        'gsc_verification' => getenv('JEEVAN_GSC_VERIFICATION') ?: '',
        'bing_verification' => getenv('JEEVAN_BING_VERIFICATION') ?: '',
        'ga4_id' => getenv('JEEVAN_GA4_ID') ?: '',
        'gtm_id' => getenv('JEEVAN_GTM_ID') ?: '',
    ],
    'social' => [
        'instagram' => 'https://www.instagram.com/your_fertiltydoc_/',
        'instagram_handle' => '@your_fertiltydoc_',
    ],
    'doctor' => [
        'name' => 'Dr. Priya Dahiya',
        'role' => 'Senior Infertility & IVF Specialist',
        'qualifications' => 'MBBS, MD (Obstetrics & Gynaecology), DNB, Healthcare Management (ISB)',
        'experience' => '21+ years of clinical experience in Obstetrics, Gynaecology & Reproductive Medicine',
        'registration_status' => 'Medical registration number pending clinic confirmation',
        'photo' => 'assets/images/dr-priya-dahiya.webp',
        'profile' => 'https://pluro.in/doctors/dr-priya-dahiya',
    ],
    'associate_doctors' => [
        'dr-mili-mehta' => [
            'name' => 'Dr. Mili Mehta',
            'role' => 'Consultant Gynaecologist & Fertility Specialist',
            'qualifications' => 'MBBS, MS (Obs & Gynae), Fellowship in Reproductive Medicine',
            'experience' => 'Fellowship in Reproductive Medicine (1 yr) — Indira IVF, Delhi; Consultant Gynaecologist (1 yr) — Indira IVF, Patel Nagar, Delhi',
            'experience_items' => [
                'Fellowship in Reproductive Medicine (1 yr) — Indira IVF, Delhi',
                'Consultant Gynaecologist (1 yr) — Indira IVF, Patel Nagar, Delhi',
            ],
            'registration_status' => 'Medical registration number pending clinic confirmation',
            'photo' => 'assets/images/dr-mili-mehta.webp',
        ],
        'dr-rekha-yadav' => [
            'name' => 'Dr. Rekha Yadav',
            'role' => 'Consultant Gynaecologist & Fertility Specialist',
            'qualifications' => 'MBBS, DNB (Obstetrics & Gynaecology)',
            'experience' => '5+ years of clinical experience in Obstetrics & Gynaecology',
            'experience_items' => [
                '5+ years of clinical experience in Obstetrics & Gynaecology',
            ],
            'registration_status' => 'Medical registration number pending clinic confirmation',
            'photo' => 'assets/images/dr-rekha-yadav.webp',
        ],
    ],
    'centres' => [
        'delhi' => ['name' => 'Delhi', 'area' => 'Paschim Vihar', 'region' => 'New Delhi', 'address' => 'Ground Floor, 6, Avtar Enclave, Paschim Vihar, New Delhi 110063', 'phone' => '+91 89290 50782', 'map' => 'https://maps.app.goo.gl/1vFqNqd4k3cg4YkZ7', 'open' => true],
        'rohtak' => ['name' => 'Rohtak', 'area' => 'Tilak Nagar', 'region' => 'Haryana', 'address' => 'Ground Floor, 344/29, Delhi Bypass Road, next to Bharat Petrol Pump, Tilak Nagar, Rohtak 124001', 'phone' => '+91 89290 50783', 'map' => 'https://maps.app.goo.gl/uCSTYKPUdomewrEY8', 'open' => true],
        'sonipat' => ['name' => 'Sonipat', 'area' => 'Jeevan Vihar', 'region' => 'Haryana', 'address' => 'Ayushman Diagnostics, Main Murthal Road, Opposite Utsav Grand Palace, Near Agrasen Chowk, Jeevan Vihar, Sonipat, Haryana 131001', 'phone' => '+91 89290 50782', 'map' => 'https://maps.google.com/?q=Ayushman+Diagnostics+Main+Murthal+Road+Jeevan+Vihar+Sonipat+131001', 'open' => true],
        'jind' => ['name' => 'Jind', 'area' => 'Safidon Road', 'region' => 'Haryana', 'address' => 'Safidon Road, opposite District Civil Hospital, Jind 126102', 'phone' => '+91 89290 50782', 'map' => 'https://maps.google.com/?q=Safidon+Road+opposite+District+Civil+Hospital+Jind+126102', 'open' => true],
        'bhiwani' => ['name' => 'Bhiwani', 'area' => 'Rohtak Road', 'region' => 'Haryana', 'address' => 'Jeevan Pluro IVF, Building No. 874, Rohtak Road, near ICS Coaching Centre, Bhiwani, Haryana 127021', 'phone' => '+91 90177 71779', 'map' => 'https://maps.google.com/?q=Building+874+Rohtak+Road+near+ICS+coaching+centre+Bhiwani+127021', 'open' => true],
    ],
    'treatments' => [
        'ivf' => ['name' => 'IVF', 'icon' => 'flask', 'detail' => 'In vitro fertilisation combines eggs and sperm in a lab. A clinician can explain when IVF may be an option.'],
        'iui' => ['name' => 'IUI', 'icon' => 'heart', 'detail' => 'Intrauterine insemination places prepared sperm in the uterus around the time of ovulation.'],
        'icsi' => ['name' => 'ICSI', 'icon' => 'scope', 'detail' => 'A technique used during IVF where a single sperm is injected into an egg to assist fertilisation.'],
        'freezing' => ['name' => 'Egg & Embryo Freezing', 'icon' => 'snow', 'detail' => 'Discuss fertility preservation options, including freezing eggs or embryos for possible future use.'],
        'male-fertility' => ['name' => 'Male Fertility Care', 'icon' => 'shield', 'detail' => 'An evaluation can help identify factors affecting male fertility and guide what to discuss next.'],
        'ultrasound' => ['name' => 'Obstetric Ultrasound', 'icon' => 'activity', 'detail' => 'Ask reception about appointment availability for ultrasound and monitoring recommended by your clinician.'],
    ],
];
