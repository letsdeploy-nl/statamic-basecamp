# Testimonials

A grid (1 / 2 / 3 columns at mobile / `md` / `lg`) of testimonial cards, authored by hand or pulled from a collection. A card with a star rating reads as a review; without one it is a plain recommendation.

## Usage

It ships in the page builder as the `testimonials` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors. To source from a collection, install the optional `testimonials` starter-kit module (a dated, routed `testimonials` collection at `/testimonials/{slug}`) or use any collection whose blueprint imports `components.testimonial`. The clamp toggle needs the `review_clamp` JS (imported from `resources/js/basecamp.js`, Alpine.js required).

## Fields

- `testimonials_source` — `inline` (default) or `collection`.
- `testimonials_collection` — the collection to list (one; required when source is `collection`).
- `testimonials_limit` — number of testimonials (collection only, min 1).
- `testimonials_items` — grid (stacked) of hand-authored testimonials (inline only), each with:
  - `name` (required);
  - the shared testimonial fields (`components.testimonial`): `role`, `content` (required), `stars` (optional, 1–5), `avatar`;
  - `url` — optional link (Antlers allowed); shows a "Verder lezen" button.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/testimonials/_testimonials.antlers.html` — wraps the body in `core/section/section`; renders either the collection (sorted `date:desc`) or the inline items, each through `components/testimonial/testimonial`.
- `resources/css/sections/testimonials/testimonials.css` — BEM block `.testimonials` (the grid); no modifiers. Card styling lives in the `testimonial` component.
- `resources/fieldsets/sections/testimonials.yaml` — the set fieldset (`import: sections.testimonials`).

## Notes

- The card reads `name ?? title` and `url`, so inline items and collection entries render through the same partial. A routed collection entry always has a `url`, so collection cards always show the "Verder lezen" link to the entry's detail page.
- The card is presence-driven: the star row only renders with `stars`; with a `url` the footer shows a "Verder lezen" link, otherwise a "Lees verder" / "Lees minder" clamp toggle that only appears when the text overflows.
- The Google `reviews` masonry is a different shape and a separate section.

## Uses

- `testimonial` — renders each card.
- `review_clamp` — the Alpine `review` component behind the clamp toggle.
