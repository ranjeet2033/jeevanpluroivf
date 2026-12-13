# Jeevan Pluro Fertility & IVF — Complete SEO & Technical Implementation Report

**Domain**: `https://jeevanpluroivf.in/`  
**Architecture**: Modular PHP 8.2+ (62 indexable public pages + `missing.php` 404 handler + dynamic `sitemap.php`)  
**Active Centres**: Paschim Vihar (New Delhi 110063) & Tilak Nagar (Rohtak, Haryana 124001)  
**Upcoming Centres (Provisional)**: Sonipat, Jind, Bhiwani (Haryana)  

---

## 1. Initial Website Audit
During the initial codebase audit of `c:\xampp\htdocs\jeevanpluroivf`:
- **Architecture**: PHP front-controller pattern (`<slug>.php` → `includes/render.php` → `includes/pages.php` + `includes/library.php` + `includes/views/*`).
- **Gaps Identified**:
  1. **Missing Condition & Treatment Pages**: 12 fertility condition pages shown in navigation and 4 treatment pages (`hysteroscopy-laparoscopy.php`, `embryo-glue.php`, `frozen-embryo-transfer.php`, `ohss-management.php`) were missing.
  2. **Provisional Centre 404s**: `sonipat-centre.php`, `jind-centre.php`, and `bhiwani-centre.php` existed in the root directory but were unregistered in `includes/pages.php` when `open === false`.
  3. **Generic Metadata**: `<title>` and `<meta name="description">` were generic concatenations without keyword targeting; Twitter/X Cards, `og:url`, `og:site_name`, `og:locale`, and `robots` directives were missing.
  4. **Zero Structured Data**: No JSON-LD (`MedicalClinic`, `WebSite`, `WebPage`, `BreadcrumbList`, `Physician`, `MedicalProcedure`, `MedicalCondition`, `BlogPosting`, `FAQPage`) existed anywhere.
  5. **Technical SEO Gaps**: No `.htaccess` (compression, browser caching, 404 handler, production HTTPS/non-www canonicalization), no `missing.php` root 404 entry point, minimal `sitemap.php` (missing `<lastmod>`, `<changefreq>`, `<priority>`), and no `index.php` → `./` 301 canonical redirect.
  6. **Image Alt & Asset Gaps**: Several directory cards had empty `alt=""` attributes; treatment/inner-page banners lacked dedicated visuals.

---

## 2. Issues Identified & Fixed
- **Created 16 Missing Public Pages**: 12 fertility condition guides (`hormonal-imbalance.php`, `ovulation-disorders.php`, `irregular-menstrual-cycles.php`, `low-ovarian-reserve.php`, `premature-ovarian-insufficiency.php`, `uterine-fibroids.php`, `uterine-abnormalities.php`, `thin-endometrium.php`, `endometrial-polyps.php`, `pelvic-inflammatory-disease.php`, `recurrent-miscarriage.php`, `cervical-factors.php`) and 4 treatment guides (`hysteroscopy-laparoscopy.php`, `embryo-glue.php`, `frozen-embryo-transfer.php`, `ohss-management.php`).
- **Fixed Provisional Centre Routing**: Registered all centres in `includes/pages.php` and updated `includes/views/centre-detail.php` to display provisional status cleanly without 404s.
- **Centralized SEO & Schema Engine**: Created `includes/seo.php` (`buildPageSeo()` and `buildJsonLdSchemas()`) with automatic fallbacks for all 62 indexable pages and `noindex, nofollow` for `missing.php`.
- **Technical SEO & Caching**: Added `.htaccess`, `missing.php`, `llms.txt`, enhanced `sitemap.php` and `robots.txt`, and added `filemtime` cache-busting on CSS/JS in `includes/views/layout-top.php`.
- **Accessibility & Image SEO**: Added descriptive `alt` attributes and `decoding="async"` on lazy images; generated dedicated `.webp` visuals for treatments, clinic moments, and inner-page banners.

