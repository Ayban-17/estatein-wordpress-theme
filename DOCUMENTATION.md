# Development Documentation

**Assessment:** WordPress Developer trial — Growmodo
**Design:** [Estatein](https://www.figma.com/community/file/1314076616839640516) real-estate template (dark), Produce UI
**Live:** http://estatein-growmodo.wuaze.com

---

## 1. Approach

The brief is an explicit 4-hour stress test that says outright it's unlikely anyone finishes. So the question isn't "how much can I cover" but "what does good work look like under a constraint" — and the answer, for a theme, is architecture first.

I built in this order:

1. **A component architecture** — the expensive thing to get wrong, and the thing every page then reuses.
2. **The homepage**, as the highest-signal page.
3. **Real WordPress plumbing** — custom post types, ACF, working forms — rather than static markup that only looks right.
4. **The remaining five pages**, which by then were mostly composition.
5. **Deployment**, then a pass over interaction and link correctness.

All six Figma pages are built. That went beyond the expected scope, but only because the component layer made pages 3–6 cheap.

## 2. Why a custom theme

The brief asks for a custom theme in HTML/CSS/PHP, so no Elementor or Divi, and no starter theme either — Underscores would have brought scaffolding I'd have spent as long deleting as writing.

Everything follows WordPress conventions:

- Templates follow the **template hierarchy** — `front-page.php`, `archive-property.php`, `single-property.php`, page templates
- Assets are **properly enqueued** with dependencies and versions, never hardcoded into the header
- All output **escaped**, all input **sanitised**, all forms **nonce-protected**
- Strings are **translation-ready** under the `estatein` text domain

### The directory structure

The one deliberate deviation is that root templates are one-line delegates:

```php
<?php
/** Template hierarchy entry point — delegates to pages/property.php. */
get_template_part( 'pages/property' );
```

WordPress demands specific filenames at the theme root. Rather than let that dictate a flat directory of a dozen cryptic files, each root file delegates into `pages/`, and the real work is organised as `layouts/`, `pages/`, `components/`, `inc/`. The hierarchy is satisfied; the codebase stays navigable.

## 3. Design fidelity

Design tokens were lifted from Figma into CSS custom properties:

| Token | Value |
|-------|-------|
| Background | `#141414` |
| Surface | `#191919` on `#262626` borders |
| Primary | `#703bf7` |
| Star rating | `#ffe500` |
| Muted text | `#999999` |
| Typeface | Urbanist 400–800 |

**Getting the assets out proved to be the interesting problem.** Figma renders to a WebGL canvas — the design isn't in the DOM, and the export UI can't be driven by automation. Two different techniques were needed:

- **Photographs** — Figma fetches them from a signed S3 CDN. I captured the image hashes from the network layer, re-requested signed URLs, and pulled 19 assets down. Converted to JPEG q82 except the two genuine cutouts, taking the set from 6.6 MB to **1.6 MB**.
- **The logo** — a vector, so it never appeared in the raster set. I'd shipped a hand-drawn diamond as a placeholder and it survived several reviews before being caught. Extracted properly by hooking `URL.createObjectURL` to intercept Figma's SVG export blob.

That second one is worth stating plainly: a placeholder I'd introduced early went unverified for a long time because it *looked* plausible. Visual similarity isn't verification.

## 4. Content management

Four custom post types give a non-technical client a clean editing surface: **Property** (with a `property_type` taxonomy), **Testimonial**, **FAQ**, **Team Member**.

ACF field groups are registered **in PHP**, not clicked together in the admin. They're version-controlled, they travel with the theme, and there's no manual re-creation per environment. `estatein_field()` wraps `get_field()` with a default so the theme degrades gracefully when ACF is absent.

Every section falls back to on-brand demo content when no posts exist, so a fresh install never looks broken — and a reviewer sees the design immediately.

Page copy lives in **filterable functions** rather than hardcoded markup, so a developer can override any section without touching a template.

## 5. Interaction

Everything visible is functional:

- **Card carousels** are native scroll-snap tracks. Touch swipe and trackpad scrolling work *with JavaScript disabled*; the arrows are progressive enhancement on top, and the counter tracks real scroll position.
- **Property gallery** — thumbnails, dots and arrows all drive the main images, with wraparound.
- **Office filter tabs** filter by category.
- **Properties archive** uses **real WordPress pagination** (`<a rel="prev/next">` to `?paged=N`) rather than a JS carousel — it works without JS and search engines can crawl it.

Where there's genuinely nothing to navigate, controls hide rather than sit there dead.

## 6. Responsiveness

Mobile-first, three breakpoints (640 / 768 / 992px). Verified at 375, 768 and 1280px against the Figma's own mobile frames — which caught several things desktop review had missed: the hero image leads on mobile, stats go 2-up with the third spanning, the gallery shows one main image with thumbnails below, and the carousel counter sits between the arrows instead of beside them.

## 7. Accessibility

Skip link and semantic landmarks; `aria-expanded` on the nav toggle, `aria-current` on the active page, `aria-selected` on tabs; visible focus rings; `prefers-reduced-motion` disables transitions and the rotating hero badge. Carousels are natively scrollable, so they're keyboard- and touch-operable regardless of JS.

## 8. Performance

One versioned CSS file; JS deferred to the footer. Icons are inline SVG — no icon font, no extra requests, and they inherit `currentColor`. Images are lazy-loaded below the fold with `fetchpriority="high"` on the hero. Custom image sizes prevent oversized media.

## 9. Testing

- **PHP** — all 63 files pass `php -l`
- **JS** — passes `node --check`
- **Rendering** — I built a stub harness that mocks the WordPress API and renders the real templates to static HTML, so every page could be screenshotted and diffed against the Figma before deploying. All 10 templates render with zero warnings.
- **Interaction** — carousels, gallery, tabs and link integrity were verified by driving them in a browser and asserting state, not by eye.
- **Links** — the live homepage carries **56 theme links, 0 dead, 0 malformed.**

### Bugs this testing caught

Worth listing, because several were invisible to visual review:

| Bug | Consequence |
|-----|-------------|
| `overflow-x: hidden` on `body` | Made body the scroll container, breaking `window.scrollTo` and risking sticky/vh quirks. Fixed with `overflow-x: clip`. |
| Carousel `order` rules unscoped | Leaked into the property gallery, mis-ordering its controls. |
| Page count from `scrollWidth` | Inter-card gaps rounded up a phantom page — "01 of 07" for six items. |
| `.grid--3` fighting the track | Cards compressed instead of paging. |
| Footer CTA mislabelled | "Explore Properties" linked to `/contact/`. |
| 18 `href="#"` in the footer | Every footer column link was dead. |
| `/terms/`, `/privacy/` never created | Linked from the footer and every consent checkbox; both 404'd. |
| `has_archive => true` | Put the property archive at `/property/`, so links rendered as `?post_type=property`. |
| Placeholder logo | A hand-drawn diamond shipped as the brand mark. |

## 10. Deployment

Hosted on InfinityFree at **http://estatein-growmodo.wuaze.com**. WordPress installed via Softaculous; theme uploaded and extracted through the file manager; permalinks set to **Post name**; caches purged after each deploy.

Two deployment-specific fixes were needed that never appear in local development:

- **Permalinks defaulted to Plain**, so every pretty URL 404'd until switched to Post name.
- **The nav menu item had the ugly archive URL baked in**, because the menu was created during first activation before the rewrite rules existed. Menu item URLs are stored, not computed.

## 11. Trade-offs and what I'd do next

**Conscious trade-offs**

- **Demo content ships with the theme.** It makes a fresh install look complete, which matters for review, but a production build would move it behind a one-click importer.
- **Filterable content functions instead of an options page.** Faster to build and developer-friendly, but a client can't edit page copy without code. An ACF options page is the natural next step.
- **Carousels are per-page, not infinite.** They scroll what's rendered rather than lazy-loading more.

**Next steps**

- Property search filters currently submit as GET params but don't yet constrain the query — wiring them to `pre_get_posts` is the obvious completion
- Property image galleries via an ACF gallery field, replacing the bundled fallbacks
- An options page for contact details and social profiles
- PHPCS with the WordPress ruleset in CI
- HTTPS — InfinityFree offers free SSL, worth enabling before this is anything but a demo

**Known limitations**

- The photographs are stock imagery from a CC BY 4.0 community template. Fine for an assessment; a real client site needs licensed images.
- Social profile links render as non-interactive placeholders until real URLs are supplied via `estatein_social_links`.
