<?php defined('JEEVAN_SITE') || exit; ?>
<?php if ($home): ?>
    <section class="section home-centre-spotlight" id="centres" aria-labelledby="centres-heading">
        <div class="wrap">
            <div class="spotlight-grid">
                <div class="spotlight-media">
                    <div class="spotlight-pills">
                        <a href="delhi-centre.php"><?= icon('pin', 14) ?> Delhi · Paschim Vihar</a>
                        <a href="rohtak-centre.php"><?= icon('pin', 14) ?> Rohtak · Tilak Nagar</a>
                        <a href="centres.php">All Haryana Centres</a>
                    </div>
                    <div class="spotlight-photo">
                        <img src="assets/images/real-delhi-lounge.webp" alt="Jeevan Pluro clinic reception and patient waiting lounge" width="1200" height="800" loading="lazy" decoding="async">
                    </div>
                </div>
                <div class="spotlight-copy">
                    <p class="eyebrow">Clinic Locations</p>
                    <h2 id="centres-heading">A dedicated fertility centre <em>near you.</em></h2>
                    <p>Visit Jeevan Pluro in New Delhi’s Paschim Vihar or Tilak Nagar in Rohtak for private consultations, ultrasound monitoring and fertility care. Upcoming centres in Sonipat, Jind and Bhiwani are also listed in our directory.</p>
                    <div class="spotlight-checklist">
                        <div><?= icon('check', 16) ?><span>Ground-floor accessible clinics</span></div>
                        <div><?= icon('check', 16) ?><span>Direct phone confirmation</span></div>
                        <div><?= icon('check', 16) ?><span>Private consultation rooms</span></div>
                        <div><?= icon('check', 16) ?><span>Google Maps directions</span></div>
                    </div>
                    <div class="spotlight-actions">
                        <a class="button button-primary" href="centres.php">Explore All Centres <?= icon('arrow', 17) ?></a>
                        <a class="text-link" href="#booking">Book an Appointment <?= icon('arrow', 16) ?></a>
                    </div>
                </div>
            </div>
            <div class="centre-grid centre-grid-home">
                <?php foreach ($visibleCentres as $key => $centre): ?>
                    <article class="centre-card available" data-centre="<?= h($key) ?>" id="centre-<?= h($key) ?>">
                        <div class="centre-top"><span class="centre-icon"><?= icon('pin', 22) ?></span><span class="centre-region"><?= h($centre['region']) ?></span></div>
                        <h3><a href="<?= h($key) ?>-centre.php"><?= h($centre['name']) ?> · <?= h($centre['area']) ?></a></h3>
                        <p class="centre-address"><?= h($centre['address']) ?></p>
                        <a class="centre-phone" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($centre['phone']) ?></a>
                        <div class="centre-actions">
                            <?php $waCentreUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $centre['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro (' . $centre['name'] . '), I would like to book a consultation.'); ?>
                            <a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external" aria-label="Get directions to <?= h($centre['name']) ?>">Directions <?= icon('out', 15) ?></a>
                            <a class="button button-whatsapp" href="<?= h($waCentreUrl) ?>" rel="external noopener noreferrer" aria-label="Book on WhatsApp for <?= h($centre['name']) ?>"><?= icon('whatsapp', 16) ?> Book on WhatsApp</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="section centres" id="centres" aria-labelledby="page-heading">
        <div class="wrap">
            <h2 class="sr-only">Centre Directory</h2>
            <div class="centre-filters" aria-label="Filter centres by city" hidden>
                <button type="button" data-filter="all" aria-pressed="true">All centres</button>
                <?php foreach ($site['centres'] as $key => $centre): ?>
                    <button type="button" data-filter="<?= h($key) ?>" aria-pressed="false"><?= h($centre['name']) ?></button>
                <?php endforeach; ?>
            </div>
            <p class="sr-only" id="filter-status" aria-live="polite"></p>
            <div class="centre-grid">
                <?php foreach ($visibleCentres as $key => $centre): ?>
                    <article class="centre-card<?= $centre['open'] ? ' available' : '' ?>" data-centre="<?= h($key) ?>" id="centre-<?= h($key) ?>">
                        <div class="centre-top"><span class="centre-icon"><?= icon('pin', 23) ?></span><span class="centre-region"><?= h($centre['region']) ?></span></div>
                        <h3><a href="<?= h($key) ?>-centre.php"><?= h($centre['name']) ?></a></h3>
                        <?php if ($centre['open']): ?>
                            <p class="centre-address"><?= h($centre['address']) ?></p>
                            <a class="centre-phone" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($centre['phone']) ?></a>
                            <div class="centre-actions">
                                <a class="button button-outline" href="<?= h($centre['map']) ?>" rel="external" aria-label="Get directions to <?= h($centre['name']) ?>">Directions <?= icon('out', 15) ?></a>
                                <a class="button button-primary" href="booking.php?centre=<?= h($key) ?>#booking" aria-label="Book a visit in <?= h($centre['name']) ?>">Book a Visit <?= icon('arrow', 16) ?></a>
                            </div>
                            <a class="text-link centre-details" href="<?= h($key) ?>-centre.php" aria-label="View the <?= h($centre['name']) ?> centre">Centre Details <?= icon('arrow', 16) ?></a>
                        <?php else: ?>
                            <p class="centre-address"><?= h($centre['address']) ?></p>
                            <p class="centre-pending">Appointment desk via Delhi reception</p>
                            <a class="text-link" href="<?= h(telephone($delhi['phone'])) ?>">Ask Reception <?= icon('arrow', 16) ?></a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
