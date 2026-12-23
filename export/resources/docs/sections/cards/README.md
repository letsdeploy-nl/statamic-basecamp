# Cards

A grid of cards (1 / 2 / 3 columns at mobile / `md` / `lg`), either pulled from a collection, optionally paginated, or authored by hand.

## Usage

It ships in the page builder as the `cards` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors. This is also the listing for the articles feature: point it at the articles collection.

## Fields

- `cards_source` — `collection` (default), `entries` or `custom`.
- `cards_variant` — `default`, `cover` (image fills the card, title overlaid) or `location` (image fills the card with the address, note, team line and call-to-action button overlaid; use with the Locations collection).
- `cards_collection` — the collection to list (one; required when source is `collection`).
- `cards_entries` — hand-picked entries from any collection, shown in the picked order (required when source is `entries`). Use it for a selection, e.g. a few popular treatments, instead of a whole collection.
- `cards_limit` — number of cards; with pagination on, the number per page (collection only).
- `cards_paginate` — split the collection into pages with page links below (collection only).
- `cards_items` — grid of hand-authored cards (custom only), each with:
  - `title` (required), `content` (Bard: bold, italic, links);
  - `featured_image` (one asset) or `icon` (fontawesome set, shown as a tinted chip) — each field is hidden once the other is filled;
  - `url` — optional link (Antlers allowed); empty gives an unlinked card;
  - `buttons` — the shared buttons grid (`core.buttons.buttons`), only shown while `url` is empty.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/cards/_cards.antlers.html` — wraps the body in `core/section/section`; four branches: custom items, picked entries, paginated collection, plain collection. Each card goes through `components/card/card` with `:variant="cards_variant"`; custom items also pass `rich="true"` so unlinked cards render their Bard content with formatting.
- `resources/fieldsets/sections/cards.yaml` — the set fieldset (`import: sections.cards`).
- `resources/css/sections/cards/cards.css` — BEM block `.cards` (the card row); no modifiers. Card styling lives in the `card` component.

## Notes

- **Grid:** `.cards` is a CSS grid with 1 / 2 / 3 columns (base / `md` / `lg`). A row with fewer cards (a single row of two, or the last row of seven) starts at the left. Cards in a row share the row's height.
- Collection entries use the collection's own sort order: newest first for dated collections like articles, the drag-and-drop order for Locations.
- Paginating changes the `collection` tag's shape: entries nest in `{{ entries }}` and the page meta lands in scope as `{{ paginate }}`. That is why the paginated branch is separate and renders `components/pagination/pagination` inside the tag pair.
- Entry cards read `title`, `excerpt` (falling back to `content`), `featured_image`, `url` and an optional `card_meta` from the entry, the same names the custom grid uses.
- Picked entries are augmented entries, so they render exactly like collection cards; unpublished entries are left out by the entries fieldtype.

## Uses

- `card` — renders each card and its `default`/`cover`/`location` body variants.
- `pagination` — page links for the paginated branch.
