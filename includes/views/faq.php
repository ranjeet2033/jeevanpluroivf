<?php defined('JEEVAN_SITE') || exit; ?>
    <section class="section faq" id="faq" aria-labelledby="faq-heading">
        <div class="wrap">
            <?php if ($home): ?>
                <div class="section-heading centered-heading">
                    <p class="eyebrow">Before You Visit</p>
                    <h2 id="faq-heading">Frequently Asked <em>Questions</em></h2>
                    <p>Answers to common questions about first consultations, reports, centres and bookings.</p>
                </div>
                <div class="faq-two-col">
                    <?php foreach ($faqs as $question => $answer): ?>
                        <details><summary><?= h($question) ?><span><?= icon('plus', 18) ?></span></summary><p><?= h($answer) ?></p></details>
                    <?php endforeach; ?>
                </div>
                <div class="section-center-cta">
                    <a class="button button-outline" href="faqs.php">View All FAQs <?= icon('arrow', 17) ?></a>
                </div>
            <?php else: ?>
                <div class="faq-layout">
                    <div class="section-heading"><p class="eyebrow">Before You Visit</p><h2 id="faq-heading">Common <em>questions.</em></h2></div>
                    <div class="faq-items">
                        <?php foreach ($faqs as $question => $answer): ?>
                            <details><summary><?= h($question) ?><span><?= icon('plus', 19) ?></span></summary><p><?= h($answer) ?></p></details>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
