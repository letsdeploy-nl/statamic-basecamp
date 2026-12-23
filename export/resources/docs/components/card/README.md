# Card

A single card: image or icon, title, excerpt and a call to action, optionally linked as a whole (via a stretched title link). Used by the cards section grid.

## Usage

```antlers
{{ partial src="components/card/card" :variant="cards_variant" /}}
{{ partial src="components/card/card" variant="cover" /}}
```

Reads `title`, `date`, `excerpt`, `content`, `featured_image`, `icon`, `url`, `buttons` and `card_meta` from the current context (an entry or a custom card row). `variant` is `default` (when omitted) or `cover`. `link_label` replaces the default "View" next to the arrow on linked default cards. Pass `rich="true"` when `content` is a plain Bard field (custom card rows) to render it with formatting on unlinked cards.

## Files

- `resources/views/components/card/_card.antlers.html` — only dispatches to `variants/{variant}` (default `default`). It renders no wrapper: each variant owns its root `<div class="card card--variant-{name}">`, adding `card--linked group` when there is a `url`.
- `resources/views/components/card/variants/_default.antlers.html` — image (only when there is no `icon`), icon chip, date (only for entries of a dated collection), title, `excerpt` (or a shortened `content`, or the formatted `content` when unlinked and `rich`), `buttons` when unlinked, and a footer pinned to the bottom of the card with `card_meta` on the left and the arrow CTA on the right (`link_label`, or the translated "View").
- `resources/views/components/card/variants/_cover.antlers.html` — the image fills the card (behind the body via `-z-10`), the date (dated entries only) and title overlay the bottom on a scrim in a `__heading` wrapper, and the CTA is a circular chevron. No icon or excerpt.
- `resources/css/components/card/card.css` — BEM block `.card` (`__media`, `__image`, `__body`, `__icon`, `__date`, `__heading`, `__title`, `__link`, `__excerpt`, `__excerpt--full`, `__content`, `__actions`, `__footer`, `__meta`, `__cta`, `__cta-icon`), modifiers `--linked` (hover background, image zoom via `group`) and `--variant-cover` (4/5 frame, a gradient scrim in `--color-overlay` with `--color-overlay-foreground` text).

## Notes

- The image renders through `{{ responsive:featured_image class="card__image" :alt="title" loading="lazy" }}` (spatie/statamic-responsive-images), so cards get a `<picture>` with a `srcset` instead of the full-size asset. `.card__image` is absolutely positioned (`absolute inset-0`) inside `.card__media`, which sets the frame (a square; the whole card on `cover`), so the image fills it whatever markup the tag wraps around the `<img>`.
- The excerpt runs `content | bard_text | strip_tags`: a Bard `content` with sets augments to an array that `strip_tags` alone chokes on. Linked cards truncate it to 120 characters (and `line-clamp-3`); unlinked cards show it in full (formatted with `rich`).
- The image `alt` is the card title.
- The date is a `<time>` printed with `iso_format('L')`, the site locale's short date (`datetime` in `Y-m-d`). The title uses `font-heading` (the `--font-weight-heading` token).
- **`card_meta`** is a hook for collection-specific details (a price, a duration, a reading time) without a new variant: either a plain field with that handle on the collection's blueprint, or a computed value in a service provider, e.g. `Collection::computed('treatments', 'card_meta', fn ($entry) => '€'.number_format($entry->price, 2, ',', '.'))`. Default cards show it in the footer; the kit itself never sets it.
- **Stretched link:** a linked card stays a `<div>`; its title is the only `<a>` (`.card__link`), whose `::after` covers the card (the card is `relative isolate`). Screen readers announce just the title, buttons can sit inside a linked card without nesting links (`.card__actions` is `relative z-10`), and keyboard focus draws a ring around the whole card. Keep `.card__body` unpositioned, or the overlay shrinks to the body: cover puts its image behind with `-z-10` instead.
- `default` cards still only show `buttons` when unlinked; a linked default card has the arrow CTA instead (decorative, `aria-hidden`). Its text is the `link_label` param, or "View" when empty: an English source string translated through `lang/nl.json` ("Bekijk").
- One file per variant: add a variant by adding `variants/_{name}.antlers.html` plus `.card--variant-{name}` rules, never by branching inside one template.
- The cover body sets `--color-ring: var(--color-ring-on-surface)`, so the focus ring follows the overlay text colour instead of vanishing against the image.
- The CTA arrow is an inline svg; it is decorative (`aria-hidden`), the title link carries the name.