---

## 3. Page-Wise Keyword Mapping
*(Note: No fabricated search volume or keyword difficulty figures are included.)*

| Page / Group | Primary Keyword Focus | Secondary / Long-Tail Keywords | Search Intent |
| --- | --- | --- | --- |
| `index.php` | IVF clinic in Delhi & Rohtak | Jeevan Pluro Fertility & IVF, Dr. Priya Dahiya, fertility specialist Paschim Vihar | Navigational / Commercial |
| `doctor.php` | Dr. Priya Dahiya IVF specialist | Senior infertility specialist Delhi Rohtak, fertility consultation | Informational / Transactional |
| `treatments.php` | Fertility treatments Delhi & Rohtak | IVF, IUI, ICSI, egg freezing, blastocyst culture, FET | Commercial |
| `ivf.php`, `iui.php`, `icsi.php`, etc. (12 pages) | `<Treatment Name>` in Delhi & Rohtak | `<Treatment>` steps, when recommended, consultation questions | Informational / Commercial |
| `fertility-conditions.php` | Infertility causes & conditions | PCOS, blocked fallopian tubes, endometriosis, low ovarian reserve | Informational |
| `pcos.php` .. `cervical-factors.php` (18 pages) | `<Condition Name>` fertility care | `<Condition>` causes, evaluation, tests to bring | Informational |
| `delhi-centre.php` | IVF centre in Paschim Vihar New Delhi | Fertility clinic Avtar Enclave 110063, +91 89290 50782 | Local / Transactional |
| `rohtak-centre.php` | IVF centre in Tilak Nagar Rohtak | Fertility clinic Delhi Bypass Road Rohtak 124001, +91 89290 50783 | Local / Transactional |
| `second-opinion.php` | IVF second opinion Delhi & Rohtak | Review previous IVF cycle, stimulation chart review | Commercial / Transactional |
| `booking.php` / `contact.php` | Book fertility consultation Delhi Rohtak | Jeevan Pluro appointment, clinic reception phone | Transactional |
| `blog.php` + 12 articles (EN & HI) | Fertility & pregnancy health guides | Preparing for IVF, tubal blockage IVF, अनएक्सप्लेन्ड इन्फर्टिलिटी | Informational |

---

## 4. Updated Content Summary
- **All 12 Treatment Guides** (`includes/library.php`): Rewritten with structured, medically accurate sections (*When recommended*, *Step-by-step process*, *What to ask at your visit*) and tailored consultation checklists (`includes/guide-notes.php`).
- **All 18 Condition Guides** (`includes/library.php` + `includes/guide-notes.php`): Plain-language explanations of causes, diagnostic tests, and consultation preparation questions without unverified claims.
- **Inner Page Upgrades**: Redesigned `about.php`, `doctor.php`, `second-opinion.php`, `centres.php`, `delhi-centre.php` / `rohtak-centre.php`, `patient-stories.php`, `contact.php`, `gallery.php`, and `privacy.php` with clear headings, numbered steps, and Dr. Priya Dahiya specialist panels.

---

## 5. Page-Wise Metadata
Implemented in `includes/seo.php` (`buildPageSeo`) and rendered in `includes/views/layout-top.php`:
- **Unique `<title>`**: Verified **62/62 unique titles** across all indexable pages.
- **Unique `<meta name="description">`**: Verified **62/62 unique descriptions** across all indexable pages.
- **Social Metadata**: Complete `og:type`, `og:site_name`, `og:locale` (`en_IN` / `hi_IN`), `og:title`, `og:description`, `og:url`, `og:image`, plus `twitter:card` (`summary_large_image`), `twitter:title`, `twitter:description`, and `twitter:image`.
- **Robots & Canonicals**: Self-referencing `<link rel="canonical">` on all 62 indexable pages; `noindex, nofollow` on `missing.php`.

---

