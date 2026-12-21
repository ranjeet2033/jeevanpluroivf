<?php defined('JEEVAN_SITE') || exit; ?>
<section class="home-hero" aria-labelledby="hero-heading">
    <div class="hero-bg-media" aria-hidden="true">
        <img src="assets/images/family-care.webp" srcset="assets/images/family-care-small.webp 600w, assets/images/family-care.webp 1440w" sizes="100vw" alt="" width="1440" height="960" fetchpriority="high">
    </div>
    <div class="home-mobile-slider-wrap">
        <div class="banner-slider home-mobile-slider" data-banner-slider aria-label="Clinic highlights slider">
            <div class="banner-slider-track">
                <?php
                $heroSlides = [
                    ['promo-banner-1', 'Jeevan Pluro Fertility and IVF — Bringing Hope To Life'],
                    ['promo-banner-2', 'Dr. Priya Dahiya — Senior Infertility and IVF Specialist'],
                    ['promo-banner-3', 'IVF and Fertility Treatments — Personalised Care'],
                    ['promo-banner-4', 'Comprehensive Fertility and Pregnancy Care at Jeevan Pluro'],
                ];
                foreach ($heroSlides as $idx => [$slideImg, $slideAlt]): ?>
                    <figure class="banner-slide">
                        <img src="assets/images/<?= h($slideImg) ?>.webp" alt="<?= h($slideAlt) ?>" width="1200" height="900" <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                    </figure>
                <?php endforeach; ?>
            </div>
            <button class="banner-slider-btn banner-slider-prev" type="button" aria-label="Previous slide"><?= icon('chevron', 16) ?></button>
            <button class="banner-slider-btn banner-slider-next" type="button" aria-label="Next slide"><?= icon('chevron', 16) ?></button>
            <div class="banner-slider-dots" role="tablist" aria-label="Choose slide">
                <?php foreach ($heroSlides as $idx => $s): ?>
                    <button class="banner-dot<?= $idx === 0 ? ' is-active' : '' ?>" type="button" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>" aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="wrap home-hero-layout">
        <div class="home-hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> Fertility &amp; IVF in Delhi &amp; Haryana</p>
            <h1 id="hero-heading">Fertility care for <em>your next chapter.</em></h1>
            <p class="home-hero-intro">Explore fertility testing, IVF, IUI and personalised treatment options with <?= h($doctor['name']) ?> at Jeevan Pluro in Delhi (Paschim Vihar) and Rohtak.</p>
            <div class="hero-stat-row" aria-label="Clinic highlights">
                <div class="hero-stat-pill">
                    <strong>2 Centres</strong>
                    <span>Delhi &amp; Rohtak</span>
                </div>
                <div class="hero-stat-pill">
                    <strong>Specialist-Led</strong>
                    <span><?= h($doctor['name']) ?></span>
                </div>
                <div class="hero-stat-pill">
                    <strong>Transparent</strong>
                    <span>Clear guidance &amp; care</span>
                </div>
            </div>
            <div class="hero-actions">
                <?php $waHeroUrl = 'https://wa.me/' . preg_replace('/\D+/', '', $delhi['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro Fertility & IVF, I would like to book a consultation.'); ?>
                <a class="button button-whatsapp" href="<?= h($waHeroUrl) ?>" rel="external noopener noreferrer"><?= icon('whatsapp', 18) ?> Book on WhatsApp <?= icon('arrow', 17) ?></a>
                <a class="button button-outline" href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 17) ?> Call <?= h($delhi['phone']) ?></a>
            </div>
            <a class="hero-doctor-link" href="doctor.php">
                <img src="<?= h($doctor['photo']) ?>" width="44" height="44" alt="">
                <span><strong><?= h($doctor['name']) ?></strong><small><?= h($doctor['role']) ?></small></span>
                <?= icon('out', 15) ?>
            </a>
        </div>
        <div class="home-hero-visual">
            <div class="hero-booking-card">
                <div class="hero-booking-header">
                    <span><?= icon('calendar', 18) ?></span>
                    <div>
                        <strong>Book Your Consultation</strong>
                        <small>Reception will call to confirm your slot</small>
                    </div>
                </div>
                <form class="hero-booking-form" method="post" action="booking.php#booking">
                    <input type="hidden" name="token" value="<?= h($token) ?>">
                    <input type="hidden" name="treatment" value="initial">
                    <input type="hidden" name="date" value="<?= h($today) ?>">
                    <div class="trap" aria-hidden="true"><label for="hero-website">Website</label><input id="hero-website" name="website" tabindex="-1" autocomplete="off"></div>
                    <fieldset>
                        <div class="hero-form-field">
                            <label for="hero-centre">Preferred Centre</label>
                            <select id="hero-centre" name="centre" required>
                                <option value="">Choose Delhi or Rohtak</option>
                                <?php foreach ($bookableCentres as $slug => $centre): ?>
                                    <option value="<?= h($slug) ?>" data-wa="<?= h(preg_replace('/\D+/', '', $centre['phone'])) ?>"><?= h($centre['name'] . ' · ' . $centre['area']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="hero-form-field">
                            <label for="hero-name">Full Name</label>
                            <input id="hero-name" name="name" type="text" maxlength="80" placeholder="Your full name" autocomplete="name" required>
                        </div>
                        <div class="hero-form-field">
                            <label for="hero-mobile">Mobile Number</label>
                            <input id="hero-mobile" name="mobile" type="tel" inputmode="tel" maxlength="20" placeholder="+91 98XXX XXXXX" autocomplete="tel" required>
                        </div>
                        <label class="hero-consent">
                            <input type="checkbox" name="consent" value="yes" required>
                            <span>I agree to send my consultation enquiry on WhatsApp.</span>
                        </label>
                        <button class="button button-dark hero-submit" type="submit"><?= icon('chat', 17) ?> Book on WhatsApp <?= icon('arrow', 17) ?></button>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</section>
