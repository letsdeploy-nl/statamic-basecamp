# Card

A single card: image or icon, title, excerpt and a call to action, optionally linked as a whole (via a stretched title link). Used by the cards section grid.

## Usage

```antlers
{{ partial src="components/card/card" :variant="cards_variant" /}}
{{ partial src="components/card/card" variant="cover" /}}
```

Reads `title`, `date`, `role`, `excerpt`, `content`, `featured_image`, `icon`, `url`, `buttons` and `card_meta` from the current context (an entry or a custom card row). `variant` is `default` (when omitted), `cover` or `profile`. `link_label` replaces the default "View" next to the arrow on linked default cards. Pass `rich="true"` when `content` is a plain Bard field (custom card rows) to render it with formatting on unlinked cards.

## Making a collection listable

Give the collection's blueprint a section that imports the card fieldset:

```yaml
- display: Listing card
  instructions: How this entry looks when a Cards section lists it.
  collapsible: true
  fields:
    - import: basecamp::entry.card
```

The section keeps the card fields together as one panel, wherever the blueprint places it. It adds `featured_image`, `icon`, `excerpt` and `card_meta`. The other values the card reads come from the entry itself: `title`, `url` (the collection needs a `route`) and `date` (a dated collection). The cards section then lists the collection with Source → Collection, and no views are needed.

## Files

- `resources/fieldsets/entry/card.yaml` — fieldset `basecamp::entry.card`: `featured_image` (hidden when an icon is set), `icon` (hidden when an image is set), `excerpt` (textarea) and `card_meta` (text). The cards section's custom rows take their `featured_image` and `icon` from it by field reference, so both have one definition.

- `resources/views/components/card/_card.antlers.html` — only dispatches to `variants/{variant}` (default `default`). It renders no wrapper: each variant owns its root `<div>` and all of its utilities, adding `group transition-colors hover:bg-muted` when there is a `url` (the hover background, and the image zoom through `group-hover:scale-105`).
- `resources/views/components/card/variants/_default.antlers.html` — image (only when there is no `icon`), icon chip, date (only for entries of a dated collection), title, `role` (a small muted line, when the entry has one: a team member's job title), `excerpt` (or a shortened `content`, or the formatted `content` when unlinked and `rich`), `buttons` when unlinked, and a footer pinned to the bottom of the card with `card_meta` on the left and the arrow CTA on the right (`link_label`, or the translated "View").
- `resources/views/components/card/variants/_cover.antlers.html` — the image fills the card (behind the body via `-z-10`), the date (dated entries only) and title overlay the bottom on a scrim (a gradient in `--color-overlay` with `--color-overlay-foreground` text, in a 4/5 frame), and the CTA is a circular chevron. No icon or excerpt.
- `resources/views/components/card/variants/_profile.antlers.html` — a business profile: the `featured_image` fills the card (`aspect-card-cover`) behind the body (with the overlay scrim only when there is an image), then the `title`, the address (when `address_visible` is on), the `note`, `card_meta`, the team line (the names of the profile's `team` members after `team_label`, or the translated "Team"), the profile's `cta` button and, when the profile has a page, an outline button to it (`link_label`, default "View"). It reads the business-profile fields, so it is for a Cards section whose collection is `business_profiles`.
- No stylesheet: every class is a Tailwind utility written in the variant's view.

## Notes

- The icon chip is `bg-icon-chip` / `text-icon-chip-foreground` (default `accent`); the cover and profile cards take their shape from `--aspect-card-cover` (default 4 / 5).

- The image renders through `core/image/image` (`:image="featured_image"`, a plain `assets` field), so cards get an `<img>` with a `srcset` instead of the full-size asset. The image is absolutely positioned (`absolute inset-0`, passed as the image partial's `class` param) inside the media wrapper, which sets the frame (a square; the whole card on `cover`), so the image fills it.
- The excerpt runs `content | bard_text | strip_tags`: a Bard `content` with sets augments to an array that `strip_tags` alone chokes on. Linked cards truncate it to 120 characters (and `line-clamp-3`); unlinked cards show it in full (formatted with `rich`).
- The image `alt` is the card title.
- The date is a `<time>` printed with `iso_format('LL')`, the site locale's long date ("11 december 2026"), the same form the article page uses (`datetime` in `Y-m-d`). The title uses `font-heading` (the `--font-weight-heading` token).
- **`card_meta`** is a hook for collection-specific details (a price, a duration, a reading time) without a new variant: either the `card_meta` field of the card fieldset, or a computed value in a service provider, e.g. `Collection::computed('treatments', 'card_meta', fn ($entry) => '€'.number_format($entry->price, 2, ',', '.'))`. Default cards show it in the footer; the addon itself never sets it.
- **Stretched link:** a linked card stays a `<div>`; its title is the only `<a>`, whose `::after` covers the card (the card is `relative isolate`). Screen readers announce just the title, buttons can sit inside a linked card without nesting links (the buttons wrapper is `relative z-10`), and keyboard focus draws a ring around the whole card (`focus-visible:after:ring-2`; the link's own outline is switched off with `focus-visible:outline-none!`, important because the unlayered rule in `focus.css` would otherwise win over a utility). Keep the card body unpositioned, or the overlay shrinks to the body: cover puts its image behind with `-z-10` instead.
- `default` cards still only show `buttons` when unlinked; a linked default card has the arrow CTA instead (decorative, `aria-hidden`). Its text is the `link_label` param, or "View" when empty: an English source string translated through `lang/nl.json` ("Bekijk").
- One file per variant: add a variant by adding `variants/_{name}.antlers.html` with its own utilities, never by branching inside one template.
- The cover and profile bodies are `data-surface="overlay"` (see `core/surface`), so the focus ring follows the overlay text colour instead of vanishing against the image.
- The CTA arrow is an inline svg; it is decorative (`aria-hidden`), the title link carries the name.
- **Placeholder.** A default card without an image and without an icon renders a plain muted square (`bg-muted`, nothing in it) in the image's place, but only shows it when another card in the same grid has an image: the Cards grid is `group/cards`, a real image block carries `data-card-image`, and the placeholder is `hidden group-has-[[data-card-image]]/cards:block`. So one team member without a photo lines up with the others, while a grid of text-only cards stays text-only. It is deliberately empty: an icon read as a missing image and a logo watermark as clutter. The cover variant has no placeholder.
- **Radius.** The default card, its icon chip and focus ring use `rounded-card` (`--radius-card`, which defaults to `--radius-media`), so a site with large image corners can keep its cards tighter. The cover card is an image and keeps `rounded-media`.

## Uses

- `image` — the `<img>` with its `srcset`.
