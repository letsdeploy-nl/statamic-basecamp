# Cards

A grid of cards (1 / 2 / 3 columns at mobile / `md` / `lg`), either pulled from a collection, optionally paginated, or authored by hand.

## Usage

It ships in the page builder as the `cards` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). It is the listing for any collection a site builds: point it at the collection.

## Fields

- `cards_source` — `collection` (default), `entries` or `custom`. A collection listing skips the entry it is shown on, so "more of these" on a detail page never lists the page itself.
- `cards_variant` — `default`, `cover` (image fills the card, title overlaid) or `profile` (for listing business profiles: image, name, address, note, the profile's button and a link to its page).
- `cards_collection` — the collection to list (one; required when source is `collection`).
- `cards_entries` — hand-picked entries from any collection, shown in the picked order (required when source is `entries`). Use it for a selection, e.g. a few popular treatments, instead of a whole collection.
- `cards_sort` — optional order for a collection: newest first (`date:desc`), oldest first (`date:asc`) or title A to Z (`title:asc`). Empty keeps the collection's own order.
- `cards_limit` — number of cards; with pagination on, the number per page (collection only).
- `cards_paginate` — split the collection into pages with page links below (collection only).
- `cards_items` — grid of hand-authored cards (custom only), each with:
  - `title` (required), `content` (Bard: bold, italic, links);
  - `featured_image` (one asset) or `icon` (Statamic's built-in icon set, shown as a tinted chip) — each field is hidden once the other is filled;
  - `url` — optional link (Antlers allowed); empty gives an unlinked card;
  - `buttons` — the shared buttons grid (`basecamp::core.buttons.buttons`), only shown while `url` is empty.
- `cards_empty_text` — collection source only: the message shown when the collection has no published entries.
- `cards_link_label` — the text next to the arrow on linked cards; empty shows the default ("View").

Plus the shared section header and section settings.

## Files

- `resources/views/sections/cards/_cards.antlers.html` — wraps the body in `core/section/section`; four branches: custom items, picked entries, paginated collection, plain collection. Each card goes through `components/card/card` with `:variant="cards_variant"` and `:link_label="cards_link_label"`; custom items also pass `rich="true"` so unlinked cards render their Bard content with formatting.
- `resources/fieldsets/sections/cards.yaml` — the set fieldset (`import: basecamp::sections.cards`).
- No stylesheet: the card row's grid utilities are in the view. Card styling lives in the `card` component.

## Notes

- **Grid:** the card row is a CSS grid with 1 / 2 / 3 columns (base / `md` / `lg`). A row with fewer cards (a single row of two, or the last row of seven) starts at the left. Cards in a row share the row's height.
- Collection entries use the collection's own sort order: newest first for dated collections, the drag-and-drop order for orderable (structured) ones.
- Paginating changes the `collection` tag's shape: entries nest in `{{ entries }}` and the page meta lands in scope as `{{ paginate }}`. That is why the paginated branch is separate and renders `components/pagination/pagination` inside the tag pair.
- Entry cards read `title`, `role` (a team member's job title, printed under the title when the entry has one), `excerpt` (falling back to `content`), `featured_image`, `url` and an optional `card_meta` (a field on the collection's blueprint or a computed value) from the entry, the same names the custom grid uses.
- `cards_link_label` applies to every card in the block. The default "View" is translated through `lang/nl.json`; a typed label is shown as is. The `cover` variant has an arrow only, so the label does not show there.
- Picked entries are augmented entries, so they render exactly like collection cards; unpublished entries are left out by the entries fieldtype.
- An empty collection: the collection branches check `no_results` and render no grid, so no card of the current page appears (Statamic renders the tag body once without an entry). `cards_empty_text` ("Empty message", collection source only) is shown in its place, centred, when filled; otherwise the section shows only its header.
- Custom cards pass `:excerpt="false"` and `:card_meta="false"` to the card: those are entry fields, not fields of a custom card, so without it they fall through to the page the section is on and every card shows that page's excerpt.

## Uses

- `card` — renders each card and its `default`/`cover`/`profile` body variants.
- `pagination` — page links for the paginated branch.
