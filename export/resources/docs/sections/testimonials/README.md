# Testimonials

A grid (1 / 2 / 3 columns at mobile / `md` / `lg`) of testimonial cards, authored by hand or pulled from a collection. A card with a star rating reads as a review; without one it is a plain recommendation.

## Usage

It ships in the page builder as the `testimonials` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors. The kit ships no testimonials collection. To source from one, create a collection whose blueprint does `import: components.testimonial` next to a `title` (the name); a dated one sorts newest first.

## Fields

- `testimonials_source` — `inline` (default) or `collection`.
- `testimonials_collection` — the collection to list (one; required when source is `collection`).
- `testimonials_limit` — number of testimonials (collection only, min 1).
- `testimonials_items` — grid (stacked) of hand-authored testimonials (inline only), each with:
  - `name` (required);
  - the shared testimonial fields (`components.testimonial`): `role`, `content` (required), `stars` (optional, 1–5), `avatar`;
  - `url` — optional link (Antlers allowed); shows a "Continue reading" button.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/testimonials/_testimonials.antlers.html` — wraps the body in `core/section/section`; renders either the collection (sorted `date:desc`) or the inline items, each through `components/testimonial/testimonial`.
- `resources/css/sections/testimonials/testimonials.css` — BEM block `.testimonials` (the grid); no modifiers. Card styling lives in the `testimonial` component.
- `resources/fieldsets/sections/testimonials.yaml` — the set fieldset (`import: sections.testimonials`).

## Notes

- The card reads `name ?? title` and `url`, so inline items and collection entries render through the same partial. An entry of a routed collection has a `url`, so its card shows the "Continue reading" link to the entry's page; entries of an unrouted collection get the clamp toggle instead.
- The card is presence-driven: the star row only renders with `stars`; with a `url` the footer shows a "Continue reading" link, otherwise a "Read more" / "Read less" clamp toggle that only appears when the text overflows. The strings are translated through `lang/nl.json`.
- The Google `reviews` masonry is a different shape and a separate section.

## Uses

- `testimonial` — renders each card.
- `review_clamp` — the Alpine `review` component behind the clamp toggle.
