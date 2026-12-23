# Testimonial

A single testimonial card: avatar, name and role, optional star rating, the quote, and a "Verder lezen" link or "Lees verder" toggle. Rendered by the testimonials section, from inline rows or from a testimonials collection.

## Usage

```antlers
{{ partial src="components/testimonial/testimonial" /}}
```

Takes no params; reads `name` (or `title`), `role`, `stars`, `content`, `avatar` and `url` from the current context — a row of the section's inline grid or a testimonials collection entry.

## Files

- `resources/views/components/testimonial/_testimonial.antlers.html` — `<article x-data="review" class="testimonial">` with a header (80×80 Glide avatar — or, without one, the initials of the first and last word of the name — name, role), the star row, the clamped content and a footer with the link or toggle.
- `resources/css/components/testimonial/testimonial.css` — BEM block `.testimonial` (`__header`, `__avatar`, `__meta`, `__name`, `__role`, `__stars`, `__star`, `__body`, `__content`, `__toggle`, `__footer`), modifiers `__content--clamped` (`line-clamp-5`) and `__avatar--initials` (accent-colored circle).
- `resources/fieldsets/components/testimonial.yaml` — fieldset `components.testimonial`: `role` (optional), `content` (required textarea), `stars` (optional, 1–5), `avatar` (one asset). The name is not in it.
- `resources/blueprints/collections/testimonials/testimonial.yaml` — the testimonials collection blueprint (optional `testimonials` starter-kit module): `title` as the name, `import: components.testimonial`, and the page builder for a detail page.

## Notes

- One fieldset, two sources: the section's inline grid adds `name` and `url` around `import: components.testimonial`; collection entries use `title` and their own permalink as `url`. The template reads `{{ name ?? title }}` and `{{ url }}`, so both shapes render the same.
- Presence-driven: no `stars` means no star row (a recommendation rather than a review); the row has `role="img"` and an "N van 5 sterren" label.
- With a `url` the footer shows a "Verder lezen" outline button; without one it shows the "Lees verder" / "Lees minder" toggle, only when the text is actually clamped. The toggle carries `aria-expanded` and `aria-controls` (id via `x-id`).
- Star colour is the `rating` token.

## Uses

- `review_clamp` — the `review` Alpine component (`expanded`, `isClamped`) behind the toggle.
- `core/button` — the "Verder lezen" link reuses the `.button .button--variant-outline` classes.
