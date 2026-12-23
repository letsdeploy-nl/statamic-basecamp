# Testimonial

A single testimonial card: avatar, name and role, optional star rating, the quote, and a "Continue reading" link or "Read more" toggle. Rendered by the testimonials section, from inline rows or from a testimonials collection.

## Usage

```antlers
{{ partial src="components/testimonial/testimonial" /}}
```

Takes no params; reads `name` (or `title`), `role`, `stars`, `content`, `avatar` and `url` from the current context — a row of the section's inline grid or a testimonials collection entry.

## Files

- `resources/views/components/testimonial/_testimonial.antlers.html` — `<article x-data="review" class="testimonial">` with a header (80×80 Glide avatar — or, without one, the initials of the first and last word of the name — name, role), the star row, the clamped content and a footer with the link or toggle.
- `resources/css/components/testimonial/testimonial.css` — BEM block `.testimonial` (`__header`, `__avatar`, `__meta`, `__name`, `__role`, `__stars`, `__star`, `__body`, `__content`, `__toggle`, `__footer`), modifiers `__content--clamped` (`line-clamp-5`) and `__avatar--initials` (accent-colored circle).
- `resources/fieldsets/components/testimonial.yaml` — fieldset `components.testimonial`: `role` (optional), `content` (required textarea), `stars` (optional, 1–5), `avatar` (one asset). The name is not in it. A site's own testimonials collection imports it in its blueprint.

## Notes

- One fieldset, two sources: the section's inline grid adds `name` and `url` around `import: components.testimonial`; collection entries use `title` and their own permalink as `url`. The template reads `{{ name ?? title }}` and `{{ url }}`, so both shapes render the same.
- Presence-driven: no `stars` means no star row (a recommendation rather than a review); the row has `role="img"` and a ":count out of 5 stars" label.
- With a `url` the footer shows a "Continue reading" outline button; without one it shows the "Read more" / "Read less" toggle, only when the text is actually clamped. The toggle carries `aria-expanded` and `aria-controls` (id via `x-id`).
- Star colour is the `rating` token.
- The strings are English source strings in `{{ trans }}`, translated through `lang/nl.json` ("Verder lezen", "Lees verder", "Lees minder", ":count van 5 sterren").

## Uses

- `review_clamp` — the `review` Alpine component (`expanded`, `isClamped`) behind the toggle.
- `core/button` — the "Continue reading" link renders through `core/button/button` (`variant="outline"`, `link_type="url"`).
