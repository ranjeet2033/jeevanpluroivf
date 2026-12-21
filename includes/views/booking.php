<?php defined('JEEVAN_SITE') || exit; ?>
    <section class="section booking-section" id="booking" aria-labelledby="booking-heading">
        <div class="wrap">
            <?php if ($home): ?>
                <div class="section-heading centered-heading">
                    <p class="eyebrow">Appointments &amp; Directions</p>
                    <h2 id="booking-heading">Book your consultation <em>or visit our centres.</em></h2>
                    <p>Choose your preferred centre and date. Reception will call to confirm availability.</p>
                </div>
            <?php endif; ?>
            <div class="booking-layout<?= $home ? ' booking-layout-home' : '' ?>">
                <?php if (!$home): ?>
                    <div class="booking-aside">
                        <p class="eyebrow">Appointments</p>
                        <h2 id="booking-heading">Let’s talk about <em>your next step.</em></h2>
                        <p>Choose a centre and a preferred date. Reception will call to confirm availability.</p>
                        <img src="assets/images/real-delhi-consultation.webp" alt="Fertility consultation at Jeevan Pluro" width="1200" height="800" loading="lazy" decoding="async">
                    </div>
                <?php endif; ?>
                <div class="form-panel">
                    <h3>Request a consultation</h3>
                    <?php if ($success): ?>
                        <div class="form-message success" role="status" tabindex="-1">
                            <?= icon('check', 22) ?>
                            <div>
                                <strong>Enquiry ready for WhatsApp</strong>
                                <p>Reference <?= h($success) ?>. Click below if WhatsApp did not open automatically.</p>
                            </div>
                        </div>
                        <?php if ($waUrl): ?>
                            <a class="button button-primary submit wa-success-btn" href="<?= h($waUrl) ?>" rel="external noopener noreferrer"><?= icon('chat', 18) ?> Open WhatsApp Enquiry <?= icon('out', 16) ?></a>
                        <?php endif; ?>
                        <a class="text-link" href="booking.php#booking">Make another request <?= icon('arrow', 17) ?></a>
                    <?php else: ?>
                        <?php if ($errors): ?>
                            <div class="form-message error" role="alert" tabindex="-1"><?= h($errors['general'] ?? 'Please check the highlighted fields and try again.') ?></div>
                        <?php endif; ?>
                        <form method="post" action="booking.php#booking" id="consultation-form">
                            <input type="hidden" name="token" value="<?= h($token) ?>">
                            <fieldset>
                                <legend class="sr-only">Consultation details</legend>
                                <div class="form-grid">
                                    <div class="form-field">
                                        <label for="booking-centre">Preferred centre</label>
                                        <select id="booking-centre" name="centre" required<?= isset($errors['centre']) ? ' aria-invalid="true" aria-describedby="centre-error"' : '' ?>>
                                            <option value="">Select a centre</option>
                                            <?php foreach ($bookableCentres as $key => $centre): ?>
                                                <option value="<?= h($key) ?>" data-wa="<?= h(preg_replace('/\D+/', '', $centre['phone'])) ?>" <?= $form['centre'] === $key ? 'selected' : '' ?>><?= h($centre['name'] . ' (' . $centre['area'] . ')') ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errors['centre'])): ?><small class="field-error" id="centre-error"><?= h($errors['centre']) ?></small><?php endif; ?>
                                    </div>
                                    <div class="form-field">
                                        <label for="booking-treatment">Treatment interest</label>
                                        <select id="booking-treatment" name="treatment"<?= isset($errors['treatment']) ? ' aria-invalid="true" aria-describedby="treatment-error"' : '' ?>>
                                            <option value="initial">Initial consultation</option>
                                            <?php foreach ($site['treatments'] as $key => $treatment): ?>
                                                <option value="<?= h($key) ?>" <?= $form['treatment'] === $key ? 'selected' : '' ?>><?= h($treatment['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if (isset($errors['treatment'])): ?><small class="field-error" id="treatment-error"><?= h($errors['treatment']) ?></small><?php endif; ?>
                                    </div>
                                    <div class="form-field wide">
                                        <label for="booking-name">Full name</label>
                                        <input id="booking-name" name="name" autocomplete="name" maxlength="80" placeholder="Your full name" value="<?= h($form['name']) ?>" required<?= isset($errors['name']) ? ' aria-invalid="true" aria-describedby="name-error"' : '' ?>>
                                        <?php if (isset($errors['name'])): ?><small class="field-error" id="name-error"><?= h($errors['name']) ?></small><?php endif; ?>
                                    </div>
                                    <div class="form-field">
                                        <label for="booking-mobile">Mobile number</label>
                                        <input id="booking-mobile" name="mobile" type="tel" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="+91" value="<?= h($form['mobile']) ?>" required<?= isset($errors['mobile']) ? ' aria-invalid="true" aria-describedby="mobile-error"' : '' ?>>
                                        <?php if (isset($errors['mobile'])): ?><small class="field-error" id="mobile-error"><?= h($errors['mobile']) ?></small><?php endif; ?>
                                    </div>
                                    <div class="form-field">
                                        <label for="booking-date">Preferred date</label>
                                        <input id="booking-date" name="date" type="date" min="<?= h($today) ?>" value="<?= h($form['date']) ?>" required<?= isset($errors['date']) ? ' aria-invalid="true" aria-describedby="date-error"' : '' ?>>
                                        <?php if (isset($errors['date'])): ?><small class="field-error" id="date-error"><?= h($errors['date']) ?></small><?php endif; ?>
                                    </div>
                                </div>
                                <div class="trap" aria-hidden="true"><label for="booking-website">Website</label><input id="booking-website" name="website" tabindex="-1" autocomplete="off"></div>
                                <label class="consent"><input type="checkbox" name="consent" value="yes" required <?= $consented ? 'checked' : '' ?><?= isset($errors['consent']) ? ' aria-invalid="true" aria-describedby="consent-error"' : '' ?>><span>I agree to be contacted about my consultation. <a href="privacy.php">How we use your details</a></span></label>
                                <?php if (isset($errors['consent'])): ?><small class="field-error" id="consent-error"><?= h($errors['consent']) ?></small><?php endif; ?>
                                <button type="submit" class="button button-primary submit"><?= icon('chat', 18) ?> Send Enquiry on WhatsApp <?= icon('arrow', 18) ?></button>
                            </fieldset>
                        </form>
                    <?php endif; ?>
                </div>
                <?php if ($home): ?>
                    <div class="booking-map-panel">
                        <div class="booking-call-row">
                            <?php $waDelhi = 'https://wa.me/' . preg_replace('/\D+/', '', $delhi['phone']) . '?text=' . rawurlencode('Hello Jeevan Pluro (Delhi), I would like to book a consultation.'); ?>
                            <a class="button button-primary" href="<?= h(telephone($delhi['phone'])) ?>"><?= icon('phone', 16) ?> Call Delhi Reception</a>
                            <a class="button button-whatsapp" href="<?= h($waDelhi) ?>" rel="external noopener noreferrer"><?= icon('whatsapp', 17) ?> WhatsApp Delhi</a>
                        </div>
                        <div class="booking-location-card">
                            <div class="location-card-head">
                                <strong>Our Open Centres</strong>
                                <span>Delhi &amp; Haryana</span>
                            </div>
                            <div class="location-list">
                                <div class="location-item">
                                    <div>
                                        <strong><?= h($delhi['name'] . ' · ' . $delhi['area']) ?></strong>
                                        <p><?= h($delhi['address']) ?></p>
                                    </div>
                                    <a class="button button-outline" href="<?= h($delhi['map']) ?>" rel="external">Map <?= icon('out', 14) ?></a>
                                </div>
                                <div class="location-item">
                                    <div>
                                        <strong><?= h($rohtak['name'] . ' · ' . $rohtak['area']) ?></strong>
                                        <p><?= h($rohtak['address']) ?></p>
                                    </div>
                                    <a class="button button-outline" href="<?= h($rohtak['map']) ?>" rel="external">Map <?= icon('out', 14) ?></a>
                                </div>
                            </div>
                            <div class="location-visual">
                                <img src="assets/images/clinic-visit.webp" alt="Visiting Jeevan Pluro fertility centre" width="720" height="400" loading="lazy">
                                <a class="location-visual-badge" href="centres.php"><?= icon('pin', 15) ?> View All 5 Listed Locations <?= icon('arrow', 14) ?></a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
