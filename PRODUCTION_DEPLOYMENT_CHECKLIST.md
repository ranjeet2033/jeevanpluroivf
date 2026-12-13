# Production Deployment Checklist — Jeevan Pluro Fertility & IVF

## 1. Hosting & Server Environment
- [ ] Upload all root `.php` files, `assets/`, `includes/`, `.htaccess`, `robots.txt`, and `llms.txt` to document root (`public_html`).
- [ ] Confirm PHP 8.2+ is active and `mod_rewrite`, `mod_deflate`, and `mod_expires` are enabled in Apache.
- [ ] Enable SSL/TLS certificate for `https://jeevanpluroivf.in` and verify `.htaccess` `301` redirect from `http://` and `www.jeevanpluroivf.in` to `https://jeevanpluroivf.in/`.

## 2. Booking Storage & Privacy Security
- [ ] Create a private writable directory **outside** `public_html` (e.g., `/home/<account>/jeevan-bookings`).
- [ ] Set `JEEVAN_BOOKING_DIR` environment variable or `booking_directory` in `includes/site.php`.
- [ ] Submit a test consultation request on `https://jeevanpluroivf.in/booking.php` and verify a `JP-*.json` file is created outside `public_html` and that `https://jeevanpluroivf.in/includes/site.php` returns `403 Forbidden`.

## 3. Search Console, Bing & GA4 Setup
- [ ] Set `JEEVAN_GSC_VERIFICATION` / `gsc_verification` in `includes/site.php` and verify domain in Google Search Console.
- [ ] Set `JEEVAN_BING_VERIFICATION` / `bing_verification` in `includes/site.php` and verify in Bing Webmaster Tools.
- [ ] Set `JEEVAN_GA4_ID` / `ga4_id` (`G-XXXXXXXXXX`) in `includes/site.php` and verify `booking_request_confirmed`, `phone_call_click`, and `directions_click` events in GA4 DebugView (confirming zero PII is sent).
- [ ] Submit `https://jeevanpluroivf.in/sitemap.php` in GSC and Bing Webmaster Tools.

## 4. Production Validation (Pending Live Hosting)
- [ ] Run Google Rich Results Test on `https://jeevanpluroivf.in/`, `/doctor.php`, `/ivf.php`, `/pcos.php`, `/delhi-centre.php`, and `/faqs.php`.
- [ ] Run PageSpeed Insights / Lighthouse (Mobile & Desktop) on live HTTPS URLs and record actual LCP, CLS, INP, Accessibility, and SEO scores.
- [ ] Verify `/non-existent-page` returns HTTP `404` with `missing.php` and `noindex, nofollow`.
