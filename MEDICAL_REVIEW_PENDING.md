# Medical Review Pending — Jeevan Pluro Fertility & IVF

All 42 educational guides (12 treatments, 18 fertility conditions, and 12 health articles) are currently marked transparently on-page as **"Pending clinical review by Dr. Priya Dahiya"** in `includes/views/library-detail.php`. No false claim of prior clinician sign-off is made anywhere on the website.

---

## 1. Clinician Sign-Off Required (42 Guides)
- **Treatment Guides (12)**: `ivf.php`, `iui.php`, `icsi.php`, `assisted-hatching.php`, `blastocyst-transfer.php`, `freezing.php`, `hysteroscopy-laparoscopy.php`, `embryo-glue.php`, `frozen-embryo-transfer.php`, `ohss-management.php`, `male-fertility.php`, `ultrasound.php`.
- **Condition Guides (18)**: `pcos.php`, `blocked-fallopian-tubes.php`, `endometriosis.php`, `ovarian-cysts.php`, `ectopic-pregnancy.php`, `unexplained-infertility.php`, `hormonal-imbalance.php`, `ovulation-disorders.php`, `irregular-menstrual-cycles.php`, `low-ovarian-reserve.php`, `premature-ovarian-insufficiency.php`, `uterine-fibroids.php`, `uterine-abnormalities.php`, `thin-endometrium.php`, `endometrial-polyps.php`, `pelvic-inflammatory-disease.php`, `recurrent-miscarriage.php`, `cervical-factors.php`.
- **Health Blog Articles (12)**: 10 English articles + 2 Hindi articles (`unexplained-infertility-hindi.php`, `understanding-ivf-outcomes.php`).

## 2. Missing Doctor & Clinic Facts Requiring Owner Confirmation
1. **Dr. Priya Dahiya Medical Registration Number**: State Medical Council / NMC registration number to be added to `includes/site.php` (`registration_status`) and `doctor.php`.
2. **Delhi Centre (Paschim Vihar) Opening Hours**: Verify exact clinic days/hours (Rohtak hours observed on Pluro: Mon–Sat, 9:00 AM – 5:00 PM; Delhi hours pending owner confirmation).
3. **Consultation & Procedure Fee Ranges**: Add verified consultation fee or itemised estimate guidance if clinic approves publishing transparent starting ranges.
4. **Provisional Haryana Centres (Sonipat, Jind, Bhiwani)**: Currently marked `'open' => false` and `noindex, follow`. Provide verified addresses, reception phone numbers, and Google Maps links before setting `'open' => true`.
5. **WhatsApp Business Number**: If the clinic uses an official WhatsApp helpline, provide the verified `wa.me` number to add to `contact.php` and `booking.php`.
6. **Photography Consent**: All AI-generated visuals in `assets/images/` are editorial illustrations (not real patients or staff). Only `dr-priya-dahiya.webp` is the supplied doctor portrait.
