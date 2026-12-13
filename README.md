# Jeevan Pluro Fertility & IVF

Ye PHP website `jeevanpluroivf.in` ke liye banayi gayi hai. Ismein **43 alag pages** hain. PHP 8.2+ kaafi hai. Composer, database aur build step ki zaroorat nahi hai.

## Local preview

Is folder mein terminal kholkar chalayein.

```powershell
php -S 127.0.0.1:8000
```

Browser mein [127.0.0.1:8000](http://127.0.0.1:8000/) kholein. XAMPP use karte hain to folder `C:\xampp\htdocs` mein rakhkar Apache start karein aur [localhost/jeevanpluroivf/](http://localhost/jeevanpluroivf/) kholein. Booking storage setup hone tak site reception ke call links dikhayegi.

## Hosting par upload

1. ZIP extract karein. Uske `jeevanpluroivf` folder ke andar jitni root `.php` files hain, unke saath `assets/`, `includes/` aur `robots.txt` ko `jeevanpluroivf.in` ke document root mein upload karein. Shared hosting mein document root aam taur par `public_html` hota hai.
2. PHP 8.2 ya usse naya version select karein aur domain par HTTPS enable karein.
3. Agar online appointment requests chahiye, hosting account mein web root ke bahar ek private folder banayein. PHP ko us folder mein likhne ki permission dein. Folder ka absolute path `includes/site.php` ke `booking_directory` setting mein daalein, ya hosting par `JEEVAN_BOOKING_DIR` environment variable set karein. Ek common folder layout ye hai.

   ```text
   hosting account/
   ├── jeevan-bookings/   ← Private requests
   └── public_html/       ← Website files
   ```

4. Submit se pehle `JEEVAN_BOOKING_DIR` ya `booking_directory` ko private folder par point karein aur ek dummy name aur phone se form test karein. Har accepted request ki apni `JP-….json` file banti hai. Reception team ye files hosting ke authenticated File Manager mein dekhegi aur patient ko call karke appointment confirm karegi. Email, SMS aur WhatsApp notifications bundled nahi hain.
5. Private folder ka access reception ke authorised staff tak rakhein. Clinic ki booking data retention practice ke hisaab se old requests handle karein.

## Clinic details edit karein

| Kya update karna hai | File |
| --- | --- |
| Domain, reception numbers, Maps links, centre addresses, doctor aur treatments | `includes/site.php` |
| Navigation, page headings, FAQs aur page registry | `includes/render.php` aur `includes/pages.php` |
| Treatment guides, fertility conditions aur blog article text | `includes/library.php` |
| Shared header, footer aur page section layouts | `includes/views/` |
| Colors, typography aur responsive layout | `assets/site.css` |
| Site-wide visual theme, page banners aur cards | `assets/editorial.css`, `includes/media.php` aur `includes/views/page-banner.php` |
| Homepage ka visual layout aur sections | `assets/home.css` aur `includes/pages.php` ki `home` entry |
| Photos aur logo | `assets/images/` |

Main sections ke direct URLs `treatments.php`, `fertility-conditions.php`, `doctor.php`, `centres.php`, `doctor-advice.php`, `blog.php`, `contact.php` aur `booking.php` hain. Published pages `sitemap.php` mein automatically aate hain. Agar domain change ho, `includes/site.php` aur `robots.txt` dono update karein.

Reference sitemap mein 20 pages aur 13 blog URLs hain. Jeevan Pluro site mein 15 main pages, 8 treatment guides, 6 fertility condition guides, 12 original articles aur Delhi aur Rohtak ke 2 branch detail pages hain. Gallery mein supplied doctor portrait aur illustrative images hain. Patient Stories page clinic ki public Maps listings par le jata hai. [Reference page sitemap](https://www.drminalsingh.com/page-sitemap.xml) · [Reference blog sitemap](https://www.drminalsingh.com/post-sitemap.xml)

Delhi aur Rohtak ke numbers user ke diye hue hain. Dono short links ko Maps par resolve karke clinic locations check kiye gaye hain. Delhi ke postal code ke liye supplied Maps listing ka 110063 use hua hai.

- Delhi reception **+91 89290 50782**. [Paschim Vihar Maps listing](https://maps.app.goo.gl/1vFqNqd4k3cg4YkZ7)
- Rohtak reception **+91 89290 50783**. [Rohtak Maps listing](https://maps.app.goo.gl/uCSTYKPUdomewrEY8)
- Sonipat, Jind aur Bhiwani ke addresses screenshot se liye gaye hain aur site par provisional dikhte hain. Verified numbers, Maps links aur addresses add karke unki `open` value `true` karein jab reception in branches ke liye bookings lene lage.
- Clinic hours, fees aur other operational details ko reception se confirm karke add karein. Doctor name, role aur locations profile se check kiye gaye hain. [Dr. Priya Dahiya’s Pluro profile](https://pluro.in/doctors/dr-priya-dahiya)

Site ka content order user ke screenshots aur reference se inspired hai. Treatment descriptions ke liye ASRM patient education use ki gayi. [Reference site](https://www.drminalsingh.com/), [ASRM patient education](https://www.reproductivefacts.org/news-and-publications/fact-sheets-and-infographics/)

## Visual assets

Doctor ki photo supplied attachment se li gayi hai. Orange Jeevan Pluro mark supplied artwork se crop kiya gaya hai. Editorial photos built-in ImageGen se banaye gaye hain.

- `assets/images/parenthood.webp` aur `parenthood-small.webp`. Prompt brief: a contemporary Indian couple sharing a quiet smile while holding a newborn in a cream swaddle, authentic candid editorial photography, natural light, warm cream and olive tones, composition suited for a square crop.
- `assets/images/consultation.webp`. Prompt brief: a generic Indian couple and clinician in a contemporary consultation room, candid editorial photography with soft daylight and earthy tones, wide composition for a consultation section.
- `assets/images/embryology.webp`. Prompt brief: an Indian embryology professional in a lab coat and muted teal scrubs at a microscope, realistic equipment, natural window light, warm neutrals and sage, wide editorial composition.
- `assets/images/waiting-room.webp`. Prompt brief: a quiet contemporary clinic waiting area in North India with linen chairs, pale oak, warm terracotta and sage accents and daylight through an arched window, wide editorial composition.
- `assets/images/family-care.webp`. Prompt brief: North Indian parents holding a swaddled infant at home, placed to the right in a wide composition with soft rose and ivory details.
- `assets/images/clinic-visit.webp`. Prompt brief: an Indian clinician writing notes while speaking with a woman in a bright consultation room, muted rose and cream editorial style.
- `assets/images/microscope-detail.webp`. Prompt brief: a gloved hand adjusting a fertility laboratory microscope in soft violet and neutral light, photographed close up.
- `assets/images/fertility-study.webp`. Prompt brief: an Indian couple reviewing an appointment notebook at a sunlit oak table, with soft mauve and cream accents.
- `assets/images/pregnancy-care.webp`. Prompt brief: a pregnant Indian woman in an ivory knit dress seated near a sunlit window, photographed with soft rose details.
- `assets/images/wellbeing-food.webp`. Prompt brief: overhead editorial still life of dal, grains, spinach and citrus on a sunlit kitchen table.

Homepage par quick centre selection, conditions, doctor, treatments, first-visit information, illustrated gallery, branch review links, centres, booking form, health articles aur FAQ sections hain. Gallery mein generated clinic scenes ko illustration label diya gaya hai. Review links Delhi aur Rohtak ki Maps listings par le jaate hain.

DM Sans aur Playfair Display ke licenses `assets/fonts/` mein hain.
