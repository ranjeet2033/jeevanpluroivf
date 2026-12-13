<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section article-section article-stage">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">01</span>
                <div class="guide-block-body">
                    <h2>Information from the booking form</h2>
                    <p>The consultation form uses your name, mobile number, preferred centre and date, and any treatment interest you choose solely so our reception team can respond to your appointment request.</p>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">02</span>
                <div class="guide-block-body">
                    <h2>Questions about your request</h2>
                    <p>If you have questions about the details you submitted or wish to update or withdraw an appointment enquiry, please contact the reception team at your preferred centre directly.</p>
                </div>
            </section>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <span class="treatment-icon"><?= icon('shield', 23) ?></span>
            <h2>Patient Privacy</h2>
            <p>Reach our reception desks directly by phone for any enquiry regarding your booking request.</p>
            <a class="button button-primary" href="contact.php">Contact Reception <?= icon('arrow', 17) ?></a>
            <div class="panel-phones">
                <?php foreach ($bookableCentres as $centre): ?>
                    <a href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 14) ?> <span><?= h($centre['name']) ?>:</span> <?= h($centre['phone']) ?></a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</section>
