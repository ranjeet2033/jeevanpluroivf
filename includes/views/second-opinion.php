<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section article-section article-stage">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">01</span>
                <div class="guide-block-body">
                    <h2>Bring the plan or cycle summary</h2>
                    <p>Carry previous hormone blood tests, ultrasound imaging, semen analysis reports, medication lists, and any earlier IVF or embryology summaries. Note down the recommendation you received and what you would like clarified.</p>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">02</span>
                <div class="guide-block-body">
                    <h2>Use the consultation to compare choices</h2>
                    <p>Ask the specialist to explain how your earlier plan relates to your clinical findings, what alternative protocols or timelines may be appropriate, and whether any additional testing is genuinely needed.</p>
                </div>
            </section>
            <section class="guide-prompt">
                <h2>Helpful items to bring for a second opinion</h2>
                <ul>
                    <li><?= icon('check', 16) ?><span>Baseline AMH, thyroid, prolactin and ultrasound follicle scan reports</span></li>
                    <li><?= icon('check', 16) ?><span>Previous stimulation chart, egg retrieval count and embryology summary</span></li>
                    <li><?= icon('check', 16) ?><span>A written list of questions so nothing is missed during your consultation</span></li>
                </ul>
            </section>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <div class="panel-doctor">
                <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="96" height="96" loading="lazy">
                <div>
                    <strong><?= h($doctor['name']) ?></strong>
                    <small><?= h($doctor['role']) ?></small>
                </div>
            </div>
            <h2>Arrange a second-opinion review</h2>
            <p>Book a private consultation in Delhi (Paschim Vihar) or Rohtak and let reception know you would like a plan review.</p>
            <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
            <div class="panel-phones">
                <?php foreach ($bookableCentres as $centre): ?>
                    <a href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 14) ?> <span><?= h($centre['name']) ?>:</span> <?= h($centre['phone']) ?></a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</section>
