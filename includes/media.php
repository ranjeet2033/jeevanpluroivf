<?php
declare(strict_types=1);

$images = [
    'family' => ['family-care', 'An Indian couple seated together with their swaddled infant'],
    'consult' => ['clinic-visit', 'A clinician speaking with a woman during an illustrative consultation'],
    'micro' => ['microscope-detail', 'A gloved hand adjusting a laboratory microscope'],
    'planning' => ['fertility-study', 'A couple looking at an appointment notebook together'],
    'pregnancy' => ['pregnancy-care', 'A pregnant woman sitting near a sunlit window'],
    'nutrition' => ['wellbeing-food', 'Ingredients for a meal on a kitchen table'],
    'reception' => ['waiting-room', 'An illustrated clinic waiting area in warm daylight'],
    'lab' => ['embryology', 'A laboratory professional at a microscope'],
    'doctor' => ['dr-priya-dahiya', $site['doctor']['name']],
];

$pagesWithImage = [
    'home' => 'family', 'about' => 'reception', 'doctor' => 'doctor', 'treatments' => 'micro',
    'fertility-conditions' => 'consult', 'centres' => 'reception', 'contact' => 'consult',
    'booking' => 'planning', 'second-opinion' => 'planning', 'doctor-advice' => 'consult',
    'faqs' => 'planning', 'gallery' => 'lab', 'blog' => 'family', 'patient-stories' => 'family',
    'privacy' => 'planning', 'delhi-centre' => 'reception', 'rohtak-centre' => 'reception',
    'sonipat-centre' => 'reception', 'jind-centre' => 'reception', 'bhiwani-centre' => 'reception',
    'ivf' => 'micro', 'iui' => 'consult', 'icsi' => 'lab', 'freezing' => 'lab',
    'male-fertility' => 'planning', 'ultrasound' => 'pregnancy', 'assisted-hatching' => 'micro',
    'blastocyst-transfer' => 'lab', 'pcos' => 'consult', 'blocked-fallopian-tubes' => 'micro',
    'endometriosis' => 'planning', 'ovarian-cysts' => 'consult', 'ectopic-pregnancy' => 'pregnancy',
    'unexplained-infertility' => 'planning',
    'hormonal-imbalance' => 'consult', 'ovulation-disorders' => 'consult', 'irregular-menstrual-cycles' => 'planning',
    'low-ovarian-reserve' => 'lab', 'premature-ovarian-insufficiency' => 'consult', 'uterine-fibroids' => 'micro',
    'uterine-abnormalities' => 'micro', 'thin-endometrium' => 'pregnancy', 'endometrial-polyps' => 'micro',
    'pelvic-inflammatory-disease' => 'consult', 'recurrent-miscarriage' => 'family', 'cervical-factors' => 'consult',
    'choosing-an-ivf-centre' => 'reception',
    'fertility-treatment-costs' => 'planning', 'eating-well-before-pregnancy' => 'nutrition',
    'third-trimester-appointments' => 'pregnancy', 'ivf-with-tubal-blockage' => 'micro',
    'unexplained-infertility-hindi' => 'consult', 'understanding-ivf-outcomes' => 'lab',
    'understanding-baby-growth-scans' => 'pregnancy', 'age-and-ivf' => 'family',
    'ivf-pregnancy-care' => 'pregnancy', 'preparing-for-ivf' => 'consult',
    'early-pregnancy-symptoms' => 'planning',
];

return array_map(static fn(string $name): array => $images[$name], $pagesWithImage);
