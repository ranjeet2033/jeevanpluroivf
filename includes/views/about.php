<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section about-intro-section">
    <div class="wrap feature-layout">
        <div class="reading-content">
            <p class="eyebrow banner-pill">Who We Are</p>
            <h2>Compassionate fertility care in <em>Delhi and Haryana.</em></h2>
            <p>Jeevan Pluro Fertility &amp; IVF provides private, specialist-led fertility consultations in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak). Every visit gives couples and individuals unhurried space to review earlier reports, discuss diagnostic tests, and understand treatment options without pressure.</p>
            <p>Whether you are beginning a fertility evaluation, considering IUI, IVF or ICSI, or seeking a second opinion on an earlier cycle, our care team focuses on clear, honest communication at every step.</p>
            <div class="about-pillars">
                <div class="about-pillar-item"><?= icon('heart', 18) ?><div><strong>Specialist-Led</strong><span>Consultations with <?= h($doctor['name']) ?></span></div></div>
                <div class="about-pillar-item"><?= icon('pin', 18) ?><div><strong>2 Active Centres</strong><span>Paschim Vihar (Delhi) &amp; Rohtak</span></div></div>
                <div class="about-pillar-item"><?= icon('flask', 18) ?><div><strong>Evidence-Based Care</strong><span>Tailored to your clinical findings</span></div></div>
                <div class="about-pillar-item"><?= icon('shield', 18) ?><div><strong>Transparent Guidance</strong><span>Clear timelines &amp; itemised estimates</span></div></div>
            </div>
        </div>
        <figure class="feature-photo about-feature-photo">
            <img src="assets/images/real-delhi-consultation.webp" alt="Fertility consultation at Jeevan Pluro Paschim Vihar" width="1200" height="800" loading="lazy" decoding="async">
        </figure>
    </div>
</section>

<section class="section about-doctor-band" aria-labelledby="about-doctor-heading">
    <div class="wrap about-doctor-card">
        <div class="about-doctor-media">
            <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="440" height="440" loading="lazy">
        </div>
        <div class="about-doctor-copy">
            <p class="eyebrow">Lead Specialist</p>
            <h2 id="about-doctor-heading"><?= h($doctor['name']) ?></h2>
            <p class="about-doctor-role"><?= h($doctor['role']) ?></p>
            <p>Dr. Priya Dahiya consults across our Delhi and Rohtak centres, supporting patients through fertility evaluations, ovulation induction, IUI, IVF, ICSI and recurrent pregnancy loss reviews with clarity and empathy.</p>
            <div class="inline-links">
                <a class="button button-primary" href="booking.php">Book a Consultation <?= icon('arrow', 17) ?></a>
                <a class="button button-outline" href="doctor.php">View Specialist Profile <?= icon('arrow', 16) ?></a>
            </div>
        </div>
    </div>
</section>

<section class="section about-services">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill">Care at Jeevan Pluro</p>
            <h2>Consultations &amp; Fertility Services</h2>
            <p>Explore the clinical treatments and evaluations you can discuss with our specialist.</p>
        </div>
        <div class="resource-grid">
            <?php foreach (['ivf', 'iui', 'icsi', 'freezing', 'male-fertility', 'ultrasound'] as $key): ?>
                <article class="resource-card about-service-card">
                    <span class="treatment-icon"><?= icon($site['treatments'][$key]['icon'], 22) ?></span>
                    <h3><a href="<?= h(pageLink($key)) ?>"><?= h($site['treatments'][$key]['name']) ?></a></h3>
                    <p><?= h($site['treatments'][$key]['detail']) ?></p>
                    <a class="text-link" href="<?= h(pageLink($key)) ?>" aria-label="Explore <?= h($site['treatments'][$key]['name']) ?>">Explore <?= icon('arrow', 16) ?></a>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="about-services-cta">
            <a class="button button-outline" href="treatments.php">View All Fertility Treatments <?= icon('arrow', 16) ?></a>
        </div>
    </div>
</section>

<section class="section about-steps-band">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow banner-pill">Your First Visit</p>
            <h2>Preparing for your consultation</h2>
            <p>Three simple steps to make your first appointment at Jeevan Pluro clear and productive.</p>
        </div>
        <div class="about-steps-grid">
            <article class="about-step-card">
                <span class="guide-step-num">01</span>
                <h3>Bring Previous Reports</h3>
                <p>Carry prior hormone blood tests, ultrasound scans, semen analysis reports, and a list of any current medicines or earlier cycle summaries.</p>
            </article>
            <article class="about-step-card">
                <span class="guide-step-num">02</span>
                <h3>Unhurried Discussion</h3>
                <p>Review both partners’ medical history directly with Dr. Priya Dahiya and ask every question you have in plain, jargon-free language.</p>
            </article>
            <article class="about-step-card">
                <span class="guide-step-num">03</span>
                <h3>Clear Next Steps</h3>
                <p>Leave with a structured assessment or treatment plan, realistic timelines, and transparent reception guidance on scheduling and estimates.</p>
            </article>
        </div>
    </div>
</section>

<section class="section about-centres-band">
    <div class="wrap feature-layout about-visit">
        <figure class="feature-photo about-feature-photo">
            <img src="assets/images/real-delhi-lounge.webp" alt="Jeevan Pluro clinic reception and waiting lounge" width="1200" height="800" loading="lazy" decoding="async">
        </figure>
        <div class="reading-content">
            <p class="eyebrow banner-pill">Plan a Visit</p>
            <h2>Visit our active centres</h2>
            <p>Our reception desks in Paschim Vihar (New Delhi) and Tilak Nagar (Rohtak) can confirm appointment slots, directions, and what to bring.</p>
            <div class="about-centre-list">
                <?php foreach ($bookableCentres as $slug => $centre): ?>
                    <div class="about-centre-item">
                        <div>
                            <strong><?= h($centre['name']) ?> · <?= h($centre['area']) ?></strong>
                            <small><?= h($centre['address']) ?></small>
                        </div>
                        <a class="button button-outline" href="<?= h(telephone($centre['phone'])) ?>"><?= icon('phone', 15) ?> <?= h($centre['phone']) ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="inline-links">
                <a class="button button-primary" href="centres.php">Explore All Centres <?= icon('pin', 17) ?></a>
                <a class="button button-outline" href="gallery.php">View Clinic Gallery <?= icon('arrow', 16) ?></a>
            </div>
        </div>
    </div>
</section>