## 6. Technical SEO Improvements
- **Dynamic XML Sitemap (`sitemap.php`)**: Outputs **62 indexable URLs** with `<loc>`, `<lastmod>` (from file mtimes), `<changefreq>`, and `<priority>`.
- **Crawl Directives (`robots.txt`)**: Allows public pages and `assets/`, disallows `/includes/` and `/*.json$`, references `https://jeevanpluroivf.in/sitemap.php`.
- **Apache / Production Rules (`.htaccess`)**: Added `ErrorDocument 404 /missing.php`, `/includes/` and `*.json` access blocks, production HTTPS + non-www `301` redirect (skipped on `localhost`/`127.0.0.1`), `mod_deflate` compression, and `mod_expires` asset caching.
- **Canonical Front-Controller Redirect (`includes/render.php`)**: `301` redirect from `/index.php` to `./` on browser GET requests.
- **AEO / GEO (`llms.txt`)**: Added `llms.txt` summarizing verified clinic locations, phone numbers, specialist, treatments, and condition guides.

---

## 7. Structured Data Implementation
Implemented in `includes/seo.php` (`buildJsonLdSchemas`) as valid JSON-LD `@graph` matching visible content (zero fake ratings or reviews):
- **Site-wide**: `MedicalClinic` (with active Delhi & Rohtak `department` nodes, `PostalAddress`, `hasMap`, `ContactPoint`) + `WebSite` + `WebPage` (`AboutPage` on `about.php`, `ContactPage` on `contact.php`).
- **Inner pages**: `BreadcrumbList` matching visible breadcrumbs.
- **`doctor.php`**: `Physician` (`Dr. Priya Dahiya`, `worksFor`, `sameAs` Pluro profile).
- **12 Treatment pages**: `MedicalProcedure`.
- **18 Condition pages**: `MedicalCondition`.
- **12 Blog articles**: `BlogPosting` (with `inLanguage` `en-IN` / `hi-IN`).
- **`index.php` & `faqs.php`**: `FAQPage` matching visible `$faqs` questions and answers.

---

## 8. Performance Before and After Optimization
- **Before**: Uncompressed/missing CSS cache-busting, only `playfair.woff2` preloaded, no `.htaccess` `mod_deflate` or `mod_expires` headers, missing `decoding="async"` on some lazy images.
- **After**:
  - Preloaded both `playfair.woff2` and `dm-sans.woff2` (`crossorigin`).
  - Converted all newly generated images to `.webp` (`assets/images/`).
  - Added `loading="lazy"` and `decoding="async"` on below-the-fold images, `fetchpriority="high"` on hero/banner LCP images.
  - Added `mod_deflate` and `mod_expires` caching headers in `.htaccess`, plus `filemtime` cache-busting query strings in `includes/views/layout-top.php`.
  - *(Note: Live Lighthouse scores should be measured on the deployed HTTPS domain once live.)*

---

## 9. Testing & Validation Results
- **Automated PHP CLI Audit (`63` `.php` files + `sitemap.php`)**:
  - `63` pages rendered with **0 PHP errors/warnings/notices**.
  - **62/62** unique `<title>` tags, **62/62** unique `<meta name="description">` tags, **62/62** canonical URLs, **62/62** single `<h1>` tags, **62/62** valid JSON-LD `@graph` blocks, and `missing.php` verified `noindex, nofollow`.
  - `sitemap.php` validated as well-formed XML with **62 `<url>`** entries.
- **Live Browser Verification (`127.0.0.1:8095`)**:
  - Verified desktop (`1280x800`) and mobile (`390x844` & `360x800`) across 18+ representative pages (`200 OK`, `0` broken visible images, `0` failed requests, `0` horizontal overflow).

---

