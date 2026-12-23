# Card

A single card: image or icon, title, excerpt and a call to action, optionally linked as a whole (via a stretched title link). Used by the cards section grid and the related-articles list under an article.

## Usage

```antlers
{{ partial src="components/card/card" :variant="cards_variant" /}}
{{ partial src="components/card/card" variant="cover" /}}
```

Reads `title`, `date`, `excerpt`, `content`, `featured_image`, `icon`, `url`, `buttons` and `card_meta` from the current context (an entry or a custom card row). `variant` is `default` (when omitted), `cover` or `location`. Pass `rich="true"` when `content` is a plain Bard field (custom card rows) to render it with formatting on unlinked cards.

## Files

- `resources/views/components/card/_card.antlers.html` — only dispatches to `variants/{variant}` (default `default`). It renders no wrapper: each variant owns its root `<div class="card card--variant-{name}">`, adding `card--linked group` when there is a `url`.
- `resources/views/components/card/variants/_default.antlers.html` — image (only when there is no `icon`), icon chip, date (only for entries of a dated collection, such as articles), title, `excerpt` (or a shortened `content`, or the formatted `content` when unlinked and `rich`), `buttons` when unlinked, and a footer pinned to the bottom of the card with `card_meta` on the left and the "Bekijk" arrow CTA on the right.
- `resources/views/components/card/variants/_cover.antlers.html` — the image fills the card (behind the body via `-z-10`), the date (dated entries only) and title overlay the bottom on a scrim in a `__heading` wrapper, and the CTA is a circular chevron. No icon or excerpt.
- `resources/views/components/card/variants/_location.antlers.html` — for Locations entries: the image fills the card and the title, address (`components/contact/address`), `note`, team line (`team_label`, default "Team", then the names joined with commas and "&") and the `cta` button sit on a scrim at the bottom. The card itself is never linked: it already offers several actions, so when the Locations collection has a route an outline "Bekijk vestiging" button to the location's page sits next to the `cta`.
- `resources/css/components/card/card.css` — BEM block `.card` (`__media`, `__image`, `__body`, `__icon`, `__date`, `__heading`, `__title`, `__link`, `__excerpt`, `__excerpt--full`, `__content`, `__actions`, `__footer`, `__meta`, `__note`, `__team`, `__cta`, `__cta-icon`), modifiers `--linked` (hover background, image zoom via `group`) `--variant-cover` (4/5 frame, a gradient scrim in `--color-overlay` with `--color-overlay-foreground` text) and `--variant-location` (at least 32rem tall, grows with its text, stronger scrim).

## Notes

- `featured_image` is an assets field on pages and custom card rows, but a responsive field (an array with a `src` asset) on articles, so the image reads `{{ featured_image:src ?? featured_image }}`.
- The excerpt runs `content | bard_text | strip_tags`: articles carry a Bard `content` with sets, which augments to an array that `strip_tags` alone chokes on. Linked cards truncate it to 120 characters (and `line-clamp-3`); unlinked cards show it in full (formatted with `rich`).
- The image `alt` is the card title.
- **`card_meta`** is a hook for collection-specific details (a price, a duration, a reading time) without a new variant: give the collection a computed value in a service provider, e.g. `Collection::computed('treatments', 'card_meta', fn ($entry) => '€'.number_format($entry->price, 2, ',', '.'))`. Default cards show it in the footer; the kit itself never sets it.
- **Stretched link:** a linked card stays a `<div>`; its title is the only `<a>` (`.card__link`), whose `::after` covers the card (the card is `relative isolate`). Screen readers announce just the title, buttons can sit inside a linked card without nesting links (`.card__actions` is `relative z-10`), and keyboard focus draws a ring around the whole card. Keep `.card__body` unpositioned, or the overlay shrinks to the body: cover and location put their image behind with `-z-10` instead.
- `default` cards still only show `buttons` when unlinked; a linked default card has the "Bekijk" arrow instead (decorative, `aria-hidden`).
- One file per variant: add a variant by adding `variants/_{name}.antlers.html` plus `.card--variant-{name}` rules, never by branching inside one template.
- Cover and location bodies set `--color-ring: var(--color-ring-on-surface)`, so the focus ring follows the overlay text colour instead of vanishing against the image.
- The CTA arrow is the `arrow-right` icon from `resources/svg`; it is decorative (`aria-hidden`), the title link carries the name.
