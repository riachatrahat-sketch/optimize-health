# Optimize Health Clinic – WordPress Theme

Built by **Business Partner** · https://businesspartner.live/

## Install (5 minutes)

1. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → choose `optimize-health.zip` → **Install** → **Activate**.
2. That's it. On activation the theme automatically:
   - creates all 16 pages (Home, About Us, Services, 7 service pages, At-Home Testing, Optimize DNA / PGx / Sexual Health, Book Appointment, Confirm Your Order),
   - sets "Home" as the homepage,
   - switches permalinks to `/page-name/`.
   Existing pages with the same slug are never overwritten.
3. The clinic logo is already inside the theme (`assets/images/logo.png`). To change it later: **Appearance → Customize → Site Identity → Logo**.
4. **Appearance → Customize → Clinic Settings**: check phone, email, address, hours, social links, and the email address that receives form submissions.
5. **Appearance → Customize → Test Kits**: Stripe links, prices and YouTube video ID for each kit.
6. Install an SMTP plugin (e.g. **WP Mail SMTP**) so form emails are delivered reliably.
7. In **Stripe → Payment Links → each link → After payment**, set the redirect to
   `https://optimizehealthclinic.com/order-confirmation/?kit=optimize-dna` (use `optimize-pgx` / `optimize-sti` for the other kits).

## Where things are

| What | Where |
|---|---|
| All page text, images, service & kit content | `inc/content.php` |
| Phone, email, hours, socials, form email | Customize → Clinic Settings |
| Kit prices, Stripe links, videos | Customize → Test Kits |
| Header (Home, Services, Order Now) | `header.php` + `ohc_header_menu()` in `inc/setup.php` |
| Footer "Our Services" links | `ohc_footer_menu()` in `inc/setup.php` |
| Form submissions | Admin sidebar → **Form Submissions** (also emailed) |
| Styles | `assets/css/main.css` |
| Scripts | `assets/js/main.js` |
| Old-URL redirects | `inc/redirects.php` |

Any other page you create in WordPress (e.g. Privacy Policy, Terms of Service) uses the normal editor and gets the same header and footer.
The footer shows "Privacy Policy" once a privacy page is published (Settings → Privacy) and "Terms of Service" once a page with slug `terms-of-service` exists.

## Old URLs (301 redirects – automatic)

- `/custom-page?url=appointment` → `/appointment/` (works for every old `custom-page?url=…` link)
- `/custom-page?url=advance-diagnostic-laboratory` → `/advanced-diagnostic-laboratory/`
- `/custom-page?url=nutrigenomics` → `/optimize-dna/` (old Nutrigenomics kit retired)
- `/services-2/`, `/service-details…/`, `/contact/` (older site) → new pages

## Still loading from other websites (move to Media Library when possible)

Service/about/home photos load from `image2url.com`, `lovable.app` and `unsplash.com`.
Upload them to Media Library and replace the URLs in `inc/content.php`. The three kit photos are already inside the theme (`assets/images/`).
