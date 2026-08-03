# Components

Reusable partials. Each takes an argument array and renders markup — no globals, no side effects.

## Using one

```php
estatein_component( 'card/property-listing', array(
	'title'    => 'Seaside Serenity Villa',
	'category' => 'Coastal Escapes - Where Waves Beckon',
	'excerpt'  => 'Wake up to the soothing melody of waves',
	'price'    => '$1,250,000',
	'url'      => get_permalink(),
	'image'    => estatein_img( 'property-seaside-villa' ),
) );
```

`estatein_component()` wraps `get_template_part()` and passes the array through as `$args`.

## Writing one

Every component starts with a one-line header naming its purpose and arguments, then defaults each argument defensively:

```php
<?php
/** Achievement card (About: Our Achievements). Args: title, body. */

$title = isset( $args['title'] ) ? $args['title'] : '';
$body  = isset( $args['body'] ) ? $args['body'] : '';
?>
<article class="acard">
	<h3 class="acard__title"><?php echo esc_html( $title ); ?></h3>
	<p class="acard__body"><?php echo esc_html( $body ); ?></p>
</article>
```

Rules:

- **Default every argument.** A missing key must never produce a notice.
- **Escape at output** — `esc_html()`, `esc_attr()`, `esc_url()`.
- **BEM-ish class names**, one block per component (`.acard`, `.acard__title`).
- **No queries.** Components render what they're given; the page template does the querying.

## Directory

| Path | Purpose |
|------|---------|
| `button/button` | Buttons and links. `variant` (primary/outline), `modifiers` (sm/block), renders `<a>` when given a `url`, otherwise `<button>` |
| `card/property` | Property card from a real post, with bed/bath/style tags |
| `card/property-demo` | Same card from a demo array |
| `card/property-listing` | Archive variant with a category tag and "Read More" |
| `card/value` `card/achievement` `card/step` | About page cards |
| `card/team` | Team member with social badge |
| `card/client` | Client card with domain, category and quote |
| `card/service` `card/service-tile` `card/service-cta` | Services page |
| `card/contact-tile` | Contact tile; accepts either `label`+`url` or a `links` array |
| `card/faq-detail` | FAQ card with a Read More action |
| `card/office` | Office location with contact pills and directions |
| `card/post` | Blog post card |
| `form/contact` | Contact page form, three columns |
| `form/enquiry` | Properties page enquiry form |
| `form/inquire` | Property-specific enquiry, pre-filled |
| `gallery/mosaic` | "Explore Estatein's World" photo mosaic |
| `hero/home` `hero/page` | Homepage hero and inner-page band |
| `nav/carousel-nav` | Counter and arrows; drives a track, or renders real pagination links when given `prev_url`/`next_url` |
| `nav/filter-tabs` | Tab group that filters `[data-group]` items |
| `property/gallery` | Thumbnails, main images, dots and arrows |
| `property/pricing-group` | Pricing breakdown card |
| `search/property-search` | Search field and filter row |
| `section/heading` | Section heading with the sparkle motif |
| `testimonial/card` | Testimonial with star rating |
| `faq/item` | Accordion FAQ (`<details>`) |
