<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section article-section article-stage">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">01</span>
                <div class="guide-block-body">
                    <h2>Information from the booking form</h2>
                    <p>The consultation form collects only your name, mobile number, preferred centre and date, and any treatment interest you select—solely with your explicit consent so our reception team can contact you to confirm your appointment.</p>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">02</span>
                <div class="guide-block-body">
                    <h2>Storage, security &amp; analytics privacy</h2>
                    <p>Submitted requests are stored in a private directory outside the public web root with CSRF, honeypot, and rate-limit protections. Personal or medical details from the form are never sent to analytics or advertising platforms.</p>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">03</span>
                <div class="guide-block-body">
                    <h2>Data retention &amp; your rights</h2>
                    <p>If you wish to review, update, or request deletion of an appointment enquiry you submitted, please contact the reception desk at your preferred centre directly by phone.</p>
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
