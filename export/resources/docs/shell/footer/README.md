# Footer

The site footer, at the bottom of every page. It shows the brand logo, a grid of columns that editors compose, and a copyright line. It also renders the floating corner action.

## Usage

```antlers
{{ partial src="shell/footer/footer" /}}
```

The starter layout already does this after `<main>`, and `footer.css` is imported in the site's `site.css`.

Editors build the footer in the Footer global's `columns` replicator. Each set is one column type: `about`, `contact`, `opening_hours` or `nav`.

## Files

- `resources/views/shell/footer/_footer.antlers.html` renders, in order:
  - the logo: the light and dark `<img>`s when both are set, the one that is set otherwise (alt text is `site:name`), or `site:name` as text (`.footer__site-name`) without a logo;
  - the `.footer__grid`, which loops `footer:columns` and dispatches each set to `columns/{type}`;
  - the copyright line;
  - after the `<footer>`, `shell/floating_action/floating_action`.
- `resources/views/shell/footer/columns/_about.antlers.html` has `heading` (falls back to `site:name`), `text` (falls back to `company:info`) and optional socials (`show_socials`).
- `resources/views/shell/footer/columns/_contact.antlers.html` is the contact column (`heading` falls back to the translated "Contact"): the Company address (`show_address`), contact details, opening hours (`show_opening_hours`, with the table's translated "Opening hours" caption), the brand socials (`show_socials`) and the KVK/BTW numbers.
- `resources/views/shell/footer/columns/_opening_hours.antlers.html` renders `heading` (falls back to the translated "Opening hours") and the Company opening hours table; nothing at all when no day is filled.
- `resources/views/shell/footer/columns/_nav.antlers.html` renders one `.footer__col` per top-level item of the picked navigation. The item title is the heading. Child items render as links, or as plain text when they have no URL.
- `resources/css/shell/footer/footer.css` holds `.footer`, built on its tokens in `resources/css/theme.css`: `--color-footer` / `--color-footer-foreground` (`light-dark()` pairs: `--color-primary` / `--color-primary-foreground` in light mode, `--color-background` / `--color-foreground` in dark), `--footer-scheme` (`light`, `dark` in a `prefers-color-scheme: dark` media rule) and `--footer-logo-height` (default `--header-logo-height`, falling back to `2rem`). `.footer` sets `--color-ring: var(--color-ring-on-surface)` so focus stays visible on the coloured surface. Its elements are:
  - `__inner` (`px-gutter` side padding);
  - `__logo--light` / `__logo--dark` and `__site-name`;
  - `__grid`: one column, two from `md`, and `repeat(auto-fit, minmax(11rem, 1fr))` from `lg`;
  - `__col` with the modifiers `--about`, `--contact`, `--opening-hours` and `--nav`;
  - `__heading`, `__about`, `__nav-link` and `__copyright`.
- Related files outside the folder:
  - `resources/blueprints/globals/footer.yaml`: the Footer global with the `columns` replicator and its four sets.
  - `content/globals/footer.yaml`: the global set file.
  - `content/navigation/footer_nav.yaml`: the Footer navigation (pages collection, `max_depth: 2`, which matches the heading + links the nav column renders).

## Notes

- The footer stays at the bottom of the window on short pages: `body:has(> .footer)` becomes a `min-h-dvh` flex column and the footer gets `mt-auto`, so the gap goes above it. Long pages are unaffected. This relies on the footer being a direct child of `<body>`, as in the layout stub.
- An empty Footer global (no `columns`) renders the logo (or site name) and the copyright line but no columns.
- Empty means inherit. Empty headings and the about `text` fall back as listed above. The fallback headings "Contact" and "Opening hours" are English source strings in `{{ trans }}`, translated through `lang/nl.json` ("Openingstijden").
- Address, contact details and opening hours all come from the Company global.
- Toggle defaults live in the blueprint, and templates read the toggles plainly:
  - `about.show_socials`, `contact.show_address` and `contact.show_opening_hours` default to true.
  - `contact.show_socials` has no default, so it is off.
- `nav` can emit several flat `.footer__col` siblings from one replicator set. That works because only Antlers pairs must nest. Sibling HTML across iterations is fine.
- In the `nav` column, `menu` is a Nav object from the global (read as `menu:handle`), but it may also be a raw handle string passed as a partial param. Empty falls back to `footer_nav`. A top-level item's own URL is not linked, because it is only the column heading.
- The opening-hours table hides itself when no day is filled; the opening hours column then renders no heading either.
- Logos come from the Brand global (`brand:logo_on_light`, `brand:logo_on_dark`). Their height is the `--footer-logo-height` token (defaults to `--header-logo-height`). A style query on `--footer-scheme` (`light` | `dark`; set it to match when you recolor `--color-footer` — the default `--color-primary` is a light cyan, hence `light`) picks which one shows. Same rule as the header: with both logos set, both `<img>`s render and the style query switches between them; with only one set (either one), that one shows in both schemes; with neither, the footer shows `site:name` as text (`.footer__site-name`: centred, `font-heading`).
- Copyright reads "Copyright © {registration year} - {current year} - {site name}". The registration year only appears when `company:registration_date` is set.

## Uses

- `shell/floating_action`: rendered once after the footer.
- `components/contact`: `address` and `contact` (the Company groups as `:source`), `socials` and `business_ids`.
- `components/opening_hours`: `table`, in both the contact and opening hours columns.
- The Company global.
