<?php defined('JEEVAN_SITE') || exit; ?>
<?php
[, , $sections, $source] = $content['groups'][$slot][$pageKey];
$treatmentPage = $slot === 'treatments';
$educationOnly = $treatmentPage && !isset($site['treatments'][$pageKey]);
$collectionLabel = $catalogue['groups'][$slot][1];
$bookingLink = $treatmentPage && !$educationOnly ? 'booking.php?treatment=' . $pageKey . '#booking' : 'booking.php';
$notes = (require dirname(__DIR__) . '/guide-notes.php')[$pageKey] ?? [];
if ($pageKey === 'ivf') {
    $sections += [
        'Stages of an IVF cycle' => 'A typical IVF cycle can include ovarian stimulation and monitoring, egg retrieval, fertilisation in the laboratory and an embryo transfer. Your specialist can explain the sequence and timing for your plan.',
        'Discussing costs' => 'Request a written estimate. Ask which tests, appointments, medicines, procedures and storage fees are included and what happens if the plan changes.',
    ];
} elseif ($pageKey === 'pcos') {
    $sections += [
        'Symptoms to tell your clinician about' => 'Note changes such as irregular periods, acne or changes in hair growth. These can have several causes, and reviewing them together can help a clinician decide what to assess.',
        'What an assessment can involve' => 'Your clinician may take a history and recommend blood tests or an ultrasound where appropriate. Ask how the information will guide the conversation about your fertility goals.',
    ];
}
$sectionLinks = array_keys($sections);
?>
<section class="section article-section article-stage">
    <div class="wrap">
        <nav class="section-jumps" aria-label="Sections in this guide" lang="<?= h($pageLanguage) ?>">
            <?php foreach ($sectionLinks as $index => $heading): ?><a href="#guide-<?= $index + 1 ?>"><?= h($heading) ?></a><?php endforeach; ?>
            <?php if ($notes): ?><a href="#guide-questions">Questions to Ask</a><?php endif; ?>
        </nav>
        <div class="reading-layout">
        <article class="reading-content">
            <?php foreach ($sectionLinks as $index => $heading): ?>
                <section class="guide-block" id="guide-<?= $index + 1 ?>">
                    <span class="guide-step-num" aria-hidden="true"><?= sprintf('%02d', $index + 1) ?></span>
                    <div class="guide-block-body">
                        <h2><?= h($heading) ?></h2>
                        <p><?= h($sections[$heading]) ?></p>
                    </div>
                </section>
            <?php endforeach; ?>
            <?php if ($notes): ?>
                <section class="guide-prompt" id="guide-questions">
                    <h2>Questions to ask at your consultation</h2>
                    <ul><?php foreach ($notes as $note): ?><li><?= icon('check', 16) ?><span><?= h($note) ?></span></li><?php endforeach; ?></ul>
                </section>
            <?php endif; ?>
            <section class="editorial-review-box" aria-label="Medical authorship and disclaimer" lang="en-IN">
                <div class="review-meta-row">
                    <span><strong>Prepared by:</strong> <?= h($site['name']) ?> Editorial Team</span>
                    <span><strong>Clinical review:</strong> Pending clinical review by <?= h($doctor['name']) ?></span>
                    <span><strong>Last updated:</strong> <time datetime="2026-12-14">14 Dec 2026</time></span>
                </div>
                <?php if ($slot === 'treatments'): ?>
                    <p class="review-note"><strong>Benefits, Eligibility &amp; Limitations:</strong> Suitability for this procedure depends on clinical evaluation, ovarian reserve, tubal/uterine findings, and partner parameters. Potential risks (such as medication side effects, cycle cancellation, or multiple pregnancy) are discussed individually before treatment; no pregnancy or IVF outcome can be guaranteed.</p>
                <?php endif; ?>
                <p class="review-disclaimer"><strong>Medical Disclaimer:</strong> This educational guide is for patient information only and does not replace an individual medical consultation, diagnosis, or treatment plan.</p>
                <?php if ($source !== null): ?>
                    <p class="reading-source">Authoritative reference: <a href="<?= h($content['sources'][$source][1]) ?>" rel="external"><?= h($content['sources'][$source][0]) ?> <?= icon('out', 14) ?></a></p>
                <?php endif; ?>
            </section>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <?php if ($urgentGuide): ?>
                <span class="treatment-icon"><?= icon('shield', 23) ?></span>
                <h2>Urgent symptoms</h2>
                <p>Seek emergency care immediately for sudden severe pain, fainting or marked dizziness in a possible pregnancy.</p>
                <a class="button button-primary" href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 16) ?> Call <?= h($delhi['phone']) ?></a>
            <?php else: ?>
                <div class="panel-doctor">
                    <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="96" height="96" loading="lazy">
                    <div>
                        <strong><?= h($doctor['name']) ?></strong>
                        <small><?= h($doctor['role']) ?></small>
                    </div>
                </div>
                <h2>Discuss this with a specialist</h2>
                <p>Schedule a private consultation in Delhi (Paschim Vihar) or Rohtak to review your reports and next steps.</p>
                <a class="button button-primary" href="<?= h($bookingLink) ?>">Book a Consultation <?= icon('arrow', 17) ?></a>
                <div class="panel-phones">
                    <?php foreach ($bookableCentres as $centre): ?>
                        <a href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 14) ?> <span><?= h($centre['name']) ?>:</span> <?= h($centre['phone']) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <a class="text-link back-to-list" href="<?= h(pageLink($parent)) ?>">All <?= h($collectionLabel) ?> <?= icon('arrow', 16) ?></a>
        </aside>
        </div>
        <section class="guide-related" aria-labelledby="guide-related-heading" lang="en-IN">
            <div class="guide-related-head">
                <h2 id="guide-related-heading">Related <?= h($collectionLabel) ?></h2>
                <a class="text-link" href="<?= h(pageLink($parent)) ?>">View all <?= icon('arrow', 16) ?></a>
            </div>
            <div class="guide-related-grid">
                <?php foreach (array_slice(array_diff_key($content['groups'][$slot], [$pageKey => true]), 0, 3, true) as $slug => [$relatedTitle, $relatedIntro]): ?>
                    <article class="resource-card related-card">
                        <span class="cover-category"><?= h($eyebrow = $catalogue['groups'][$slot][2]) ?></span>
                        <h3><a href="<?= h(pageLink($slug)) ?>"><?= h($relatedTitle) ?></a></h3>
                        <p><?= h($relatedIntro) ?></p>
                        <a class="text-link" href="<?= h(pageLink($slug)) ?>">Read Guide <?= icon('arrow', 15) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
