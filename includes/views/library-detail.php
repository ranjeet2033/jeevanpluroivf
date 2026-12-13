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
                <section class="guide-block" id="guide-<?= $index + 1 ?>"><h2><?= h($heading) ?></h2><p><?= h($sections[$heading]) ?></p></section>
            <?php endforeach; ?>
            <?php if ($notes): ?>
                <section class="guide-prompt" id="guide-questions"><h2>Questions to ask</h2><ul><?php foreach ($notes as $note): ?><li><?= h($note) ?></li><?php endforeach; ?></ul></section>
            <?php endif; ?>
            <?php if ($source !== null): ?>
                <p class="reading-source" lang="en-IN">Source <a href="<?= h($content['sources'][$source][1]) ?>" rel="external"><?= h($content['sources'][$source][0]) ?> <?= icon('out', 14) ?></a></p>
            <?php endif; ?>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <?php if ($urgentGuide): ?>
                <span class="treatment-icon"><?= icon('shield', 23) ?></span>
                <h2>Urgent symptoms</h2>
                <p>Seek emergency care immediately for sudden severe pain, fainting or marked dizziness in a possible pregnancy.</p>
            <?php else: ?>
                <span class="treatment-icon"><?= icon('calendar', 23) ?></span>
                <h2><?= $educationOnly ? 'Ask about this procedure' : 'Talk with a specialist' ?></h2>
                <p><?= $educationOnly ? 'Call reception to check whether this procedure is available at your centre.' : 'Arrange a consultation in Delhi (Paschim Vihar) or Rohtak.' ?></p>
                <a class="button button-primary" href="<?= h($educationOnly ? 'contact.php' : $bookingLink) ?>"><?= $educationOnly ? 'Contact Reception' : 'Book a Consultation' ?> <?= icon('arrow', 17) ?></a>
            <?php endif; ?>
            <a class="text-link back-to-list" href="<?= h(pageLink($parent)) ?>">Back to <?= h($collectionLabel) ?> <?= icon('arrow', 16) ?></a>
        </aside>
        </div>
        <section class="guide-related" aria-labelledby="guide-related-heading" lang="en-IN">
            <h2 id="guide-related-heading">Related guides</h2>
            <div class="inline-links">
                <?php foreach (array_slice(array_diff_key($content['groups'][$slot], [$pageKey => true]), 0, 3, true) as $slug => [$relatedTitle]): ?>
                    <a class="button button-outline" href="<?= h(pageLink($slug)) ?>"><?= h($relatedTitle) ?> <?= icon('arrow', 16) ?></a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
