<?php defined('JEEVAN_SITE') || exit; ?>
<?php $centre = $site['centres'][$slot]; ?>
<section class="section article-section article-stage">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">01</span>
                <div class="guide-block-body">
                    <h2>Address and directions</h2>
                    <?php if (!empty($centre['doctor'])): ?>
                        <p><strong>Consulting Specialist:</strong> <?= h($centre['doctor']) ?></p>
                    <?php endif; ?>
                    <p><?= h($centre['address']) ?></p>
                    <?php if ($centre['map'] !== ''): ?>
                        <div class="inline-links">
                            <a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external">Open Google Maps <?= icon('out', 16) ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <section class="guide-block">
                <span class="guide-step-num" aria-hidden="true">02</span>
                <div class="guide-block-body">
                    <h2>Before you visit</h2>
                    <?php if ($centre['open']): ?>
                        <p>Call reception for current opening hours and appointment availability. Bring any previous fertility test reports, scan results and a list of current medicines.</p>
                    <?php else: ?>
                        <p>This branch is listed as upcoming and its local reception desk is pending confirmation. Please contact our Delhi or Rohtak reception for current updates and appointments.</p>
                    <?php endif; ?>
                </div>
            </section>
            <section class="guide-prompt">
                <h2>What to bring to your appointment</h2>
                <ul>
                    <li><?= icon('check', 16) ?><span>Previous blood tests, ultrasound reports and semen analysis summaries</span></li>
                    <li><?= icon('check', 16) ?><span>Current prescription list and any earlier IVF or IUI treatment notes</span></li>
                    <li><?= icon('check', 16) ?><span>Photo ID and your preferred questions for <?= h($doctor['name']) ?></span></li>
                </ul>
            </section>
            <?php if ($slot === 'delhi' || $slot === 'rohtak'):
                $centrePhotos = $slot === 'delhi'
                    ? [
                        ['real-delhi-reception', 'Paschim Vihar Reception Desk'],
                        ['real-delhi-lounge', 'Waiting Lounge & Patient Wall'],
                        ['real-delhi-consultation', 'Specialist Consultation Room'],
                        ['real-delhi-ultrasound', 'Ultrasound Suite'],
                        ['real-delhi-procedure', 'Procedure Room'],
                        ['real-delhi-team', 'Paschim Vihar Clinical Team'],
                    ]
                    : [
                        ['real-rohtak-exterior', 'Rohtak Centre Exterior'],
                        ['real-rohtak-reception', 'Rohtak Reception Desk'],
                        ['real-rohtak-lab', 'Embryology Lab & Incubator'],
                        ['real-rohtak-ot', 'OT & Ultrasound Suite'],
                        ['real-rohtak-pharmacy', 'In-House Pharmacy'],
                        ['real-rohtak-specialist', 'Clinical Specialist · Rohtak'],
                    ];
            ?>
                <section class="guide-related" aria-label="<?= h($centre['name']) ?> clinic photos">
                    <div class="guide-related-head">
                        <h2>Inside our <?= h($centre['name']) ?> centre</h2>
                        <a class="text-link" href="gallery.php">Full Clinic Gallery <?= icon('arrow', 16) ?></a>
                    </div>
                    <div class="gallery-grid">
                        <?php foreach ($centrePhotos as [$cImg, $cCap]): ?>
                            <figure><img src="assets/images/<?= h($cImg) ?>.webp" alt="<?= h($cCap) ?>" width="1200" height="800" loading="lazy" decoding="async"><figcaption><?= h($cCap) ?></figcaption></figure>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </article>
        <aside class="detail-panel" lang="en-IN">
            <div class="panel-doctor">
                <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="96" height="96" loading="lazy">
                <div>
                    <strong><?= h($centre['name']) ?> Reception</strong>
                    <small><?= h($centre['area']) ?><?= $centre['open'] ? '' : ' · Opening soon' ?></small>
                </div>
            </div>
            <?php if ($centre['open'] && $centre['phone'] !== ''): ?>
                <h2>Book at <?= h($centre['name']) ?></h2>
                <p>Call reception directly or submit a consultation request online.</p>
                <a class="button button-primary" href="booking.php?centre=<?= h($slot) ?>#booking">Book This Centre <?= icon('arrow', 17) ?></a>
                <div class="panel-phones">
                    <a href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 14) ?> <span>Direct:</span> <?= h($centre['phone']) ?></a>
                </div>
            <?php else: ?>
                <h2>Upcoming Branch</h2>
                <p>Contact our Delhi or Rohtak reception for updates on this centre or to book an appointment.</p>
                <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
                <div class="panel-phones">
                    <?php foreach ($bookableCentres as $c): ?>
                        <a href="<?= h(telephone($c['phone'])) ?>"><?= icon('phone', 14) ?> <span><?= h($c['name']) ?>:</span> <?= h($c['phone']) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <a class="text-link back-to-list" href="centres.php">All Fertility Centres <?= icon('arrow', 16) ?></a>
        </aside>
    </div>
</section>
