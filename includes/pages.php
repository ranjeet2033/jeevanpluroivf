<?php
declare(strict_types=1);

$content = require __DIR__ . '/library.php';

$pages = [
    'home' => ['Home', 'Personalised fertility care in Delhi and Haryana.', '', ['hero', 'home-highlights', 'home-conditions', 'doctor', 'treatments', 'home-care', 'home-gallery', 'home-gallery-strip', 'home-reviews', 'centres', 'booking', 'home-resources', 'faq']],
    'about' => ['About Jeevan Pluro', 'Get to know the clinic, our locations and what a first visit can cover.', 'Our Clinic', ['about']],
    'doctor' => ['Dr. Priya Dahiya', 'Senior Infertility & IVF Specialist in Delhi and Rohtak.', 'Our Specialist', ['doctor-notes']],
    'treatments' => ['Fertility Treatments', 'Explore the treatments and procedures you can discuss with your specialist.', 'Treatments & Services', ['treatments']],
    'fertility-conditions' => ['Fertility Conditions', 'Find plain-language guides to conditions you may want to discuss at a consultation.', 'Fertility Education', ['library-list']],
    'centres' => ['Our Fertility Centres', 'Explore our clinic locations and find directions or a reception number.', 'Clinic Locations', ['centres']],
    'contact' => ['Contact Jeevan Pluro', 'Reach reception in Delhi or Rohtak for directions and appointment enquiries.', 'Reception', ['contact', 'booking']],
    'booking' => ['Book a Consultation', 'Choose your centre and share a preferred date with reception.', 'Appointments', ['booking']],
    'second-opinion' => ['IVF Second Opinion', 'Review a proposed plan or previous cycle at a fertility consultation.', 'Consultation', ['second-opinion']],
    'doctor-advice' => ['Fertility Advice', 'Prepare for a consultation and find answers to questions that often come up along the way.', 'Patient Resources', ['advice']],
    'faqs' => ['Frequently Asked Questions', 'Find answers about your first appointment, reports, centre locations and bookings.', 'Before You Visit', ['faq']],
    'gallery' => ['Gallery', 'Clinic branding, our specialist’s portrait and illustrations used on the website.', 'Jeevan Pluro', ['gallery']],
    'blog' => ['Fertility & Health Blog', 'Read guides on preparing for a fertility visit, navigating IVF and discussing pregnancy care.', 'Health Articles', ['library-list']],
    'patient-stories' => ['Patient Stories & Reviews', 'Find the clinic’s public Maps listings for patient reviews.', 'Patient Experiences', ['stories']],
    'privacy' => ['Booking Privacy', 'Learn how information from the consultation form is used.', 'Jeevan Pluro', ['privacy']],
];

$detailGroups = [
    'treatments' => ['treatments', 'Fertility Treatments', 'Treatment Guide'],
    'conditions' => ['fertility-conditions', 'Fertility Conditions', 'Condition Guide'],
    'articles' => ['blog', 'Fertility & Health Blog', 'Health Article'],
];

foreach ($detailGroups as $group => [$parent, $label, $eyebrow]) {
    foreach ($content['groups'][$group] as $slug => [$title, $intro]) {
        $pages[$slug] = [$title, $intro, $eyebrow, ['library-detail'], $parent, $group];
    }
}

foreach ($site['centres'] as $slug => $location) {
    $pages[$slug . '-centre'] = [$location['name'] . ' Fertility Centre', $location['area'] . ', ' . $location['region'], 'Jeevan Pluro Centres', ['centre-detail'], 'centres', $slug];
}

return ['pages' => $pages, 'content' => $content, 'groups' => $detailGroups];
