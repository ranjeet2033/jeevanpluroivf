<?php defined('JEEVAN_SITE') || exit; ?>
<?php $centre = $site['centres'][$slot]; ?>
<section class="section article-section">
    <div class="wrap reading-layout">
        <article class="reading-content">
            <h2>Address and directions</h2>
            <p><?= $centre['open'] ? '' : 'Provisional address: ' ?><?= h($centre['address']) ?></p>
            <?php if ($centre['open'] && $centre['map'] !== ''): ?>
                <a class="text-link" href="<?= h($centre['map']) ?>" rel="external">Open Google Maps <?= icon('out', 16) ?></a>
            <?php endif; ?>
            <h2>Before you visit</h2>
            <?php if ($centre['open']): ?>
                <p>Call reception for current opening hours and appointment availability. Bring any previous fertility test reports, scan results and a list of current medicines.</p>
            <?php else: ?>
                <p>This branch is listed as upcoming and its local reception desk is pending confirmation. Please contact our Delhi or Rohtak reception for current updates and appointments.</p>
            <?php endif; ?>
            <a class="text-link" href="doctor.php">Meet Dr. Priya Dahiya <?= icon('arrow', 16) ?></a>
        </article>
        <aside class="detail-panel">
            <span class="treatment-icon"><?= icon('pin', 25) ?></span>
            <h2><?= h($centre['name']) ?> Reception</h2>
            <p><?= h($centre['area']) ?><?= $centre['open'] ? '' : ' · Opening soon' ?></p>
            <?php if ($centre['open'] && $centre['phone'] !== ''): ?>
                <a class="button button-primary" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($centre['phone']) ?></a>
                <a class="text-link back-to-list" href="booking.php?centre=<?= h($slot) ?>#booking">Book This Centre <?= icon('arrow', 17) ?></a>
            <?php else: ?>
                <a class="button button-primary" href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 16) ?> Delhi: <?= h($delhi['phone']) ?></a>
                <a class="text-link back-to-list" href="centres.php">View All Centres <?= icon('arrow', 17) ?></a>
            <?php endif; ?>
        </aside>
    </div>
</section>
