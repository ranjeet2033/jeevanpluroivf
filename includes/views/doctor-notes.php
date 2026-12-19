<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section directory-section profile-content">
    <div class="wrap">
        <nav class="section-jumps" aria-label="Doctor profile sections">
            <a href="#overview">Overview</a><a href="#areas-of-care">Areas of Care</a><a href="#locations">Consultation Locations</a>
        </nav>

        <div class="about-doctor-card" id="overview">
            <div class="about-doctor-media">
                <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="440" height="440" loading="lazy">
            </div>
            <div class="about-doctor-copy">
                <p class="eyebrow banner-pill">Senior Specialist</p>
                <h2>Consulting with <?= h($doctor['name']) ?></h2>
                <p class="about-doctor-role"><?= h($doctor['role']) ?></p>
                <p class="doctor-creds"><strong>Qualifications:</strong> <?= h($doctor['qualifications']) ?> · <?= h($doctor['experience']) ?></p>
                <p>Dr. Priya Dahiya sees fertility patients at Jeevan Pluro in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak). Every consultation gives you unhurried space to review your history, evaluate prior reports, and plan evidence-based next steps.</p>
                <p class="doctor-reg-note"><small><?= h($doctor['registration_status']) ?>.</small></p>
                <div class="about-pillars">
                    <div class="about-pillar-item"><?= icon('heart', 18) ?><div><strong>Unhurried Care</strong><span>Clear answers in plain language</span></div></div>
                    <div class="about-pillar-item"><?= icon('flask', 18) ?><div><strong>IVF, IUI &amp; ICSI</strong><span>Personalised cycle planning</span></div></div>
                    <div class="about-pillar-item"><?= icon('chat', 18) ?><div><strong>Second Opinions</strong><span>Objective review of earlier plans</span></div></div>
                    <div class="about-pillar-item"><?= icon('pin', 18) ?><div><strong>2 Active Centres</strong><span>Paschim Vihar &amp; Rohtak</span></div></div>
                </div>
                <div class="inline-links">
                    <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
                    <a class="button button-outline" href="<?= h($doctor['profile']) ?>" rel="external">View Pluro Profile <?= icon('out', 16) ?></a>
                    <?php if (!empty($site['social']['instagram'])): ?>
                        <a class="button button-outline" href="<?= h($site['social']['instagram']) ?>" rel="external noopener noreferrer"><?= icon('instagram', 16) ?> Instagram</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php foreach ($associateDoctors as $docSlug => $assoc): ?>
            <div class="about-doctor-card associate-profile-card" id="<?= h($docSlug) ?>">
                <div class="about-doctor-media">
                    <img src="<?= h($assoc['photo']) ?>" alt="<?= h($assoc['name']) ?>" width="440" height="586" loading="lazy" decoding="async">
                </div>
                <div class="about-doctor-copy">
                    <p class="eyebrow banner-pill">Fertility &amp; Gynaecology Specialist</p>
                    <h2><?= h($assoc['name']) ?></h2>
                    <p class="about-doctor-role"><?= h($assoc['role']) ?></p>
                    <p class="doctor-creds"><strong>Qualifications:</strong> <?= h($assoc['qualifications']) ?></p>
                    <div class="about-pillars">
                        <?php foreach ($assoc['experience_items'] as $exp): ?>
                            <div class="about-pillar-item"><?= icon('check', 18) ?><div><strong>Clinical Experience</strong><span><?= h($exp) ?></span></div></div>
                        <?php endforeach; ?>
                    </div>
                    <p class="doctor-reg-note"><small><?= h($assoc['registration_status']) ?>.</small></p>
                    <div class="inline-links">
                        <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <section class="profile-areas" id="areas-of-care" aria-labelledby="profile-areas-heading">
            <div class="section-heading centered-heading">
                <p class="eyebrow banner-pill">Areas of Care</p>
                <h2 id="profile-areas-heading">What you can discuss</h2>
                <p>Explore the core fertility evaluations, procedures, and consultations led by <?= h($doctor['name']) ?>.</p>
            </div>
            <div class="resource-grid">
                <?php foreach (['fertility-conditions' => ['scope', 'Fertility Evaluation'], 'treatments' => ['flask', 'IVF & IUI Planning'], 'second-opinion' => ['chat', 'Second Opinions']] as $key => [$symbol, $name]): ?>
                    <article class="resource-card about-service-card">
                        <span class="treatment-icon"><?= icon($symbol, 23) ?></span>
                        <h3><a href="<?= h(pageLink($key)) ?>"><?= h($name) ?></a></h3>
                        <p><?= h($pages[$key][1]) ?></p>
                        <a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Explore <?= h($name) ?>">Explore <?= icon('arrow', 17) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="profile-areas" id="locations" aria-labelledby="profile-locations-heading">
            <div class="section-heading centered-heading">
                <p class="eyebrow banner-pill">Clinic Locations</p>
                <h2 id="profile-locations-heading">Consultation Locations</h2>
                <p>Ask reception for the next available appointment with <?= h($doctor['name']) ?>.</p>
            </div>
            <div class="resource-grid resource-grid-two">
                <?php foreach ($bookableCentres as $slug => $centre): ?>
                    <article class="resource-card about-service-card">
                        <span class="treatment-icon"><?= icon('pin', 23) ?></span>
                        <h3><a href="<?= h($slug) ?>-centre.php"><?= h($centre['name'] . ' · ' . $centre['area']) ?></a></h3>
                        <p><?= h($centre['address']) ?></p>
                        <div class="inline-links">
                            <a class="button button-primary" href="booking.php?centre=<?= h($slug) ?>#booking">Book This Centre <?= icon('arrow', 16) ?></a>
                            <a class="button button-outline" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 15) ?> <?= h($centre['phone']) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
