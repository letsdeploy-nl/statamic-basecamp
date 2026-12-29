# Footer

The site footer, at the bottom of every page. It shows the brand logo, a grid of columns that editors compose, and a copyright line. It also renders the floating corner action.

## Usage

```antlers
{{ partial src="shell/footer/footer" /}}
```

The addon's layout already does this after `<main>`, and the footer has no stylesheet: its utilities are in the views.

Editors build the footer in the Footer global's `columns` replicator. Each set is one column type: `about`, `contact`, `opening_hours` or `nav`.

## Files

- `resources/views/shell/footer/_minimal.antlers.html` is the footer of the `minimal` layout: the logo, the site name with the main business profile's address (when its `address_visible` is on) and the Legal global's KVK/BTW numbers, the `footer:policies` links and the copyright line, then the floating action. No columns.
- `resources/views/shell/footer/_logo.antlers.html` and `_copyright.antlers.html` are the logo and the copyright line, shared by both footers.
- `resources/views/shell/footer/_footer.antlers.html` renders, in order:
  - the logo: the light and dark `<img>`s when both are set, the one that is set otherwise (alt text is `site:name`), or `site:name` as text without a logo;
  - the column grid, which loops `footer:columns` and dispatches each set to `columns/{type}`;
  - the copyright line;
  - after the `<footer>`, `shell/floating_action/floating_action`.
- `resources/views/shell/footer/columns/_about.antlers.html` has `heading` (falls back to `site:name`), `text` (falls back to `brand:info`) and optional socials (`show_socials`).
- `resources/views/shell/footer/columns/_contact.antlers.html` is the contact column (`heading` falls back to the translated "Contact"). It loops the `business_profiles` collection and renders per profile: its name (only with several profiles; a link when the profile has a page), the address (`show_address`, and only when the profile's `address_visible` is on), the contact details and the opening hours (`show_opening_hours`, with the table's caption: "Opening hours", or "Reachable" for a profile whose address is hidden). The Legal global's KVK/BTW numbers print directly under the address when there is one profile, and once after the list when there are several (or when the site has no profiles collection yet); the brand socials (`show_socials`) follow last. The column's own toggles are copied to `column_address` / `column_hours` before the loop, so a profile field can never shadow them.
- `resources/views/shell/footer/columns/_opening_hours.antlers.html` renders `heading` and the opening hours. With one profile: its table, under "Opening hours" (or "Reachable" when its address is hidden), and nothing at all when no day is filled. With several: a list of the profiles, each a link to its page when it has one, otherwise its name with its table.
- `resources/views/shell/footer/columns/_nav.antlers.html` renders one column `<div>` per top-level item of the picked navigation. The item title is the heading. Child items render as links, or as plain text when they have no URL.
- Styling is Tailwind utilities in those views, built on the footer's tokens in `resources/css/theme.css`: `--color-footer` / `--color-footer-foreground` (default `--color-background` / `--color-foreground`, so the footer is the page surface set off by its top border), `--footer-scheme` (`light`, `dark` in a `prefers-color-scheme: dark` media rule) and `--footer-logo-height` (default `--header-logo-height`, falling back to `2rem`). The `<footer>` re-points the ring (`[--color-ring:var(--color-ring-on-surface)]`) so focus stays visible when a site gives the footer a coloured surface. The inner wrapper has `px-gutter` side padding; the grid is one column, two from `md`, and `repeat(auto-fit, minmax(11rem, 1fr))` from `lg`; every column is a `space-y-3` stack under a `font-medium` heading.
- Related files outside the folder:
  - `resources/blueprints/globals/footer.yaml`: the Footer global with the `columns` replicator and its four sets, and `policies` (an entries field: the pages the minimal footer links to).
  - `stubs/site/content/globals/footer.yaml`: the global set file.
  - `stubs/site/content/navigation/footer_nav.yaml`: the Footer navigation (pages collection, `max_depth: 2`, which matches the heading + links the nav column renders).

## Notes

- An empty navigation makes Statamic's `nav` tag render its body once with no data, so the `nav` column wraps its body in `{{ unless no_results }}`. Without the guard `{{ children }}` falls through to Statamic's `children` tag and can throw.
- The footer stays at the bottom of the window on short pages: the layout's `<body>` is a `min-h-dvh` flex column (`flex min-h-dvh flex-col` in `layout.antlers.html`) and the footer has `mt-auto`, so the gap goes above it. Long pages are unaffected. This relies on the footer being a direct child of that `<body>`; a site with its own layout puts the same three utilities on its `<body>`.
- An empty Footer global (no `columns`) renders the logo (or site name) and the copyright line but no columns.
- Empty means inherit. Empty headings and the about `text` fall back as listed above. The fallback headings "Contact" and "Opening hours" are English source strings in `{{ trans }}`, translated through `lang/nl.json` ("Openingstijden").
- Address, contact details and opening hours all come from the `business_profiles` collection; the about text and socials from the Brand global; KVK, VAT number and the registration year from the Legal global.
- Toggle defaults live in the blueprint, and templates read the toggles plainly:
  - `about.show_socials`, `contact.show_address` and `contact.show_opening_hours` default to true.
  - `contact.show_socials` has no default, so it is off.
- `nav` can emit several flat column siblings from one replicator set. That works because only Antlers pairs must nest. Sibling HTML across iterations is fine.
- In the `nav` column, `menu` is a Nav object from the global (read as `menu:handle`), but it may also be a raw handle string passed as a partial param. Empty falls back to `footer_nav`. A top-level item's own URL is not linked, because it is only the column heading.
- The opening-hours table hides itself when no day is filled; the opening hours column then renders no heading either.
- Logos come from the Brand global (`brand:logo_on_light`, `brand:logo_on_dark`). Their height is the `--footer-logo-height` token (defaults to `--header-logo-height`). A style query on `--footer-scheme`, written as an arbitrary variant on the two `<img>`s (`[@container_style(--footer-scheme:dark)]:hidden` / `:block`) (`light` | `dark`; set it to match when you recolor `--color-footer` — the default `--color-background` follows the page, hence `light` and `dark` in dark mode) picks which one shows. Same rule as the header: with both logos set, both `<img>`s render and the style query switches between them; with only one set (either one), that one shows in both schemes; with neither, the footer shows `site:name` as text (centred, `font-heading`).
- Copyright reads "Copyright © {registration year} - {current year} - {site name}". The registration year only appears when `legal:registration_date` is set.
- The minimal footer (the `minimal` layout, see the header README) shows no navigation: its only links are the pages picked in the Footer global's `policies` field (privacy statement, terms), which ad platforms expect on a landing page. Without any picked, it shows none.
- The top border is `border-current/10`, a tint of the footer's own text colour, so it stays a subtle line on a coloured footer as well as on the page surface.

## Uses

- `shell/floating_action`: rendered once after the footer.
- `components/contact`: `address` and `contact` (a business profile's groups as `:source`), `socials` and `business_ids`.
- `components/opening_hours`: `table`, in both the contact and opening hours columns.
- `business_profile` — the collection the contact and opening-hours columns loop, and the main profile in the minimal footer.
- The Brand and Legal globals.
