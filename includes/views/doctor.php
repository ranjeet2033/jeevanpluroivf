<?php defined('JEEVAN_SITE') || exit; ?>
<?php if ($home): ?>
<section class="section home-specialist" id="specialist" aria-labelledby="specialist-heading">
    <div class="wrap">
        <div class="specialist-card-layout">
            <div class="specialist-portrait-wrap">
                <div class="specialist-circle">
                    <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="882" height="874" loading="lazy">
                </div>
            </div>
            <div class="specialist-bio">
                <div class="specialist-header-row">
                    <div>
                        <p class="eyebrow">Meet Your Specialist</p>
                        <h2 id="specialist-heading"><?= h($doctor['name']) ?></h2>
                        <p class="specialist-role"><?= h($doctor['role']) ?></p>
                    </div>
                    <span class="specialist-badge">Delhi &amp; Rohtak</span>
                </div>
                <p>Dr. Priya Dahiya sees patients at Jeevan Pluro in Paschim Vihar (Delhi) and Rohtak (Haryana). Every consultation gives you unhurried space to ask questions, review previous reports and understand the options suited to your circumstances.</p>
                <p>Whether you are exploring initial fertility testing, considering IUI or IVF, or seeking a second opinion on an earlier cycle, you receive clear, evidence-based guidance.</p>
                <div class="specialist-actions">
                    <?php $waPriya = 'https://wa.me/' . preg_replace('/\D+/', '', $delhi['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro, I would like to book a consultation with ' . $doctor['name'] . '.'); ?>
                    <a class="button button-whatsapp" href="<?= h($waPriya) ?>" rel="external noopener noreferrer"><?= icon('whatsapp', 18) ?> Book on WhatsApp <?= icon('arrow', 17) ?></a>
                    <a class="text-link" href="doctor.php">View Full Profile <?= icon('arrow', 16) ?></a>
                </div>
            </div>
        </div>
        <div class="associate-specialists-grid">
            <?php foreach ($associateDoctors as $docSlug => $assoc): ?>
                <div class="associate-specialist-card">
                    <div class="associate-portrait">
                        <img src="<?= h($assoc['photo']) ?>" alt="<?= h($assoc['name']) ?>" width="440" height="586" loading="lazy" decoding="async">
                    </div>
                    <div class="associate-bio">
                        <div class="specialist-header-row">
                            <div>
                                <p class="eyebrow">Fertility &amp; Gynaecology Specialist</p>
                                <h3><?= h($assoc['name']) ?></h3>
                                <p class="specialist-role"><?= h($assoc['role']) ?></p>
                            </div>
                            <span class="specialist-badge">Delhi &amp; Rohtak</span>
                        </div>
                        <p class="associate-creds"><strong>Qualifications:</strong> <?= h($assoc['qualifications']) ?></p>
                        <ul class="associate-exp-list">
                            <?php foreach ($assoc['experience_items'] as $exp): ?>
                                <li><?= icon('check', 16) ?><span><?= h($exp) ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="specialist-actions">
                            <?php $waDoc = 'https://wa.me/' . preg_replace('/\D+/', '', $delhi['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro, I would like to book a consultation with ' . $assoc['name'] . '.'); ?>
                            <a class="button button-whatsapp" href="<?= h($waDoc) ?>" rel="external noopener noreferrer"><?= icon('whatsapp', 18) ?> Book on WhatsApp <?= icon('arrow', 17) ?></a>
                            <a class="text-link" href="doctor.php#<?= h($docSlug) ?>">View Specialist Details <?= icon('arrow', 16) ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="specialist-checks">
            <div><?= icon('check', 18) ?><span>Personalised fertility assessment &amp; report review</span></div>
            <div><?= icon('check', 18) ?><span>Evidence-based IVF, IUI &amp; ICSI guidance</span></div>
            <div><?= icon('check', 18) ?><span>Dedicated IVF second-opinion consultations</span></div>
        </div>
    </div>
</section>
<div class="trust-bar" aria-label="Clinic pillars">
    <div class="wrap trust-bar-grid">
        <div class="trust-bar-item"><span class="trust-icon"><?= icon('heart', 20) ?></span><div><strong>Patient-First Care</strong><small>Calm, unhurried consultations</small></div></div>
        <div class="trust-bar-item"><span class="trust-icon"><?= icon('flask', 20) ?></span><div><strong>Modern Embryology</strong><small>IVF, ICSI &amp; blastocyst care</small></div></div>
        <div class="trust-bar-item"><span class="trust-icon"><?= icon('shield', 20) ?></span><div><strong>Transparent Guidance</strong><small>Clear costs &amp; next steps</small></div></div>
        <div class="trust-bar-item"><span class="trust-icon"><?= icon('pin', 20) ?></span><div><strong>2 Active Centres</strong><small>Paschim Vihar &amp; Rohtak</small></div></div>
    </div>
</div>
<?php else: ?>
    <section class="section specialist" id="specialist" aria-labelledby="specialist-heading">
        <div class="wrap doctor-layout">
            <div class="doctor-frame">
                <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="882" height="874" loading="lazy">
            </div>
            <div class="doctor-copy">
                <p class="eyebrow">Meet Your Specialist</p>
                <h2 id="specialist-heading"><?= h($doctor['name']) ?></h2>
                <p class="doctor-role"><?= h($doctor['role']) ?></p>
                <p>Dr. Priya Dahiya sees patients at Jeevan Pluro in Paschim Vihar and Rohtak. A consultation gives you space to ask questions, review any previous reports and discuss next steps for your circumstances.</p>
                <div class="doctor-actions">
                    <a class="button button-light" href="booking.php">Request a Consultation <?= icon('arrow', 18) ?></a>
                    <a class="text-link" href="<?= h($doctor['profile']) ?>" rel="external">Pluro Profile <?= icon('out', 16) ?></a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