## 10. Modified & Created Files
- **SEO & Config**: `includes/seo.php` (new), `includes/site.php`, `includes/render.php`, `includes/pages.php`, `includes/media.php`, `includes/library.php`, `includes/guide-notes.php`, `includes/helpers.php`
- **Views**: `includes/views/layout-top.php`, `page-banner.php`, `hero.php`, `about.php`, `doctor-notes.php`, `treatments.php`, `library-list.php`, `library-detail.php`, `second-opinion.php`, `centre-detail.php`, `centres.php`, `stories.php`, `contact.php`, `gallery.php`, `advice.php`, `privacy.php`, `home-highlights.php`
- **Assets**: `assets/site.css`, `assets/editorial.css`, `assets/home.css`, `assets/site.js`, plus generated `.webp` visuals in `assets/images/`
- **Root Technical Files**: `.htaccess` (new), `missing.php` (new), `llms.txt` (new), `robots.txt`, `sitemap.php`, plus 16 new condition/treatment `.php` pages

---

## 11. Pending Tasks Requiring Owner Access
1. **Google Search Console & Bing Webmaster Tools**: Set `gsc_verification` and `bing_verification` in `includes/site.php` (or via `JEEVAN_GSC_VERIFICATION` / `JEEVAN_BING_VERIFICATION` env vars), then submit `https://jeevanpluroivf.in/sitemap.php`.
2. **Google Analytics 4 (`ga4_id`)**: Add your real `G-XXXXXXXXXX` measurement ID in `includes/site.php` (`JEEVAN_GA4_ID`); conversion hooks (`phone_call_click`, `booking_form_submit`, `directions_click`) in `assets/site.js` will automatically start reporting.
3. **Clinic Operational Details**: Confirm exact clinic opening hours, consultation fees, and verified phone/Maps details for upcoming Sonipat, Jind, and Bhiwani branches (`includes/site.php`).
4. **Booking Storage Directory**: Set `JEEVAN_BOOKING_DIR` / `booking_directory` in `includes/site.php` to a private writable directory outside `public_html` on production hosting.
5. **Google Business Profile**: Verify/update both Delhi (Paschim Vihar) and Rohtak (Tilak Nagar) GBP listings with matching NAP, website URL (`https://jeevanpluroivf.in/delhi-centre.php` and `/rohtak-centre.php`), and categories (*Fertility Clinic*, *IVF Specialist*).

---

## 12. Final SEO Checklist
- [x] All 62 public pages have unique SEO titles & meta descriptions
- [x] Self-referencing canonical URLs & 301 `index.php` → `./` redirect
- [x] Open Graph & Twitter/X Card metadata on all pages
- [x] Valid JSON-LD structured data (`MedicalClinic`, `WebSite`, `WebPage`, `BreadcrumbList`, `Physician`, `MedicalProcedure`, `MedicalCondition`, `BlogPosting`, `FAQPage`)
- [x] Dynamic XML `sitemap.php` (62 URLs) & `robots.txt`
- [x] `.htaccess` caching, gzip, HTTPS/non-www canonicalization, and 404 `missing.php`
- [x] `llms.txt` for AI search discovery
- [x] Mobile-first responsiveness verified at `360px`, `390px`, and `1280px`
- [ ] Owner to configure GSC, Bing, GA4 IDs, and clinic hours

---

## 13. Recommended 30-Day SEO Growth Strategy
- **Week 1 (Indexing & Tracking)**: Deploy to `jeevanpluroivf.in` with HTTPS, connect GSC + GA4, submit `sitemap.php`, and verify both Google Business Profiles.
- **Week 2 (Local Citations & NAP Consistency)**: Ensure exact NAP consistency across Practo, Justdial, Sulekha, Pluro, and Google Maps for Paschim Vihar and Rohtak.
- **Week 3 (Content Depth & Hindi Expansion)**: Add Hindi patient guides for top-searched treatments (`IVF`, `IUI`, `PCOS`) linked from the blog and condition pages.
- **Week 4 (Review & Query Optimization)**: Review GSC Search Performance queries after 3 weeks, refine high-impression/low-CTR titles/descriptions, and encourage genuine patient reviews on the Delhi and Rohtak Google Maps listings.
