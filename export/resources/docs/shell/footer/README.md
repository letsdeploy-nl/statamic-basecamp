# Footer

The site footer, at the bottom of every page. It shows the brand logo, a grid of columns that editors compose, and a copyright line. It also renders the floating corner action.

## Usage

```antlers
{{ partial src="shell/footer/footer" /}}
```

The starter layout already does this after `<main>`, and `footer.css` is in the `basecamp.css` entry.

Editors build the footer in the Footer global's `columns` replicator. Each set is one column type: `about`, `contact`, `opening_hours` or `nav`.

## Files

- `resources/views/shell/footer/_footer.antlers.html` renders, in order:
  - the light and dark logo `<img>`s (alt text is `site:name`);
  - the `.footer__grid`, which loops `footer:columns` and dispatches each set to `columns/{type}`;
  - the copyright line;
  - after the `<footer>`, `shell/floating_action/floating_action`.
- `resources/views/shell/footer/columns/_about.antlers.html` has `heading` (falls back to `site:name`), `text` (falls back to `company:info`) and optional socials (`show_socials`).
- `resources/views/shell/footer/columns/_contact.antlers.html` is the compact contact column (`heading` falls back to "Contact"):
  - **One location:** its address (`show_address`), contact details (the location's own, falling back to `company:contact` per field), opening hours (`show_opening_hours`, caption "Openingstijden"), plus the brand socials (`show_socials`).
  - **Several locations:** the Company contact details, the location list (`columns/locations`), then the brand socials (`show_socials`). Repeating every location's full details would mostly duplicate itself.
  - **No locations** (or no `locations` module): the Company contact details and the brand socials.
  - Every case ends with the KVK/BTW numbers.
- `resources/views/shell/footer/columns/_opening_hours.antlers.html` renders nothing without locations; otherwise `heading` (falls back to "Openingstijden"), then for **one location** its opening hours table, and for **several** the location list (`columns/locations`). The full by-day overview of every location got long in a footer column; the locations' own pages are the place for it.
- `resources/views/shell/footer/columns/_locations.antlers.html` is the `.footer__locations` list of location names, linked to their pages when the Locations collection has a route. Shared by the contact and opening hours columns.
- `resources/views/shell/footer/columns/_nav.antlers.html` renders one `.footer__col` per top-level item of the picked navigation. The item title is the heading. Child items render as links, or as plain text when they have no URL.
- `resources/css/shell/footer/footer.css` holds `.footer`, built on its tokens in `resources/css/theme.css`: `--color-footer` / `--color-footer-foreground` (`light-dark()` pairs: `--color-primary` / `--color-primary-foreground` in light mode, `--color-background` / `--color-foreground` in dark), `--footer-scheme` (`light`, `dark` in a `prefers-color-scheme: dark` media rule) and `--footer-logo-height` (default `--header-logo-height`, falling back to `2rem`). `.footer` sets `--color-ring: var(--color-ring-on-surface)` so focus stays visible on the coloured surface. Its elements are:
  - `__inner`;
  - `__logo--light` / `__logo--dark`;
  - `__grid`: one column, two from `md`, and `repeat(auto-fit, minmax(11rem, 1fr))` from `lg`;
  - `__col` with the modifiers `--about`, `--contact`, `--opening-hours` and `--nav`;
  - `__heading`, `__about`, `__locations`, `__nav-link` and `__copyright`.
- Related files outside the folder:
  - `resources/blueprints/globals/footer.yaml`: the Footer global with the `columns` replicator and its four sets.
  - `content/globals/footer.yaml`: the global set file.
  - `content/navigation/footer_nav.yaml`: the Footer navigation (pages collection, `max_depth: 2`, which matches the heading + links the nav column renders).

## Notes

- The footer stays at the bottom of the window on short pages: `body:has(> .footer)` becomes a `min-h-dvh` flex column and the footer gets `mt-auto`, so the gap goes above it. Long pages are unaffected. This relies on the footer being a direct child of `<body>`, as in the layout stub.
- An empty Footer global (no `columns`) renders the logos and the copyright line but no columns.
- Empty means inherit. Empty headings and the about `text` fall back through Antlers `??`, as listed above.
- Contact details come from the Company global; a single location may override them per field. Every collection read is guarded by `has_locations`.
- Toggle defaults live in the blueprint, and templates read the toggles plainly:
  - `about.show_socials`, `contact.show_address` and `contact.show_opening_hours` default to true.
  - `contact.show_socials` has no default, so it is off.
- `nav` can emit several flat `.footer__col` siblings from one replicator set. That works because only Antlers pairs must nest. Sibling HTML across iterations is fine.
- In the `nav` column, `menu` is a Nav object from the global (read as `menu:handle`), but it may also be a raw handle string passed as a partial param. Empty falls back to `footer_nav`. A top-level item's own URL is not linked, because it is only the column heading.
- The opening-hours table hides itself when no day is filled.
- Logos come from the Brand global (`brand:logo_on_light`, `brand:logo_on_dark`). Their height is the `--footer-logo-height` token (defaults to `--header-logo-height`). A style query on `--footer-scheme` (`light` | `dark`; set it to match when you recolor `--color-footer` — the default `--color-primary` is a light cyan, hence `light`) picks which one shows. Unlike the header, both `<img>`s always render, even when a logo is not set.
- Copyright reads "Copyright © {registration year} - {current year} - {site name}". The registration year only appears when `company:registration_date` is set.
- **Without the Locations module** the Opening hours column and the contact column's `show_address` / `show_opening_hours` toggles read `company:address` and `company:opening_hours` from the Company global.

## Uses

- `shell/floating_action`: rendered once after the footer.
- `components/contact`: `address` (the location's group as `:source`) and `contact` (`:source` plus optional `:fallback`), `socials` (brand socials) and `business_ids`.
- `components/opening_hours`: `table` (single location, in both the contact and opening hours columns).
- The Company global, and the optional Locations collection (`collection:locations`) — see the root README's Contact and locations section.
