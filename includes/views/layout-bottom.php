<?php defined('JEEVAN_SITE') || exit; ?>
</main>
<footer class="footer" lang="en-IN">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a class="brand" href="./" aria-label="Jeevan Pluro Fertility and IVF home"><img src="assets/images/jeevan-mark.webp" width="46" height="46" alt=""><span><strong>Jeevan <b>Pluro</b></strong><small>Fertility &amp; IVF</small></span></a>
                <p>Fertility consultation and treatment in Delhi and Haryana.</p>
                <a class="text-link footer-about" href="about.php">About Jeevan Pluro <?= icon('arrow', 16) ?></a>
            </div>
            <div><h2>Explore</h2><ul><?php foreach ($nav as $key => $title): ?><li><a href="<?= h(pageLink($key)) ?>"><?= h($title) ?></a></li><?php endforeach; ?></ul></div>
            <div><h2>Patient Resources</h2><ul><?php foreach (['second-opinion' => 'IVF Second Opinion', 'faqs' => 'FAQs', 'gallery' => 'Gallery', 'blog' => 'Blog', 'patient-stories' => 'Patient Stories'] as $key => $title): ?><li><a href="<?= h(pageLink($key)) ?>"><?= h($title) ?></a></li><?php endforeach; ?></ul></div>
            <div><h2>Reception</h2><ul><?php foreach ($bookableCentres as $centre): ?><li><a href="<?= h(telephone($centre['phone'])) ?>"><strong><?= h($centre['name']) ?></strong> <?= h($centre['phone']) ?></a></li><?php endforeach; ?><?php if (!empty($site['social']['instagram'])): ?><li><a href="<?= h($site['social']['instagram']) ?>" rel="external noopener noreferrer"><?= icon('instagram', 15) ?> Instagram (<?= h($site['social']['instagram_handle']) ?>)</a></li><?php endif; ?></ul><a class="text-link" href="contact.php">Contact Us <?= icon('arrow', 16) ?></a></div>
        </div>
        <div class="footer-bottom"><small>© <?= h(date('Y')) ?> <?= h($site['name']) ?>.</small><a href="privacy.php">Booking privacy</a></div>
    </div>
</footer>
<?php if (!$urgentGuide && $pageKey !== 'missing'): ?>
    <nav class="home-mobile-actions" aria-label="Quick appointment actions" lang="en-IN">
        <a href="<?= h(telephone($delhi['phone'])) ?>" aria-label="Call Delhi reception"><?= icon('phone', 18) ?> Call Reception</a>
        <a href="<?= in_array($pageKey, ['home', 'contact', 'booking'], true) ? '#booking' : 'booking.php' ?>"><?= icon('calendar', 18) ?> Book a Visit</a>
    </nav>
<?php endif; ?>
</body>
</html>
