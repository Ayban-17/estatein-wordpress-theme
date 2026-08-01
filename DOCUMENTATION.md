# Estatein Theme — Development Documentation

**Assessment:** WordPress Developer trial (Growmodo)
**Design:** Estatein real-estate template (dark), Figma Community — Produce UI
**Deliverable:** custom, hand-coded WordPress theme

---

## 1. Approach & scope

The brief is an explicit 4-hour **stress test** — the goal is to demonstrate quality and good engineering judgment, not to ship every page of the template. I therefore prioritised depth over breadth:

1. A solid, reusable **theme architecture** (the part that's expensive to get wrong).
2. A **pixel-close homepage** — the highest-signal page — with every major section from the design: hero + stats, featured properties, testimonials, FAQ, CTA band, and footer.
3. **Real WordPress plumbing** a client would actually use: a `Property` custom post type, ACF fields, an archive and single-property template, and a working contact form.
4. Supporting pages (Contact, Properties archive/single, blog, 404) so navigation is complete.

Given more time, the remaining inner pages (About, Services, Property detail gallery) reuse the same components and design tokens already built — they're template-and-content work, not new architecture.

## 2. Why a custom theme (not a builder)

The brief asks for a custom theme using HTML/CSS/PHP and WordPress best practices, so no Elementor/Divi. Everything is hand-coded:

- Templates follow the **WordPress template hierarchy** (`front-page.php`, `archive-{cpt}.php`, `single-{cpt}.php`, `page-templates/`, etc.).
- Styles and scripts are **properly enqueued** (`wp_enqueue_style/script`) and versioned — never hard-coded in the header.
- All dynamic output is **escaped** (`esc_html`, `esc_url`, `esc_attr`) and all input **sanitised**; the contact form uses a **nonce** and a **honeypot**.
- Text is **translation-ready** (`__()`, `esc_html_e()`, text domain `estatein`).

## 3. Design fidelity

Design tokens were lifted from the Figma into CSS custom properties in `assets/css/main.css`:

| Token | Value |
|-------|-------|
| Background | `#141414` |
| Surface / cards | `#191919` on `#262626` borders |
| Primary purple | `#703bf7` |
| Muted text | `#999999` |
| Typeface | Urbanist (400–800) |

The card corner-radii, pill tags, star ratings, gradient hero panels, and the purple radial glow all mirror the source. Icons are **inline SVG** (via `estatein_icon()`) so they inherit `currentColor` and add zero HTTP requests.

## 4. Content management (client-friendly)

Three custom post types give a non-technical client a clean editing experience:

- **Property** — with a `Property Type` taxonomy and ACF fields (price, bedrooms, bathrooms, style, location, *Show on homepage*).
- **Testimonial** — body, rating (1–5), client role.
- **FAQ** — question (title) + answer (editor).

ACF field groups are registered **in PHP** (`inc/acf-fields.php`) so they ship with the theme and stay in version control — no manual admin re-creation on each environment. A safe `estatein_field()` wrapper means the theme still renders if ACF is absent.

The homepage queries featured properties first (`is_featured` meta), then falls back to the latest properties, then to **built-in demo data** — so it never looks empty for a reviewer.

## 5. Responsiveness

Mobile-first CSS with three breakpoints (`640 / 768 / 992px`). Grids collapse 3 → 2 → 1 columns; the primary nav becomes an accessible off-canvas drawer (focus-trap-friendly, closes on `Esc`, link tap, or backdrop click). Verified at 375px, 768px, and 1280px.

## 6. Accessibility

- Skip-to-content link, semantic `header/main/footer/nav` landmarks.
- `aria-expanded` on the menu toggle, `aria-label`s on icon-only controls, `role="img"` + label on star ratings.
- Visible `:focus-visible` outlines; honeypot field is `aria-hidden`.
- `prefers-reduced-motion` disables transitions/animations.
- Colour choices keep body text at/above WCAG AA on the dark surfaces.

## 7. Performance & SEO

- `add_theme_support('title-tag')` + per-page excerpts for meta context; descriptive `alt` on images.
- JavaScript enqueued in the **footer**; images use `loading="lazy"`; icons are inline SVG (no icon font).
- Google Fonts `preconnect` resource hint; a single, cache-busted CSS file.
- Custom image sizes (`estatein_property`, `estatein_property_wide`) avoid shipping oversized media.
- Recommended production add-ons (documented, not bundled): a caching plugin and an SEO plugin (Rank Math / Yoast) — the theme's clean markup is ready for them.

## 8. Testing

- **PHP:** every template passes `php -l` (lint) with zero errors.
- **Visual:** templates rendered through a lightweight stub harness (stubs WordPress functions, then includes the real `header.php` / `front-page.php` / `footer.php`) and screenshotted at desktop and mobile widths to confirm fidelity before deployment.
- **Cross-browser:** layout uses well-supported Flexbox/Grid; tested rendering logic in Chromium. Recommended manual pass in Firefox/Safari/Edge on deploy.

## 9. Deployment (live URL)

The brief requires a live, publicly accessible URL (no local setups). Two free paths:

**Option A — InstaWP (fastest):**
1. Create a free site at instawp.com (gives an instant public WordPress URL).
2. In the site's dashboard, upload `estatein/` to `wp-content/themes/` (file manager) or connect the GitHub repo.
3. Activate the theme, install ACF, add a menu + a Contact page, and flush permalinks.

**Option B — InfinityFree:**
1. Create a free hosting account + subdomain; install WordPress from the control panel (Softaculous).
2. Upload the theme folder via the File Manager or FTP to `wp-content/themes/estatein`.
3. Activate and configure as in the README.

After deploying, add the live URL to the top of `README.md` and to the assessment submission box, alongside the GitHub repo link and this document.

## 10. What I'd do next (with more time)

- Build out About, Services and a filterable Properties search (taxonomy + query args).
- Add a property image **gallery** (ACF gallery field) and map embed on single properties.
- Wire the newsletter form to a provider and add server-side + JS validation messaging.
- Add automated checks (PHPCS with the WordPress ruleset) in CI.
