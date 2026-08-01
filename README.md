# Estatein — Custom WordPress Theme

A hand-coded WordPress theme built from the **Estatein** real-estate Figma template (dark theme). Created as a trial assessment for the Growmodo WordPress Developer position.

**Live demo:** _add your live URL here after deploying (see below)_
**Figma reference:** https://www.figma.com/community/file/1314076616839640516

> _Tip: after deploying, drop a homepage screenshot at `docs/screenshot-home.png` and it will render here._

---

## Highlights

- **100% custom theme** — no page builder. Semantic HTML, PHP, and vanilla JS.
- **Pixel-close to the Figma** — Urbanist type, `#703bf7` purple accent, dark surfaces, card motifs.
- **Custom Post Types** — `Property`, `Testimonial`, `FAQ` for easy client content management.
- **ACF-ready** — property fields (price, beds, baths, style, location, "featured") registered in PHP, so field groups are version-controlled. Degrades gracefully if ACF isn't installed.
- **Works out of the box** — ships with on-brand demo content so pages look complete before any data is added.
- **Fully responsive** — mobile-first CSS, accessible off-canvas navigation.
- **Accessible** — skip link, semantic landmarks, `aria` states, visible focus, `prefers-reduced-motion`.
- **Secure native contact form** — nonce (CSRF) + honeypot (spam), no plugin required.
- **Performance-minded** — deferred JS, lazy-loaded images, inline SVG icons (no icon font), font `preconnect`.

## Theme structure

```
estatein/
├── style.css                      # Theme header (metadata only)
├── functions.php                  # Setup, enqueue, menus, includes
├── header.php / footer.php        # Reusable header & footer
├── front-page.php                 # Homepage (hero, properties, testimonials, FAQ)
├── page.php / single.php          # Default page & post
├── archive-property.php           # Property listing
├── single-property.php            # Single property w/ specs sidebar
├── page-templates/
│   └── template-contact.php       # "Contact Page" template + form
├── template-parts/
│   ├── card-property.php          # Property card (real data)
│   ├── card-property-demo.php     # Property card (demo fallback)
│   └── page-hero.php              # Reusable inner-page hero
├── inc/
│   ├── post-types.php             # CPTs + taxonomy
│   ├── acf-fields.php             # ACF field groups (PHP) + safe get_field wrapper
│   ├── contact-form.php           # Secure form handler
│   └── template-helpers.php       # Icons, star ratings, demo content
├── assets/
│   ├── css/main.css               # All styles (design tokens → responsive)
│   └── js/main.js                 # Mobile nav + sticky header
├── 404.php / searchform.php
└── DOCUMENTATION.md               # Development write-up
```

## Installation

1. Copy the `estatein/` folder into `wp-content/themes/`.
2. In **Appearance → Themes**, activate **Estatein**.
3. (Recommended) Install **Advanced Custom Fields** to unlock property detail fields. The theme works without it.
4. **Settings → Reading →** set a static homepage (optional; `front-page.php` is used automatically).
5. **Appearance → Menus →** create a menu and assign it to *Primary* and *Footer* locations. A fallback menu shows until you do.
6. Create a page using the **"Contact Page"** template at slug `/contact/`.
7. **Settings → Permalinks →** click *Save* to flush rewrite rules so `/properties/` resolves.

## Adding content

- **Properties** → *Properties → Add New*. Fill title, description, featured image, and (with ACF) price/beds/baths/style. Toggle **"Show on homepage"** to feature it.
- **Testimonials / FAQs** → their own dashboard menus.
- Until you add real posts, the homepage/archive show curated **demo** cards automatically.

## Local development

No build step — plain CSS/JS. Any WordPress install works. To preview the templates without WordPress, a small stub harness is described in `DOCUMENTATION.md`.

## Deployment

See **DOCUMENTATION.md → Deployment** for step-by-step instructions using a free host (InstaWP / InfinityFree).

## License

Theme code: GPL-2.0-or-later. Figma design "Estatein" by Produce UI, licensed CC BY 4.0.
