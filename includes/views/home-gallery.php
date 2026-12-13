<?php defined('JEEVAN_SITE') || exit; ?>
<section class="section home-spectrum" id="gallery" aria-labelledby="home-spectrum-heading">
    <div class="wrap">
        <div class="section-heading centered-heading">
            <p class="eyebrow">Comprehensive Care</p>
            <h2 id="home-spectrum-heading">Full-spectrum fertility care <em>under one roof.</em></h2>
        </div>
        <div class="spectrum-grid">
            <div class="spectrum-col">
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('activity', 20) ?></span>
                    <div><strong>Diagnostic Evaluation</strong><p>Hormone profiling, ovulation tracking and baseline fertility scans.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('heart', 20) ?></span>
                    <div><strong>IUI &amp; Ovulation Support</strong><p>Guided cycle monitoring and intrauterine insemination care.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('flask', 20) ?></span>
                    <div><strong>IVF &amp; ICSI Protocols</strong><p>Individualised stimulation and laboratory fertilisation options.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('snow', 20) ?></span>
                    <div><strong>Fertility Preservation</strong><p>Egg and embryo freezing discussions for future family planning.</p></div>
                </div>
            </div>
            <div class="spectrum-center">
                <img src="assets/images/parenthood.webp" srcset="assets/images/parenthood-small.webp 600w, assets/images/parenthood.webp 1440w" sizes="(max-width: 740px) 90vw, 340px" alt="Parenthood and fertility care at Jeevan Pluro" width="600" height="720" loading="lazy">
            </div>
            <div class="spectrum-col">
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('shield', 20) ?></span>
                    <div><strong>Male Fertility Care</strong><p>Semen analysis review and urology-aligned fertility guidance.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('scope', 20) ?></span>
                    <div><strong>Lab Procedure Guidance</strong><p>Clear explanations of blastocyst transfer and assisted hatching.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('chat', 20) ?></span>
                    <div><strong>IVF Second Opinions</strong><p>Thoughtful review of previous cycles, reports and protocols.</p></div>
                </div>
                <div class="spectrum-item">
                    <span class="spectrum-icon"><?= icon('calendar', 20) ?></span>
                    <div><strong>Early Pregnancy Scans</strong><p>Obstetric ultrasound and continuity of care in early pregnancy.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section home-pink-banner" aria-labelledby="pink-banner-heading">
    <div class="wrap pink-banner-layout">
        <div class="pink-arc-wrap">
            <div class="pink-arc-bg" aria-hidden="true"></div>
            <img src="<?= h($doctor['photo']) ?>" alt="<?= h($doctor['name']) ?>" width="882" height="874" loading="lazy">
        </div>
        <div class="pink-banner-copy">
            <p class="eyebrow">Why Patients Choose Jeevan Pluro</p>
            <h2 id="pink-banner-heading">Compassionate &amp; personalised fertility care <em>at every step.</em></h2>
            <div class="pink-feature-grid">
                <div class="pink-feature-item">
                    <span class="pf-icon"><?= icon('heart', 19) ?></span>
                    <div><strong>Unhurried Consultations</strong><p>Time to ask every question and understand your reports clearly.</p></div>
                </div>
                <div class="pink-feature-item">
                    <span class="pf-icon"><?= icon('flask', 19) ?></span>
                    <div><strong>Evidence-Based Care</strong><p>Recommendations grounded in clinical assessment, never one-size-fits-all.</p></div>
                </div>
                <div class="pink-feature-item">
                    <span class="pf-icon"><?= icon('chat', 19) ?></span>
                    <div><strong>Honest Communication</strong><p>Plain-language explanations of options, timelines and expected costs.</p></div>
                </div>
                <div class="pink-feature-item">
                    <span class="pf-icon"><?= icon('pin', 19) ?></span>
                    <div><strong>Accessible Locations</strong><p>Conveniently located centres in Delhi (Paschim Vihar) and Rohtak.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>
