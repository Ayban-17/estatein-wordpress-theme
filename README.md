# Estatein — Custom WordPress Theme

A hand-coded WordPress theme built from the **Estatein** real-estate Figma template (dark theme). No page builder, no starter theme — every template, component and style is written from scratch.

**Live site:** http://estatein-growmodo.wuaze.com
**Figma source:** [Estatein — Produce UI](https://www.figma.com/community/file/1314076616839640516)

---

## Contents

- [What's built](#whats-built)
- [Quick start](#quick-start)
- [Architecture](#architecture)
- [Components](#components)
- [Content management](#content-management)
- [Extending the theme](#extending-the-theme)
- [Accessibility](#accessibility)
- [Performance](#performance)
- [Security](#security)
- [Browser support](#browser-support)

---

## What's built

All six Figma pages, matched at desktop and mobile:

| Page | URL | Template |
|------|-----|----------|
| Home | `/` | [`pages/home.php`](estatein/pages/home.php) |
| About Us | `/about/` | [`pages/about.php`](estatein/pages/about.php) |
| Properties | `/properties/` | [`pages/properties.php`](estatein/pages/properties.php) |
| Property Details | `/properties/{slug}/` | [`pages/property.php`](estatein/pages/property.php) |
| Services | `/services/` | [`pages/services.php`](estatein/pages/services.php) |
| Contact | `/contact/` | [`pages/contact.php`](estatein/pages/contact.php) |

Plus blog index, single post, generic page, 404 and search.

**Interactive, not decorative:** the card carousels and the property gallery genuinely work, the office-location filter tabs filter, the mobile nav opens, forms validate and send, and the Properties archive uses real WordPress pagination.

---

## Quick start

### Install

1. Copy `estatein/` into `wp-content/themes/`.
2. **Appearance → Themes → Activate Estatein.**

That's it. On activation the theme provisions itself — see [First-run setup](#first-run-setup).

3. *(Recommended)* Install **Advanced Custom Fields** to unlock the property detail fields. The theme works without it.

### First-run setup

[`inc/setup-pages.php`](estatein/inc/setup-pages.php) runs once on activation and:

- Creates **Home, About Us, Services, Contact, Blog, Terms & Conditions, Privacy Policy**
- Assigns each page its template
- Sets Home as the static front page and Blog as the posts page
- Builds a **Primary Menu** and assigns it to the nav location
- Flushes rewrite rules so `/properties/` resolves

It never overwrites existing content — every step checks first. Re-activating is safe and idempotent.

> **Permalinks must be "Post name."** Go to **Settings → Permalinks**, choose *Post name*, and Save. On a plain-permalink site every pretty URL 404s.

### Adding content

| What | Where |
|------|-------|
| Property listings | **Properties → Add New** — title, description, featured image, and (with ACF) price, beds, baths, style, location. Toggle *Show on homepage* to feature it. |
| Testimonials | **Testimonials → Add New** — with rating and client role |
| FAQs | **FAQs → Add New** |
| Team members | **Team → Add New** — photo via featured image |

Until you add real posts, every section falls back to on-brand demo content, so the site never looks broken.

---

## Architecture

```
estatein/
├── functions.php              Setup, enqueue, includes
├── style.css                  Theme header only (styles live in assets/css)
│
├── layouts/                   Site chrome
│   ├── header.php             Announcement bar, logo, nav
│   └── footer.php             CTA band, footer nav, social
│
├── pages/                     One file per page type
│   ├── home.php  about.php  properties.php  property.php
│   ├── services.php  contact.php  blog.php  post.php  page.php  404.php
│
├── components/                Reusable, argument-driven partials
│   ├── button/  card/  form/  gallery/  hero/  nav/  property/  search/
│   ├── section/  testimonial/  faq/
│
├── inc/                       Logic, no markup
│   ├── post-types.php         Property, Testimonial, FAQ, Team CPTs
│   ├── acf-fields.php         Field groups registered in PHP
│   ├── setup-pages.php        First-run provisioning
│   ├── contact-form.php       Contact handler
│   ├── enquiry-form.php       Property enquiry handler
│   ├── template-helpers.php   Icons, URLs, images, demo content
│   └── content-*.php          Page content, filterable
│
└── assets/
    ├── css/main.css           All styles, design tokens first
    ├── js/main.js             Vanilla JS, no dependencies
    └── images/                19 assets exported from the Figma source
```

**Why the root files are thin.** WordPress requires `index.php`, `single.php`, `archive-property.php` etc. at the theme root. Each is a one-line delegate:

```php
<?php
/** Template hierarchy entry point — delegates to pages/property.php. */
get_template_part( 'pages/property' );
```

This keeps the template hierarchy satisfied while the real work lives in a readable `pages/` directory.

---

## Components

Every component takes an argument array and renders markup — no global state.

```php
estatein_component( 'card/property-listing', array(
    'title'    => 'Seaside Serenity Villa',
    'category' => 'Coastal Escapes',
    'price'    => '$1,250,000',
) );
```

`estatein_component()` is a thin wrapper over `get_template_part()` that passes `$args` through.

| Group | Components |
|-------|-----------|
| `button/` | `button` — variants, modifiers, renders `<a>` or `<button>` |
| `card/` | `property`, `property-listing`, `property-demo`, `value`, `achievement`, `step`, `team`, `client`, `service`, `service-tile`, `service-cta`, `contact-tile`, `faq-detail`, `office` |
| `form/` | `contact`, `enquiry`, `inquire` |
| `hero/` | `home`, `page` |
| `nav/` | `carousel-nav`, `filter-tabs` |
| `property/` | `gallery`, `pricing-group` |
| `gallery/` | `mosaic` |
| `section/` | `heading` — the sparkle motif |

---

## Content management

### Custom post types

Registered in [`inc/post-types.php`](estatein/inc/post-types.php):

- **Property** — with a `property_type` taxonomy; archive at `/properties/`
- **Testimonial**, **FAQ**, **Team Member**

### ACF fields

Registered **in PHP** ([`inc/acf-fields.php`](estatein/inc/acf-fields.php)) so field groups are version-controlled and travel with the theme — no manual admin re-creation per environment.

`estatein_field()` wraps `get_field()` and returns a default when ACF is inactive, so the theme degrades gracefully.

---

## Extending the theme

Page content lives in filterable functions rather than hardcoded markup:

```php
// Replace the About page team with your own
add_filter( 'estatein_team', function () {
    return array(
        array( 'name' => 'Jane Doe', 'role' => 'Founder', 'image' => '...' ),
    );
} );

// Wire up real social profiles
add_filter( 'estatein_social_links', function ( $links ) {
    $links['facebook']['url'] = 'https://facebook.com/yourpage';
    return $links;
} );
```

Available filters: `estatein_values`, `estatein_achievements`, `estatein_steps`, `estatein_team`, `estatein_clients`, `estatein_service_tiles`, `estatein_selling_services`, `estatein_management_services`, `estatein_investment_services`, `estatein_contact_tiles`, `estatein_offices`, `estatein_inquiry_types`, `estatein_referral_sources`, `estatein_social_links`, `estatein_property_features`, `estatein_property_pricing`, `estatein_property_faqs`.

### Linking between pages

Use `estatein_url()` rather than hardcoding paths — links then survive slug changes:

```php
estatein_url( 'about' );                    // /about/
estatein_url( 'services', 'property-management' );  // /services/#property-management
estatein_url( 'properties' );               // the Property archive
```

---

## Accessibility

- Skip-to-content link; semantic `header` / `main` / `footer` / `nav` landmarks
- `aria-expanded` on the nav toggle, `aria-current="page"` on the active item
- `aria-selected` on filter tabs, `role="img"` + label on star ratings
- Visible `:focus-visible` outlines throughout
- `prefers-reduced-motion` disables transitions and the rotating hero badge
- Carousels scroll natively, so they work by keyboard and touch without JS
- Body copy meets WCAG AA against the dark surfaces

## Performance

- Single CSS file, version-cached; JS deferred to the footer
- Images: 19 design assets at **1.6 MB total** — cutouts as PNG, photographs as JPEG q82
- `loading="lazy"` below the fold, `fetchpriority="high"` on the hero
- Icons are **inline SVG** — no icon font, no extra requests, inherit `currentColor`
- Custom image sizes so WordPress never serves oversized media
- `preconnect` to the Google Fonts CDN

## Security

- Every output escaped at the point of echo (`esc_html`, `esc_attr`, `esc_url`)
- Every input sanitised (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`)
- All three forms are **nonce-protected** and carry a **honeypot** field
- Consent checkbox required before submission
- `ABSPATH` guard on every `inc/` file

## Browser support

Modern evergreen browsers. Uses CSS Grid, custom properties, `scroll-snap`, `aspect-ratio` and `overflow: clip` (with an `overflow: hidden` fallback).

---

## Development

No build step — plain CSS and vanilla JS, edit and refresh.

```bash
# Lint every PHP file
find estatein -name "*.php" -print0 | xargs -0 -n1 php -l

# Check the JS
node --check estatein/assets/js/main.js
```

See [DOCUMENTATION.md](DOCUMENTATION.md) for the development process, decisions and trade-offs.

## License

Theme code: GPL-2.0-or-later. The "Estatein" design and its imagery are by Produce UI, licensed CC BY 4.0.
