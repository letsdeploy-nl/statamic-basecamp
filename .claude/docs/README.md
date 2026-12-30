# How Basecamp fits together

The contracts between the addon's parts: what renders what, which fieldset feeds which view, and the
rules the styling system follows. Each component's own README (`.claude/docs/{group}/{name}/README.md`)
has its usage, fields, files and gotchas; this page is the map between them. Paths are the addon's.

## Dependencies between components

Nothing tracks them, and everything ships together, so they only matter when a site **overrides**
a view (its copy must keep rendering the partials it calls) or when a component is removed here. Each component's README lists what it uses (`## Uses`). Notable chains: section-header
text renders through the bard loop, and the bard sets render `faq_accordion`, `social_proof`
(→ `contact`) and `opening_hours`; the layout renders the header and footer; the footer renders
`contact`, `opening_hours` and `floating_action`.

## Page builder (the core)

- `resources/fieldsets/page_builder.yaml` is a Replicator whose sets are organised in **set groups**
  (the CP's "add block" picker shows them as sections): `intro` (hero, page_header), `content`
  (content, panels, asset_with_links, stories, quote, notice), `lists` (cards, faq, labels), `social_proof`
  (testimonials, logos), `actions` (cta, form, asset_with_contact, location_hours, map), `addons` (reviews, product — sets that
  need another addon installed, so editors see why they can be empty), `advanced` (slice,
  embed). Each section is one stanza (`display`, `icon`, `instructions`,
  `fields: [{import: basecamp::sections.{handle}}]`). Groups are editor-facing only — saved content stores just
  the set `type`, so moving a set between groups never breaks content. **The addon owns this
  file**; a site that wants to hide, add or regroup sections copies it to
  `resources/fieldsets/vendor/basecamp/page_builder.yaml` (Statamic's fieldset override path) and owns that
  copy from then on — new addon sections then need their stanza added there by hand.
- The page blueprint imports it as `import: basecamp::page_builder`. Same for the slice blueprint (both in `stubs/site`).
- The loop `core/page_builder/_page_builder.antlers.html` dispatches each set to
  `{{ partial src="sections/{type}/{type}" }}` → `resources/views/sections/{type}/_{type}.antlers.html`
  (the partial tag only underscores the last segment). So **folder name = set handle, snake_case**,
  and a section a site builds itself (`sections/pricing/_pricing.antlers.html` +
  `resources/fieldsets/sections/pricing.yaml` + a stanza) works with no extra mechanism.
  `default.antlers.html` renders the loop inside the layout's `<main>`; `sections/slice/_slice`
  loops the same way.
- Sections: hero, page_header, product, logos, asset_with_links, asset_with_contact,
  labels, slice, cards, reviews, testimonials, content, faq, panels, stories, quote, notice, cta, form, location_hours, map, embed.

## Section wrapper + slot pattern

Most sections wrap their body in the shared section component:

```antlers
{{ partial src="core/section/section" }}
    …section body…
{{ /partial }}
```

`core/section/_section.antlers.html` resolves the `variant` with precedence `overrides ?? settings ?? 'default'`,
emits an optional `#section_id`, and conditionally renders a section header. Those values come from the
`basecamp::core.section_settings` fieldset (a `settings` group); only the `variant` and `pattern` can be overridden per placement by
`basecamp::core.section_overrides` (an `overrides` group). The pattern resolves `overrides:pattern ?? settings:pattern`;
the override is an inlined clearable button group (no default, so empty = keep the slice's pattern). Content width has a developer default per section, set via a `content_width`
param on the section partial (`narrow` caps the reading column, `default` is full width; `content`, `form`, `faq`, `quote` and `notice` pass `narrow`), which an editor can override per section with `settings:content_width` (`wide` | `narrow`, a clearable button group: empty keeps the section's own width). Full-bleed sections like `hero` opt out and render their own `<section>`.

**Vertical spacing is rules-only — never a field.** The CSS uses a "space-before" model: each section owns
only the gap *above* it, so a colored last band sits flush against the footer for free. The one
exception is `[data-section='default']:last-child`, which gets a bottom margin: the footer lives
outside `<main>` in the layout, so no sibling rule can put a gap above it. The
gap is derived in `resources/css/core/section/section.css` from the block's `data-section` attribute (`default` | `primary` | `secondary` on the section wrapper, `header` on the hero and page-header roots) and its preceding sibling — plain
sections always keep a gap; colored bands (`primary`/`secondary`) keep interior padding plus an outer gap,
**except** they hug the page top or a header (`[data-section='header']`) directly above them. Two bands in a row never show page background between them (the second drops `mt`); bands of the same variant join into one surface (the second also drops `pt`). This relies on
all `<section>`s being flat siblings in the builder loop. `section.css` is unlayered on purpose, so its margins and paddings beat any utility: never put `mt-*`/`pt-*`/`pb-*` on an element that carries `data-section`. The wrapper clips horizontal overflow when it contains a `data-bleed` element (the stories and reviews carousels).

## Background patterns

Its own core component, `core/pattern`, **mixed into** the block that offers it (not a wrapper). The
`basecamp::core.pattern` fieldset is a `pattern` button group (`none` (default) | `mountain`; empty from older content
also = none), imported inside `basecamp::core.section_settings` (→ `settings:pattern`) and top-level in
`basecamp::sections.page_header` (→ `pattern`). A chosen value adds the classes `pattern pattern--{v}` (the addon's only class hooks besides `.rich-text`) to the block's root
element (**only emitted when a pattern is chosen**; templates guard `!= 'none'`, the button group's default — and `.pattern` without a modifier would paint a solid
tint). `.pattern` is `relative isolate` and paints `::before` as a CSS **mask** filled with
`currentColor` at `z-index: -1`, so it tracks the block's foreground + dark mode with no variant rules.
Each motif is one `.pattern--{name}` rule in `resources/css/core/pattern/pattern.css` setting `--motif-size` and
`--motif` to `resources/css/core/pattern/patterns/{name}.min.svg` with a **relative `url('./patterns/{name}.min.svg')`**: the host's Vite
rebases relative urls and bundles the SVG as a hashed asset. Relative is the load-bearing word — a
browser-time *absolute* path resolves against the *stylesheet's* origin, which under `vite dev` is
the Vite server, so the mask 404s silently. Only the optimized copy ships (regenerate from source
artwork with `bunx svgo --multipass -p 1 -i {name}.svg -o {name}.min.svg`). To add one: drop the min
SVG into `resources/css/core/pattern/patterns/`, add its rule to `pattern.css`, add an option to `resources/fieldsets/core/pattern.yaml`.

## Composable fieldsets

Fieldsets live in `resources/fieldsets/{group}/` and are imported by their namespaced handle — owner in brackets:
`basecamp::core.section_header`, `basecamp::core.intro` [section_header], `basecamp::core.section_settings`, `basecamp::core.section_overrides`
[section], `basecamp::core.pattern` [pattern], `basecamp::core.button`, `basecamp::core.buttons` [button], `basecamp::core.link` [link], `basecamp::core.content`, `basecamp::core.icon_list`
[bard], `basecamp::components.faq` [faq_accordion], `basecamp::components.testimonial`, `basecamp::components.contact_details`, `basecamp::components.address`,
`basecamp::components.socials` [contact], `basecamp::shell.nav_item` [header], `basecamp::entry.card` [card],
`basecamp::entry.settings` [floating_action], plus each
section's `basecamp::sections.{handle}`. Composition
through `import:` is the primary authoring mechanism — prefer it over duplicating fields. Note the
transitive core surface: `section_header` imports `intro` + `buttons`, `intro` imports `icon_list`,
and section-header text renders through the bard loop — which is why the bard component is core.

## Section header + Bard set rendering

- The section header is one file, `core/section_header/_section_header.antlers.html`; its `variant`
  (`left` | `center` | `narrow` | `split`) is its root's `data-variant`; the children style themselves with `group-data-[variant=…]/section-header:` utilities.
- Bard fields declare custom **sets** (buttons, icon_list, opening_hours, video, image, faq, badges,
  plus default text). `core/bard/_bard.antlers.html` loops and dispatches `{{ partial src="core/bard/sets/{type}" }}`
  → `core/bard/sets/_{type}.antlers.html`, so **every bard set view lives in `core/bard/sets/`** — the reason the whole
  bard component (content fieldset, figure/video markup, the rich-text CSS) is one core component. Sets
  that render another component (`_faq`, `_badges`, `_opening_hours`, `_buttons`) delegate to it,
  hence bard uses them.

## Tokens, shape and accessibility

- **Design tokens: one file, one `@theme` block.** `resources/css/theme.css` (the defaults, imported first by
  `basecamp.css`; a site overrides tokens in its own `theme.css`, an `@theme` block imported after the addon entry, so
  its values win and new tokens arrive with an update) declares **every token directly as a Tailwind theme variable** — `--color-primary`, `--color-footer`,
  `--radius-media`, `--header-logo-height`, … — so each is a CSS variable and a utility at once
  (`bg-footer`, `rounded-media`). There is no `--x` + `@theme inline` mapping layer: plain `@theme` vars are read at runtime, so overrides
  work. Grouped under short heading comments (the one addon file with comments): Brand ramp, Colors,
  Components, Typography, Layout and shape, Motion. Outside `@theme`, one plain `:root` rule holds
  `color-scheme: light dark` and `--header-scheme`/`--footer-scheme` (read by a style query, not a utility,
  and flipped in an `@media (prefers-color-scheme: dark)` rule — `@theme` can't hold a media query).
  **No other stylesheet and no view declares a value** — an update must be able to replace any view or stylesheet without
  touching a site's brand; a new token goes in `theme.css` under its heading. A coloured surface may *re-point* a token for
  what sits on it (the button and focus ring on the primary band, the ring on the footer and overlays): the block
  names itself with `data-surface` and `resources/css/core/surface/surface.css` holds the rule, token to token, never a
  literal colour and never a `[--color-…]` class in a view (see `.claude/docs/core/surface/README.md`). The marquee keyframes live in `theme.css`, inside `@theme` beside their `--animate-*` tokens.
  Tailwind drops tokens nothing uses. **Multisite**: the layout's `<html data-site="{{ site:handle }}">`;
  a site's extra brands are `[data-site="x"] {…}` blocks at the end of `theme.css`. Colors use
  **surface + `*-foreground` pairing**: `background`/`foreground`, `card`, `popover`, `primary`,
  `button`, `footer`, `header`, `page-header`, `secondary`, `muted`, `accent`, `overlay`, `border`, `ring`
  (+ `ring-on-surface`), `link`, `destructive`, `success`, `warning`, `info`, `rating`, `verified`, `whatsapp`.
  Convention: **`accent`** = light brand tint, **`muted`** = neutral hover/subtle surface + dim text,
  **`button`** = the primary-button fill (separate from `primary`; ships green), **`footer`** (defaults to
  `background`), **`header`** (defaults to `background`), **`page-header`** (defaults to `accent`),
  **`overlay`** = the dark layer over images (hero overlay, the cover card scrim; strengths stay per
  component). Repeated light values are references (`--color-card: var(--color-background)`), and colors
  that differ in dark mode are one `light-dark(<light>, <dark>)` value each. Widths are
  `--container-{narrow|content|wide|bleed}` (`max-w-*`), the section gap is `--spacing-section`, the page
  side padding `--spacing-gutter` (`px-gutter`) and the header bar height `--spacing-header` /
  `--spacing-header-md` (`h-header`, `top-header-md`); every title uses the `font-heading` utility
  (`--font-heading`, `--font-weight-heading` and `--font-heading-settings`, defined in `resources/css/core/heading/heading.css`); `<body>` carries `font-body` (`--font-weight-body`);
  breakpoints are Tailwind's defaults. New markup uses semantic utilities — never raw
  palette colors, never `black`/`white`.
  **Dark mode is pure CSS, OS-driven, no toggle** (deliberate — don't add a `.dark` class or JS):
  `color-scheme: light dark` + `light-dark()` colors; keyword tokens (`--*-scheme`) and
  non-color rules (logos `white_in_dark`) use `@media (prefers-color-scheme: dark)`. No `dark:` utilities in components. `--font-sans` ships as the system sans-serif stack — the addon loads no webfont; a site that wants one loads it itself and sets the token.
- **Corner radius is five tokens, by role.** `--radius-media` (`rounded-media`: images, videos, cover cards,
  the form wrapper), `--radius-card` (`rounded-card`: the default card and its icon chip; defaults to `--radius-media`), `--radius-button` (`rounded-button`: buttons and button-shaped nav
  pills; a full pill by default), `--radius-control` (`rounded-control`: form fields, alerts, dropdown
  items, media-list rows) and `--radius-review` (`rounded-review`: review/testimonial cards). Round icon
  buttons and avatars stay `rounded-full` (they are circles, not a brand choice); the stacked hero's
  `rounded-4xl` at the `bleed` breakpoint is art-directed and has no token.
- **The rich-text class is `.rich-text`, not `.prose`** — renamed so a site can add
  `@tailwindcss/typography` without both rule sets landing on the same block.
- **Accessibility is shipped, not optional.** `resources/css/core/focus/focus.css` puts a `:focus-visible` ring on
  every interactive element; the marquee and mobile menu honor `prefers-reduced-motion`; the header
  dropdown, mobile menu, and FAQ/testimonial toggles carry `aria-expanded`+`aria-controls` with
  keyboard (Escape) handling, and icon-only controls are labelled. Hidden UI is out of the tab order and
  accessibility tree — closed dropdowns are `visibility: hidden`, off-screen sidenav parts `inert` — and the open
  mobile menu traps focus in the header (`x-trap.inert.noscroll`). The layout stub carries the
  skip link + `<main id="main" tabindex="-1">` landmark. Hold new interactive markup to this bar.

## Other component contracts

- Globals blueprints (`resources/blueprints/globals/`: `brand`, `legal`, `header`,
  `footer`, `floating_action`, `articles`), each listed in its component's `files`. Global **sets**
  and navigation **definitions** (`content/…`; `main_nav` max_depth 3, `footer_nav`
  max_depth 2 matching the heading + links its column renders) are content — the CP needs those files to exist;
  a blueprint alone doesn't make a global or nav appear. Trees are written by the CP on first save.
- **Two layouts, one head.** `layout.antlers.html` (header, footer) and `minimal.antlers.html` (`shell/header/minimal`: logo only; `shell/footer/minimal`: the main business profile's address, the Legal global's KVK/BTW numbers and the Footer global's `policies` links) for landing pages; a collection picks one with Statamic's own `layout:` key, so there is no field and no variant value. Both are a dozen lines around `shell/head/head` (`{{ seo_pro:meta }}`, Vite, JSON-LD), which ends with the empty `shell/head/site` a site overrides for favicons, analytics and other addons' loaders. Breadcrumbs render nothing when `current_layout` is `minimal`. The two headers share `_logo`, the two footers `_logo` and `_copyright`; both footers render the floating action.
- **Main nav: one rule, no variants.** `shell/header/nav/_item` renders every dropdown item at every depth and
  calls itself for children: a link when the item has a `url`, a `<p>` label when it doesn't, plus the
  `description` / `icon` of `basecamp::shell.nav_item` when filled (presence-driven; `nav/_label` is the shared
  content). A "group" is just a URL-less item with children. Only the top level is special (the bar; children
  open a dropdown; on mobile, one sliding panel per top-level item, which lists the parent's own link first).
  `main_nav` has `max_depth: 3`. Nav items have no variant field and there are no depth-specific partials. Nav titles are short on purpose ("Main nav", "Footer nav", "Nav item"); the `navigation` folder
  names are Statamic's and can't change.
- **Header actions.** The `header` global holds an `actions` replicator of `button` sets.
  `shell/header/_header` renders it in the header's actions row (desktop, `lg+`) and `shell/header/_sidenav`
  repeats it as the last `<li>` of the mobile menu (`mt-auto`-pinned; carries `data-mobile-menu-item` so
  it joins the stagger, and `@click="toggleMenu()"`). Both dispatch `core/{type}/{type}` →
  `core/button/_button`, whose href comes from `{{ href }}`. The `basecamp::core.button` and `basecamp::core.link` fieldsets
  share one `link_type` vocabulary: `entry`, `url`, `tel`, `email`, `whatsapp`. One file: `submit="true"` swaps the `<a>`
  for a `<button type="submit">`. It takes **no `title` param**: it is always a pair and renders just
  `{{ slot }}` — text, and an inline `<svg>` icon before or after it if wanted (no icon fields, so editors
  can't add icons in the CP). Content-driven buttons pass the `basecamp::core.button` `title` field as the slot:
  `{{ partial src="core/button/button" }}{{ title }}{{ /partial }}`.
- **Composable footer.** Driven by the `footer` global's `columns` replicator; `shell/footer/_footer`
  dispatches each set to `shell/footer/columns/_{type}.antlers.html`. Column sets: `about`, `contact` (per business profile its address, contact and
  hours; `components/contact/_business_ids` directly under the address with one profile, once after the list with several; then the socials), `opening_hours` (one profile: its hours, no output when no day is filled; several: a list of the profiles), `nav` (one column per top-level nav item; picker falls back `menu:handle ?? menu ?? 'footer_nav'`).
  The footer grid uses `repeat(auto-fit, minmax(11rem,1fr))` at `lg`. **Toggle gotcha:** never
  `{{ if show_x ?? true }}` — `??` is non-strict, a saved `false` falls through; defaults live in
  the blueprint (`default: true`) and templates read the toggle plainly. The footer renders
  `shell/floating_action/_floating_action` once — hence the footer uses `floating_action`.
- **Breadcrumbs.** `components/breadcrumbs/_breadcrumbs.antlers.html` is self-contained (no params,
  rules-only): one `{{ nav:breadcrumbs }}` pair guarded *inside* the loop with `total_results > 1`
  and loop flags. First crumb is always the translated "Home"; deliberately **no BreadcrumbList JSON-LD** (host/SEO
  Pro concern). Rendered by `sections/page_header/_page_header` above the title.
- **Social proof.** `components/social_proof/_review_summary` (reads the `review` global, which **`letsdeploy/statamic-reviews`
  provides and fills** — Basecamp ships neither its blueprint nor its set, and the summary renders nothing without it) and
  `components/social_proof/_badges` (loops `brand:badges`, building hrefs from the link fieldset's
  `link_type`) — opted in per placement via independent `show_reviews`/`show_badges` toggles on
  hero + page_header (default on; each part renders nothing without data). Badges are also a Bard set. Sized `h-12 md:h-14` — distinct
  from the larger `labels` section.
- **Testimonials.** The `testimonials` set uses the source idiom (`inline` default | `collection`)
  through **one** partial, `components/testimonial/_testimonial.antlers.html` — presence-driven (`stars`
  optional → the star row *is* the review-ness; `url` renders "Verder lezen" else the Alpine clamp
  toggle, `x-data="review"` from `resources/js/components/review_clamp/review-clamp.js`). `basecamp::components.testimonial` is the
  single source of truth: the inline grid imports it, and a site's own testimonials collection
  (the addon ships none) imports it in its blueprint. Grid `name`/`url` map to entry `title`/`permalink`. The Google `reviews` section
  (`sections/reviews/_review` in `variants/_masonry` or the autoplaying `variants/_carousel`, picked by `reviews_variant`; collection-only) is a *different shape* and stays separate. Its `reviews`
  collection comes from the optional `letsdeploy/statamic-reviews` addon, so
  `_reviews` wraps everything in `{{ if has_reviews }}` and renders nothing without it.
- **Floating corner action.** Configured by the `floating_action` global,
  `shell/floating_action/_floating_action.antlers.html`, included once from `shell/footer/_footer`. `type`
  switch: `whatsapp` (default; `business_profile:contact:whatsapp`) or `button` (labelled pill from a `button`
  group). No global → WhatsApp branch.
- **Business details live in three places; there is no Company global.** How customers reach the business is the
  `business_profiles` collection: one entry per place it can be reached (`basecamp::entry.business_profile`:
  `address_visible`, `address` (`basecamp::components.address`), `contact` (a group of
  `basecamp::components.contact_details`: phone, email, whatsapp), `opening_hours`
  (`basecamp::components.opening_hours`), `note`, `team` + `team_label`, `cta`). How it presents itself is the **Brand** global (logos, `info`,
  `socials`, `badges`, `usps`). Its registration is the **Legal** global (`kvk`, `btw`, `registration_date`, plus `iban` and a registered `address` that no view prints: they are for a site's own documents, such as invoices). The unit
  is named after Google's Business Profile (Bedrijfsprofiel) and the toggle after its "Show business address to
  customers": the name holds for a business nobody can visit, where "location" would not. **Every site has at least
  one profile** and one or several run through the same code: the provider puts `has_business_profiles` and
  `business_profile` on the cascade (the profile being viewed, otherwise the first in the collection's order for the
  current site: the main one). A view that needs one profile reads `business_profile:…` (floating action, the form's
  WhatsApp button, the minimal footer, the rich-text `opening_hours` set); a view that shows them all loops
  `{{ collection:business_profiles as="profiles" }}` inside `{{ if has_business_profiles }}` (`location_hours`:
  one card, or a tab per profile; `asset_with_contact`: the three contact rows, or rows per profile labelled
  "Call {name}" / "WhatsApp {name}" / "Email {name}"; the footer's `contact` and `opening_hours` columns). `address_visible` is read plainly, so entries store it; off hides the
  address and turns the footer's hours heading into "Reachable". Profiles have pages only when the site gives the
  collection a `route`. `_contact`, `_address` and `opening_hours/_table` take their data as a param (`:source` /
  `:hours`) and render nothing without it; `_socials` reads the Brand global and `_business_ids` the Legal global
  directly. `_table` loops a list of day keys, is presence-driven and takes optional `caption`, `reachable`, `list`
  and `highlight_today` params. See
  `.claude/docs/components/business_profile/README.md`.
- **People are the `team` collection, never users.** One entry per person (`title` is the name, the Listing card's
  `featured_image` the photo and `excerpt` the short text, plus `role` from
  `basecamp::entry.team_member`); every site has it, published with `basecamp-site`. The article's `author` and the
  Form section's `receiver` are `entries` fields on `team`, a business profile has `team` + `team_label` (one line of
  names on the `profile` card), and a Cards section lists the collection (the default card prints `role` under the
  title). Users are only for logging in: Statamic needs Pro for more than one user, a person who never logs in should
  not have an account, and a user has a single photo where a multisite brand may want its own. See `.claude/docs/components/team/README.md`.
- **Media list.** `asset_with_contact` and `asset_with_links` are the same layout — an image beside a
  list of linked rows — so both render through `components/media_list` (`_media_list` as a pair, one
  `_item` per row with `label`, optional `meta` and its href from `{{ href }}`). Neither section has
  layout markup of its own.
- **Card contract (how a site adds its own collection).** `components/card` reads `title`, `content`
  or `excerpt`, `featured_image`, `icon`, `date`, `url` and `card_meta` from the entry. A site-built
  collection (vacancies, treatments…) gets the editable ones from a "Listing card" section in its blueprint that imports
  `basecamp::entry.card` (`featured_image`, `icon`, `excerpt`, `card_meta`); `title`, `url` and
  `date` come from the entry. It is then listed by the `cards` set with Source → Collection and needs no
  views. The cards section's custom rows reference the fieldset's `featured_image` and `icon` by field
  (`field: basecamp::entry.card.icon`), not by import, so they don't gain `excerpt`. Give the collection a `route` and `import: basecamp::page_builder` for detail pages.
- **Entry blocks: how a blueprint is put together.** `resources/fieldsets/entry/` holds what a site attaches to
  a collection's entries: `entry.card` (the card's fields) and `entry.settings` (`hide_floating_action`); the third
  block is `basecamp::page_builder`. `entry.article`, `entry.business_profile` and `entry.team_member` are the fields of the
  addon's own content types, used by their published blueprints. **Each goes in its own blueprint section** (`display`, optional
  `instructions`, `collapsible`) so it shows as one panel and the site controls the order — never import one
  loose among other fields. The published page blueprint (title; Page builder; Listing card and Entry settings, both
  collapsed) is this recipe and nothing else: no `content` field, no hand-written `featured_image`. The README's
  "Building a collection's blueprint" has the recipe. The fieldset and its section are titled "Listing card", not
  "Card": in the CP's fieldset picker a bare "Card" reads like one card of the Cards section. The Cards section decides the card variant, not the entry. A new attachable block goes in `entry/` with a row in that README table.
- **Cards are the listing for any collection.** There is no listing section
  per content type: the `cards` set lists whatever collection a site builds (`cards_variant`
  `default`|`cover`|`profile`, `cards_paginate` collection-only; `cards_limit` becomes per-page). **Cover cards**:
  the cover variant fills a 4/5 frame, title on a fixed black scrim; `components/card/_card`
  normalizes the variant once and dispatches `components/card/variants/{variant}` (one file per variant
  — never branch variants inside one template). The card image is a plain `assets` field (`featured_image`) rendered through `core/image/image`.
  Excerpts run `content | bard_text | strip_tags` — `bard_text` receives the *augmented* array, hence
  `strip_tags` after it; bare `strip_tags` on bard-with-sets TypeErrors. **Pagination**:
  `paginate="true"` changes the collection tag's shape (entries nest in `{{ entries }}`), so
  `sections/cards/_cards` has a dedicated branch and `components/pagination/_pagination` renders
  *inside* the tag pair.
- **Articles.** The one content type with a template of its own: `articles/show` renders an entry that has `basecamp::entry.article` (a `content` rich text and an `author`, a team member) and `basecamp::entry.card`, opening with the page-header band (title left, featured image right, uncropped) and one reading column below. Site differences (the contact card, share links) are fields on the Articles global, not template edits; the collection itself is an optional publish (`stubs/articles`, `--tag=basecamp-articles`). See `.claude/docs/components/article/README.md`.
- Interactivity uses **Alpine.js** plus its **`@alpinejs/collapse`** (FAQ `x-collapse`) and **`@alpinejs/focus`**
  (`x-trap` on the open mobile menu) plugins — `resources/js/basecamp.js` calls `Alpine.plugin(…)` for both, which doesn't break the
  never-import-`alpinejs` rule; the stories section uses
  **Embla Carousel** and the reviews `carousel` variant Embla plus **`embla-carousel-autoplay`** — all host-bundle deps. The map section has no script: it is a picture from Mapbox's Static Images API, addressed by the `static_map` tag (token from `MAPBOX_TOKEN` through `config/basecamp.php`). 
- **Images go through one partial, `core/image/image`** — a `<picture>` with an AVIF `<source>` and a WebP `<img>`, both built by
  Statamic's own `glide` tag (params `:image`, `class`, `sizes`, optional `alt`, `loading`, `ratio`;
  see `.claude/docs/core/image/README.md`). Image fields are plain `assets` fields (`max_files: 1`),
  read as `image:url` / `image:focus_css`. Each call site hand-writes `sizes` from its layout —
  update it when a grid changes.
- **Four tags, all in `src/Tags`**: `href` (every link), `json_ld` (`faq`, `article`), `static_map` (the Map section's picture and its Google Maps link) and `reading_time` (the article's minutes). A value that needs PHP to compute gets a tag; views never capture a tag into a variable.
- **JSON-LD is built in PHP, never inlined in Antlers.** `src/Tags/JsonLd.php` (plain
  arrays, no schema library) reads everything from the cascade via `$this->context`, so call sites take no
  params: `{{ push:json_ld }}{{ json_ld:faq }}{{ /push:json_ld }}` (`faq` and `article` are the schemas the addon ships; `article` is pushed by `articles/show`;
  renders nothing when the questions grid is empty). The layout stub renders `{{ stack:json_ld }}`
  in its `<head>`. Optional properties are omitted (not `null`), Bard text goes through
  `Modify::value(...)->bardText()->stripTags()->decode()`, and the tag's `script()` helper encodes with
  `JSON_HEX_TAG`/`JSON_UNESCAPED_SLASHES`/`JSON_UNESCAPED_UNICODE` (`JSON_HEX_TAG` stops a `</script>` in a value closing the element). New schema types belong here — but only content-shaped
  ones; site-shaped schemas (BreadcrumbList) stay the host/SEO Pro's concern.
