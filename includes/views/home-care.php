<?php defined('JEEVAN_SITE') || exit; ?>
<div class="dark-cta-strip">
    <div class="wrap dark-cta-inner">
        <div class="dark-cta-info">
            <a href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 18) ?> <span><strong>Delhi (Paschim Vihar)</strong><small><?= h($delhi['phone']) ?></small></span></a>
            <a href="<?= h(telephone($rohtak['phone'])) ?>"><?= icon('phone', 18) ?> <span><strong>Rohtak (Tilak Nagar)</strong><small><?= h($rohtak['phone']) ?></small></span></a>
        </div>
        <a class="button button-light" href="#booking">Book a Consultation <?= icon('arrow', 17) ?></a>
    </div>
</div>

<section class="section home-journey" id="our-approach" aria-labelledby="approach-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Your Journey With Us</p>
            <h2 id="approach-heading">What to expect <em>at Jeevan Pluro.</em></h2>
            <p>A clear, step-by-step path from your first conversation to a personalised fertility plan.</p>
        </div>
        <div class="journey-tabs" role="tablist" aria-label="Journey stages">
            <button type="button" class="journey-tab" role="tab" aria-selected="true" aria-controls="journey-panel-visit" id="tab-visit" data-journey-tab="visit">First Consultation</button>
            <button type="button" class="journey-tab" role="tab" aria-selected="false" aria-controls="journey-panel-plan" id="tab-plan" data-journey-tab="plan">Treatment &amp; Follow-Up</button>
        </div>
        <div class="journey-panel" id="journey-panel-visit" role="tabpanel" aria-labelledby="tab-visit" data-journey-panel="visit">
            <div class="journey-timeline">
                <article class="journey-step-card">
                    <div class="step-badge"><span>1</span></div>
                    <h3>Share History &amp; Reports</h3>
                    <p>Talk through your goals and bring prior scans, hormone tests or cycle summaries in a private visit.</p>
                </article>
                <article class="journey-step-card">
                    <div class="step-badge"><span>2</span></div>
                    <h3>Targeted Evaluation</h3>
                    <p>Discuss only the ultrasound monitoring or diagnostic checks needed to clarify your fertility profile.</p>
                </article>
                <article class="journey-step-card">
                    <div class="step-badge"><span>3</span></div>
                    <h3>Personalised Next Steps</h3>
                    <p>Leave with a clear summary of suitable options, expected timelines and transparent visit fees.</p>
                </article>
            </div>
        </div>
        <div class="journey-panel" id="journey-panel-plan" role="tabpanel" aria-labelledby="tab-plan" data-journey-panel="plan" hidden>
            <div class="journey-timeline">
                <article class="journey-step-card">
                    <div class="step-badge"><span>1</span></div>
                    <h3>Tailored Protocol</h3>
                    <p>Whether IUI, IVF or ICSI is recommended, your medication and monitoring schedule fits your profile.</p>
                </article>
                <article class="journey-step-card">
                    <div class="step-badge"><span>2</span></div>
                    <h3>Lab &amp; Embryology Care</h3>
                    <p>Clear guidance through fertilisation, blastocyst culture, assisted hatching or freezing options.</p>
                </article>
                <article class="journey-step-card">
                    <div class="step-badge"><span>3</span></div>
                    <h3>Monitoring &amp; Early Scans</h3>
                    <p>Coordinated reception updates, ultrasound tracking and early pregnancy continuity of care.</p>
                </article>
            </div>
        </div>
        <div class="section-center-cta">
            <a class="button button-primary" href="#booking">Book Your First Visit <?= icon('arrow', 17) ?></a>
        </div>
    </div>
</section>
