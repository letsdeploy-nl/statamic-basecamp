# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`letsdeploy/statamic-basecamp` is a **Statamic v6 starter theme** ("Basecamp"): a page-builder
system, a library of Antlers components and matching CSS, distributed as a **Statamic starter
kit** (`starter-kit.yaml`, `updatable: true`):

- **`starter-kit:install` copies everything into the site**, which owns it from then on.
  `composer update` never changes how a site renders; customizing = editing the site's files
  (human or AI). Sites trim what they don't use by deleting it. Accepted cost: upstream fixes don't
  flow to sites automatically — a site copies changed files from `vendor/…/export/` (or re-installs
  and `git checkout`s its brand/builder/content) and reviews `git diff`.
- **`export/` mirrors a site's tree.** Statamic copies the `export_paths` from `export/` to the same
  paths in the site — a plain copy, **no transforms**, no manifest, no install state. Five
  optional **modules** (prompted on install) carry the collection config + blueprint for `slices`
  (default yes), `articles`, `locations` (the `locations` **and** `team` collections — together, since a
  location's `team` field picks from `team`), `testimonials` and `vacancies`. `updatable: true` keeps the
  package in the site's `composer.json` for the runtime PHP. There is no post-install hook; the setup
  steps (entry lines, font) are in the README.
- **One folder per component, in `resources/views/{group}/{name}/`** (Angular-style), grouped by
  type (`core`, `components`, `shell`, `sections`, `features`), always the same shape: the entry
  view `_{name}.antlers.html`, other helper partials at the root, and partials dispatched by name
  in a named subfolder — `variants/` (section_header, hero, card), `sets/` (bard), `columns/`
  (footer), `nav/` (header). Only views live here.
- **CSS, JS and docs mirror that tree, the Statamic way:** **one** `resources/css/{group}/{name}/{kebab-name}.css`,
  at most one `resources/js/{group}/{name}/{kebab-name}.js`, and the component's
  `resources/docs/{group}/{name}/README.md` (folder names stay snake_case, matching the views
  folder). CSS/JS-only components (`core/focus`, `core/pattern`,
  `components/review_clamp`) have no views folder. Every token is in `resources/css/theme.css` (docs: `resources/docs/theme/README.md`). The
  background-pattern SVGs sit beside their stylesheet in `resources/css/core/pattern/patterns/`.
- **Fieldsets stay the Statamic way**, in `resources/fieldsets/{group}/{name}.yaml`, imported
  plainly (`import: sections.hero`) — no namespace, CP-editable like any site fieldset.
- The history: a hybrid model (code in vendor under a `basecamp::` view namespace, per-site
  `eject`) came first; then a pick-your-components installer with a `component.json` per folder,
  `requires` graph and section-stanza injection. Both were dropped for this full copy — with AI
  edits cheap, deleting what a site doesn't need beats maintaining a dependency graph. Fieldsets
  also briefly lived inside the component folders behind a `basecamp::` fieldset namespace; dropped
  because CP edits to namespaced fieldsets land in `resources/fieldsets/vendor/…` and silently
  shadow the file. A custom `php please basecamp` copy command (fill-missing, protected files) was
  replaced by Statamic's native starter-kit install. Don't re-propose any of these.

## Commands

```bash
composer install                 # PHP deps (Statamic 6, spatie/statamic-responsive-images, spatie/schema-org)
bun install                      # JS deps (only @tailwindcss/typography + TS types; no build step)

vendor/bin/phpunit               # run tests (Orchestra Testbench + Statamic AddonTestCase)
vendor/bin/phpunit --filter test_article   # run a single test
composer pint                    # code style
```

Host side — Statamic's starter-kit installer, no CLI of our own:

```bash
statamic new acme letsdeploy/statamic-basecamp                # new site
php please starter-kit:install letsdeploy/statamic-basecamp   # existing site (overwrites every exported file)
```

- The package has **no JS/CSS build step**. Component CSS ships raw (`@apply`) and is compiled by the
  host's Tailwind v4/Vite. The entries `resources/css/basecamp.css` (tokens first, then every
  component stylesheet) and `resources/js/basecamp.js` are **hand-maintained** — add/remove a line
  when you add/remove a component file. The host's `site.css` imports `./basecamp.css` after
  `tailwindcss`; `site.js` does `Alpine.plugin(basecamp)` (default export of `./basecamp`) before
  `Alpine.start()`. Component JS **never imports `alpinejs`** — it exports plain data factories
  (`export const review = () => ({…})`) and `basecamp.js` imports them and calls `Alpine.data`, so
  the site owns the one Alpine instance. **Every CSS file must be order-independent** — no
  rule may rely on another file loading first.
- `phpunit.xml` provides the testing env (array cache/session, sync queue). Tests extend
  `tests/TestCase.php`, which boots the addon via `Statamic\Testing\AddonTestCase`. For now the
  suite covers only the runtime PHP — `tests/JsonLdTagTest.php`. Components have no automated
  tests: verify them by installing into a fresh site — `composer create-project statamic/statamic`,
  add this repo as a `path` repository, `php please starter-kit:install letsdeploy/statamic-basecamp
  --local`, wire `site.css`/`site.js`, `npx vite build`.

## Architecture

### Package layout

```
starter-kit.yaml               # export_paths, the slices/articles/locations/testimonials/vacancies modules, updatable: true
export/                        # everything a site gets, at its site path:
  resources/views/{group}/{name}/  # one folder per component; group = core|components|shell|sections|features
  resources/css/{group}/{name}/    # its stylesheet (mirrors views/)
  resources/css/theme.css        # every token, one @theme block — the site's brand
  resources/js/{group}/{name}/     # its script, if any
  resources/docs/{group}/{name}/README.md  # its docs (Usage / Fields / Files / Notes / Uses)
  resources/views/layout.antlers.html, default.antlers.html, errors/404.antlers.html
  resources/fieldsets/{group}/*.yaml    # component fieldsets
  resources/fieldsets/page_builder.yaml # every section's stanza
  resources/blueprints/…       # page, globals, main_nav (+ slice/articles/locations/team/testimonials/vacancies via modules)
  resources/css/basecamp.css, resources/js/basecamp.js   # the entries (export_paths ship all of resources/css + resources/js)
  resources/svg/…              # the icon set
  content/globals|navigation/… # global sets, nav definitions (+ collections via modules)
resources/lang/nl.json         # CP translations (runtime, stays in the package)
src/Tags/JsonLd.php            # the one runtime tag
```

Paths elsewhere in this file are **site paths** (`resources/views/…`); in this repo they live
under `export/`. A new top-level export dir must be added to `export_paths` (or a module).

### Runtime surface (src/ServiceProvider.php)

Deliberately tiny — it's all `composer update` can still change on a site:
- the `json_ld` tag (autoloaded), `nl.json` CP translations, and the `fontawesome` icon set over
  the host's `resources/svg`. The payload sits in `export/`, not `resources/`, so Statamic's addon
  auto-registration finds no views/fieldsets/blueprints to register — nothing to switch off.

### Installing (Statamic's starter-kit installer)

`starter-kit:install` copies every `export_paths` file (and each accepted module's) over the site's
— **unconditionally**: no fill-missing, no protected files. On a fresh site that's the point (it
replaces the scaffold's layout, default template and 404). On a live site, re-installing overwrites
the brand (`resources/css/theme.css`), the trimmed `page_builder.yaml` and collection/global config — entries
and global values live elsewhere and survive. Non-interactive installs take each module's
`default` (slices yes, articles/locations/testimonials/vacancies no).

### Dependencies between components

Nothing tracks them, and everything ships together, so they only matter when a site **deletes**
something. Each component's README lists what it uses (`## Uses`). Notable chains: section-header
text renders through the bard loop, and the bard sets render `faq_accordion`, `social_proof`
(→ `contact`) and `opening_hours`; the layout renders the header and footer; the footer renders
`contact`, `opening_hours` and `floating_action`.

### Page builder (the core)

- `resources/fieldsets/page_builder.yaml` is a Replicator whose sets are organised in **set groups**
  (the CP's "add block" picker shows them as sections): `intro` (hero, page_header), `content`
  (content, panels, asset_with_links, stories, quote, notice), `lists` (cards, faq, labels), `social_proof`
  (reviews, testimonials, logos), `actions` (form, asset_with_contact, location_hours), `advanced` (slice,
  embed). Each section is one stanza (`display`, `icon`, `instructions`,
  `fields: [{import: sections.{handle}}]`). Groups are editor-facing only — saved content stores just
  the set `type`, so moving a set between groups never breaks content. Sites remove the stanzas
  they don't want.
- The page blueprint imports it unqualified: `import: page_builder`. Same for the slice and
  testimonials blueprints.
- The loop `core/page_builder/_page_builder.antlers.html` dispatches each set to
  `{{ partial src="sections/{type}/{type}" }}` → `resources/views/sections/{type}/_{type}.antlers.html`
  (the partial tag only underscores the last segment). So **folder name = set handle, snake_case**,
  and a section a site builds itself (`sections/pricing/_pricing.antlers.html` +
  `resources/fieldsets/sections/pricing.yaml` + a stanza) works with no extra mechanism.
  `default.antlers.html` renders the loop inside the layout's `<main>`; `sections/slice/_slice`
  loops the same way.
- Sections: hero, page_header, logos, asset_with_links, asset_with_contact,
  labels, slice, cards, reviews, testimonials, content, faq, panels, stories, quote, notice, form, location_hours, embed.

### Section wrapper + slot pattern

Most sections wrap their body in the shared section component:

```antlers
{{ partial src="core/section/section" }}
    …section body…
{{ /partial }}
```

`core/section/_section.antlers.html` resolves the `variant` with precedence `overrides ?? settings ?? 'default'`,
emits an optional `#section_id`, and conditionally renders a section header. Those values come from the
`core.section_settings` fieldset (a `settings` group); only the `variant` and `pattern` can be overridden per placement by
`core.section_overrides` (an `overrides` group). The pattern resolves `overrides:pattern ?? settings:pattern`;
the override is an inlined clearable button group (no default, so empty = keep the slice's pattern). Content width is a developer choice set via a `content_width`
param on the section partial (`narrow` caps the reading column, `default` is full width) — not an editor
field; `content` and `form` pass `narrow`. Full-bleed sections like `hero` opt out and render their own `<section>`.

**Vertical spacing is rules-only — never a field.** The CSS uses a "space-before" model: each section owns
only the gap *above* it, so a colored last band sits flush against the footer for free. The one
exception is `.section--variant-default:last-child`, which gets a bottom margin: the footer lives
outside `<main>` in the layout, so no sibling rule can put a gap above it. The
gap is derived in `resources/css/core/section/section.css` from the block's variant and its preceding sibling — plain
sections always keep a gap; colored bands (`primary`/`secondary`) keep interior padding plus an outer gap,
**except** they hug the page top or a header (`.hero`/`.page-header`) directly above them. Two bands in a row never show page background between them (the second drops `mt`); bands of the same variant join into one surface (the second also drops `pt`). This relies on
all `<section>`s being flat siblings in the builder loop.

### Background patterns

Its own core component, `core/pattern`, **mixed into** the block that offers it (not a wrapper). The
`core.pattern` fieldset is a `pattern` button group (`none` (default) | `mountain`; empty from older content
also = none), imported inside `core.section_settings` (→ `settings:pattern`) and top-level in
`sections.page_header` (→ `pattern`). A chosen value adds `pattern pattern--{v}` to the block's root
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

### Composable fieldsets

Fieldsets live in `resources/fieldsets/{group}/` and are imported by plain handle — owner in brackets:
`core.section_header`, `core.intro` [section_header], `core.section_settings`, `core.section_overrides`
[section], `core.pattern` [pattern], `core.button`, `core.buttons` [button], `core.link` [link], `core.content`, `core.icon_list`
[bard], `components.faq` [faq_accordion], `components.testimonial`, `components.contact_details`, `components.address`,
`components.socials` [contact], `shell.nav_item` [header], `features.article`, `features.article_content` [articles], plus each
section's `sections.{handle}`. Composition
through `import:` is the primary authoring mechanism — prefer it over duplicating fields. Note the
transitive core surface: `section_header` imports `intro` + `buttons`, `intro` imports `icon_list`,
and section-header text renders through the bard loop — which is why the bard kit is core.

### Section header + Bard set rendering

- The section header is rendered by variant: `core/section_header/variants/{left|narrow|split}`.
- Bard fields declare custom **sets** (buttons, icon_list, opening_hours, video, image, faq, badges,
  plus default text). `core/bard/_bard.antlers.html` loops and dispatches `{{ partial src="core/bard/sets/{type}" }}`
  → `core/bard/sets/_{type}.antlers.html`, so **every bard set view lives in `core/bard/sets/`** — the reason the whole
  kit (content fieldset, figure/video markup, prose/video/figure CSS) is one core component. Sets
  that render another component (`_faq`, `_badges`, `_opening_hours`, `_buttons`) delegate to it,
  hence bard uses them.

### Styling: BEM + Tailwind `@apply` (see `resources/docs/theme/README.md` for the full token contract)

- **One stylesheet per component**, named after it in kebab-case (`section-header.css`), holding all
  its BEM blocks — base block first, then variants. The `--variant-{v}` modifier mirrors the
  fieldset YAML key 1:1, and the default modifier is always emitted (no implicit state). Spacing is
  *not* a modifier. **Order-independent across files:** no rule may rely on another component's
  stylesheet loading first.
- Templates carry **only BEM classes — no inline Tailwind**. Exception: the `layout.antlers.html`
  stub is host scaffolding — its skip link uses `sr-only focus:not-sr-only` utilities.
- **Design tokens: one file, one `@theme` block.** `resources/css/theme.css` (shipped, site-owned, imported
  first by `basecamp.css`; re-installing overwrites it, updates are merged by diffing it against the vendor
  copy) declares **every token directly as a Tailwind theme variable** — `--color-primary`, `--color-footer`,
  `--radius-media`, `--header-logo-height`, … — so each is a CSS variable and a utility at once
  (`bg-footer`, `rounded-media`). No shadcn `--x` + `@theme inline { --color-x: var(--x) }` mapping layer
  (dropped: it doubled every name for nothing; plain `@theme` vars are read at runtime, so overrides still
  work). Grouped under short heading comments (the one kit file with comments): Brand ramp, Colors,
  Components, Typography, Layout and shape, Motion. Outside `@theme`, one plain `:root` rule holds
  `color-scheme: light dark` and `--header-scheme`/`--footer-scheme` (read by a style query, not a utility,
  and flipped in an `@media (prefers-color-scheme: dark)` rule — `@theme` can't hold a media query).
  **No other stylesheet declares a value** — a site must be able to replace any component stylesheet with
  upstream's; a new token goes in `theme.css` under its heading. Component CSS may *re-point* a token on a
  surface (`--color-ring: var(--color-ring-on-surface)` on the primary band, footer, hero overlay,
  cover/location card bodies) but never set a literal. Keyframes live with their one user (`logos.css`).
  Tailwind drops tokens nothing uses. **Multisite**: the layout's `<html data-site="{{ site:handle }}">`;
  a site's extra brands are `[data-site="x"] {…}` blocks at the end of `theme.css`. Colors use
  **surface + `*-foreground` pairing**: `background`/`foreground`, `card`, `popover`, `primary`,
  `button`, `footer`, `header`, `page-header`, `secondary`, `muted`, `accent`, `overlay`, `border`, `ring`
  (+ `ring-on-surface`), `link`, `destructive`, `success`, `warning`, `info`, `rating`, `verified`, `whatsapp`.
  Convention: **`accent`** = light brand tint, **`muted`** = neutral hover/subtle surface + dim text,
  **`button`** = the primary-button fill (separate from `primary`; ships green), **`footer`** (defaults to
  `primary`), **`header`** (defaults to `background`), **`page-header`** (defaults to `accent`),
  **`overlay`** = the dark layer over images (hero overlay, cover/location scrims; strengths stay per
  component). Repeated light values are references (`--color-card: var(--color-background)`), and colors
  that differ in dark mode are one `light-dark(<light>, <dark>)` value each. Widths are
  `--container-{narrow|content|wide|page}` (`max-w-*`), the section gap is `--spacing-section`;
  breakpoints are Tailwind's defaults. New component CSS must `@apply` semantic utilities — never raw
  palette colors, never `black`/`white`.
  **Dark mode is pure CSS, OS-driven, no toggle** (deliberate — don't add a `.dark` class or JS):
  `color-scheme: light dark` + `light-dark()` colors; keyword tokens (`--*-scheme`) and
  non-color rules (logos `white_in_dark`) use `@media (prefers-color-scheme: dark)`. No `dark:` utilities in components. The host loads the `Barlow` font.
- **Corner radius is one token.** `--radius-media` (default `0.75rem`, same in dark mode) is the
  `rounded-media` utility; the card + icon chip, form wrapper, video, and the `*__media` wrappers
  `@apply` it. Review/testimonial cards use their own `--radius-review` (`rounded-review`); the hero's
  `rounded-4xl` is art-directed and has no token.
- **Accessibility is shipped, not optional.** `resources/css/core/focus/focus.css` puts a `:focus-visible` ring on
  every interactive element; the marquee and mobile menu honor `prefers-reduced-motion`; the header
  dropdown, mobile menu, and FAQ/testimonial toggles carry `aria-expanded`+`aria-controls` with
  keyboard (Escape) handling, and icon-only controls are labelled. Hidden UI is out of the tab order and
  accessibility tree — closed dropdowns are `visibility: hidden`, off-screen sidenav parts `inert` — and the open
  mobile menu traps focus in the header (`x-trap.inert.noscroll`). The layout stub carries the
  skip link + `<main id="main" tabindex="-1">` landmark. Hold new interactive markup to this bar.

### Other component contracts

- Globals blueprints (`resources/blueprints/globals/`: `brand`, `company`, `header`,
  `footer`, `review`, `floating_action`), each listed in its component's `files`. Global **sets**
  and navigation **definitions** (`content/…`, `main_nav` max_depth 3 / `footer_nav`
  max_depth 2 matching what the partials render) are content — the CP needs those files to exist;
  a blueprint alone doesn't make a global or nav appear. Trees are written by the CP on first save.
- **Header actions.** The `header` global holds an `actions` replicator of `button` sets.
  `shell/header/_header` renders it in `.header__actions` (desktop, `lg+`) and `shell/header/_sidenav`
  repeats it as the last `<li>` of the mobile menu (`mt-auto`-pinned; carries `mobile-menu-item` so
  it joins the GSAP stagger, and `@click="toggleMenu()"`). Both dispatch `core/{type}/{type}` →
  `core/button/_button`, which builds `tel:`/`mailto:`/wa.me hrefs from the button fieldset's `link_type` — its
  keys are `tel`/`email`, unlike the *link* fieldset's `mail`. One file: `submit="true"` swaps the `<a>`
  for a `<button type="submit">`. It takes **no `title` param**: it is always a pair and renders just
  `{{ slot }}` — text, and an `{{ svg }}` icon before or after it if wanted (no icon fields, so editors
  can't add icons in the CP). Content-driven buttons pass the `core.button` `title` field as the slot:
  `{{ partial src="core/button/button" }}{{ title }}{{ /partial }}`.
- **Composable footer.** Driven by the `footer` global's `columns` replicator; `shell/footer/_footer`
  dispatches each set to `shell/footer/columns/_{type}.antlers.html`. Column sets: `about`, `contact` (one location → its
  address, hours and contact with `company:contact` as `:fallback`; otherwise `company:contact`, plus a
  `.footer__locations` list of names (linked when routed) for several — deliberately not every location in
  full; ends with `components/contact/_business_ids`), `opening_hours` (no output without locations), `nav` (one column per top-level nav item; picker falls back `menu:handle ?? menu ?? 'footer_nav'`).
  `.footer__grid` uses `repeat(auto-fit, minmax(11rem,1fr))` at `lg`. **Toggle gotcha:** never
  `{{ if show_x ?? true }}` — `??` is non-strict, a saved `false` falls through; defaults live in
  the blueprint (`default: true`) and templates read the toggle plainly. The footer renders
  `shell/floating_action/_floating_action` once — hence the footer uses `floating_action`.
- **Breadcrumbs.** `components/breadcrumbs/_breadcrumbs.antlers.html` is self-contained (no params,
  rules-only): one `{{ nav:breadcrumbs }}` pair guarded *inside* the loop with `total_results > 1`
  and loop flags. First crumb is always "Home"; deliberately **no BreadcrumbList JSON-LD** (host/SEO
  Pro concern). Rendered by `sections/page_header/_page_header` above the title.
- **Social proof.** `components/social_proof/_review_summary` (reads the `review` global) and
  `components/social_proof/_badges` (loops `company:badges`, building hrefs from the link fieldset's
  `link_type`) — opted in per placement via independent `show_reviews`/`show_badges` toggles on
  hero + page_header (default on; each part renders nothing without data). Badges are also a Bard set. Sized `h-12 md:h-14` — distinct
  from the larger `labels` section.
- **Testimonials.** The `testimonials` set uses the source idiom (`inline` default | `collection`)
  through **one** partial, `components/testimonial/_testimonial.antlers.html` — presence-driven (`stars`
  optional → the star row *is* the review-ness; `url` renders "Verder lezen" else the Alpine clamp
  toggle, `x-data="review"` from `resources/js/components/review_clamp/review-clamp.js`). `components.testimonial` is the
  single source of truth: the inline grid imports it, and so does the `testimonials_collection`
  feature's blueprint (a dated **routed** collection, tabbed with a full page builder for detail
  pages). Grid `name`/`url` map to entry `title`/`permalink`. The Google `reviews` section
  (`sections/reviews/_review` in `_review_masonry` or the autoplaying `_review_carousel`, picked by `reviews_variant`; collection-only) is a *different shape* and stays separate.
- **Floating corner action.** Configured by the `floating_action` global,
  `shell/floating_action/_floating_action.antlers.html`, included once from `shell/footer/_footer`. `type`
  switch: `whatsapp` (default; `company:contact:whatsapp`) or `button` (labelled pill from a `button`
  group). No global → WhatsApp branch.
- **Locations.** Optional (`locations` module, installs `team` too). Templates guard every
  `{{ collection:locations }}` / `collection:count` with `has_locations` — a cascade variable set in
  `ServiceProvider` (`Collection::handleExists('locations')`) — because the collection tag throws on a
  missing collection: `{{ location_count = 0 }}{{ if has_locations }}{{ location_count = {collection:count in="locations"} }}{{ /if }}`
  (assignments inside `if` persist). Physical places are entries in the `locations` collection (orderable, unrouted by
  default — a site opts into location pages by adding a `route`); people are entries in `team`, picked
  per location through an entries field (one person can work at several places). There is **no default
  location**: a single-location site simply has one entry. Templates never branch on "single vs multiple" data shape — they count
  (`{{ location_count = {collection:count in="locations"} }}`, a tag result that *does* capture fine)
  and loop `{{ collection:locations }}`. A location: `title`, `featured_image`, `team` + `team_label`,
  `cta` (a `core.button` group), `opening_hours` (`components.opening_hours`), and two CP sections — `contact`
  (group of `components.contact_details`: phone, email, whatsapp) and `address` (`components.address`)
  — plus a Page tab with the page builder for routed sites. Inside a
  location loop, an unrouted entry's `url` is empty and does **not** fall through to the page's `url`.
- **Team.** Ships in the `locations` module (config + blueprint only). People are entries in the `team` collection (orderable, unrouted by default — like locations, a
  site opts into member pages by adding a `route`). A member: `title` (name), `role`, `content` (short
  textarea description) and `featured_image` in the sidebar, plus a Page tab with the page builder for
  routed sites. `title`/`content`/`featured_image` are the plain card field names, so the `cards` section
  lists members with the ordinary `default` card (`cards_collection: team`) — no team-specific variant;
  routed members link their card. `role` is not rendered on cards.
- **Contact details belong to the Company; a location may override them.** `company:contact` (a group of
  `components.contact_details`: phone, email, whatsapp) is the business's contact and works without
  locations (a zzp'er). A location's `contact` group is an optional per-field override; its `address` is
  location-only. Socials exist only on the Company global (no per-location socials for now). The Company
  global also holds `info`, `registration_date`, `kvk`/`btw`, `badges` and `socials` (`components.socials`).
  `_contact` takes `:source` plus an optional `:fallback` (per field `source:x ?? fallback:x`); `_address`
  takes `:source` and renders nothing without it; `_socials` takes no source and always shows
  `company:socials`. Rule: **location-bound** spots (`location_hours`, footer contact with one location)
  pass `:source="contact" :fallback="company:contact"`; **business-wide** spots (floating WhatsApp, form
  WhatsApp CTA) read `company:contact` only; `asset_with_contact` lists `company:contact` unprefixed and
  then each location's own `contact` prefixed with its title (only fields the location fills). wa.me links use `regex_replace('[^0-9]', '')`
  (POSIX ERE — no delimiters). The social icon svgs ship in `resources/svg`. **Opening hours** live
  only on locations (no company fallback); `components/opening_hours` picks `single` for one location and
  `by_day` (per-weekday rows listing every location, via `opening_hours[day]`) for several;
  `_table` is presence-driven and takes an optional `caption` param.
- **Vacancies.** The `vacancies` module is config + blueprint only: `content/collections/vacancies.yaml`
  (route `/vacatures/{slug}`, `structure` with `max_depth: 1` for manual order, no `template`, so the
  default page-builder template renders it) and `resources/blueprints/collections/vacancies/vacancy.yaml`
  (`title` "Job title", `content` textarea "Summary", `import: page_builder`, sidebar `icon` xor
  `featured_image`, `slug`). The field names match what `components/card` reads, so the listing is
  the `cards` set with Source → Collection, Vacancies, Variant → Default. No views, no section.
- **Articles.** The `articles` feature ships a dated `articles` collection (`content/collections/articles.yaml`,
  route `/artikelen/{slug}`, template `features/articles/show`), its blueprint (`import: features.article`) and
  the folder — whose `show.antlers.html` *is* the collection template (a non-underscored view, so
  the CP template picker lists it). No page builder on articles. Field contract `features.article`
  (`featured_image` responsive, `author` users max 1, `import: features.article_content`);
  `article_content.yaml` is a dedicated Bard keeping the default `content` handle so the
  excerpt/read-time idioms apply (`content | bard_text | strip_tags | word_count | divide:200 |
  ceil` — `bard_text` receives the *augmented* array, hence `strip_tags` after it; bare `strip_tags`
  on bard-with-sets TypeErrors). There is **no `articles` section** — the `cards` set is the listing
  (`cards_variant` `default`|`cover`, `cards_paginate` collection-only; `cards_limit` becomes
  per-page). **Cover cards**: `card--variant-cover` fills a 4/5 frame, title on a fixed black scrim;
  `components/card/_card` normalizes the variant once and dispatches `components/card/variants/{variant}` (one file per variant
  — never branch variants inside one template). The card `<img>` reads
  `{{ featured_image:src ?? featured_image }}`. **Pagination**: `paginate="true"` changes the
  collection tag's shape (entries nest in `{{ entries }}`), so `sections/cards/_cards` has a dedicated branch
  and `components/pagination/_pagination` renders *inside* the tag pair.
- Interactivity uses **Alpine.js** plus its **`@alpinejs/collapse`** (FAQ `x-collapse`) and **`@alpinejs/focus`**
  (`x-trap` on the open mobile menu) plugins — `basecamp.js` calls `Alpine.plugin(…)` for both, which doesn't break the
  never-import-`alpinejs` rule; the header additionally uses **GSAP** (sidenav stagger), the stories section
  **Embla Carousel** and the reviews `carousel` variant Embla plus **`embla-carousel-autoplay`** — all host-bundle deps. Images use **spatie/statamic-responsive-images** (`type: responsive`,
  `{{ responsive:image }}`), required by the package.
- **JSON-LD is built in PHP, never inlined in Antlers.** `src/Tags/JsonLd.php` (spatie/schema-org
  fluent builders) reads everything from the cascade via `$this->context`, so call sites take no
  params: `{{ push:json_ld }}{{ json_ld:article }}{{ /push:json_ld }}` (likewise `json_ld:faq`;
  renders nothing when the questions grid is empty). The layout stub renders `{{ stack:json_ld }}`
  in its `<head>`. Optional properties are omitted (not `null`), Bard text goes through
  `Modify::value(...)->bardText()->stripTags()->decode()`, and spatie's `toScript()` encodes with
  `JSON_HEX_TAG`/`JSON_UNESCAPED_SLASHES`. New schema types belong here — but only content-shaped
  ones; site-shaped schemas (BreadcrumbList) stay the host/SEO Pro's concern.

## Adding a page-builder section

1. Create `resources/views/sections/{handle}/` (snake_case) with `_{handle}.antlers.html` (wrap the body in
   `core/section/section` unless full-bleed like `hero`), `resources/fieldsets/sections/{handle}.yaml` (importing
   `core.section_header` / `core.section_settings` as appropriate) and
   `resources/css/sections/{handle}/{kebab-handle}.css` named after its BEM block (plus
   `resources/js/sections/{handle}/{kebab-handle}.js` if it needs Alpine data).
2. Add its stanza (`display`, `icon`, `instructions`, `import: sections.{handle}`) to the fitting
   group in `resources/fieldsets/page_builder.yaml`, and its CSS/JS lines to `resources/css/basecamp.css` /
   `resources/js/basecamp.js` (all under `export/`).
3. Drive every modifier class from a fieldset key; keep the CSS order-independent.
4. Write its `resources/docs/sections/{handle}/README.md` (what it is, Usage, Fields, Files, Notes, Uses) — no inline comments.
5. Install the kit into a fresh site and check it renders (see Commands).

## Conventions & gotchas

- **No inline comments in component files** (Antlers `{{# #}}`, CSS `/* */`, JS `//`). Everything
  worth explaining — params, presence rules, gotchas, accessibility reasons — goes in the
  component's `resources/docs/{group}/{name}/README.md` (Usage / Files / Notes / Uses). Change the code → update its README.
- Reference views by **plain slash paths** (`{{ partial src="components/card/card" }}`, `components/card/variants/{variant}`)
  and fieldsets by plain handles (`import: core.section_settings`). The host builder is
  `import: page_builder` (`resources/fieldsets/page_builder.yaml`).
- Published files are real files at their site path in the package — never heredocs, never
  generated at publish time.
- **Every non-pair partial call is self-closing** (`{{ partial src="components/contact/address" :source="address" /}}`).
  A bare `{{ partial … }}` gets paired with a later `{{ /partial }}` in the same template (the section
  wrapper, a button) — it silently swallows the markup in between, or throws "Unclosed if" / "Unpaired
  else" when the pairing crosses a control structure. Only `core/section/section`, `core/button/button`
  and `core/{type}/{type}` are used as pairs.
- Don't capture a tag's result into a variable (`{{ x = {nav:breadcrumbs} }}` rendered nothing,
  silently). Loop the tag pair directly and gate inside it with loop meta variables
  (`total_results`, `first`, `last`); unbalanced *HTML* across iterations is fine, only Antlers
  pairs must nest (see `components/breadcrumbs/_breadcrumbs`).
- In tests, `Antlers::parse($str, $data)` runs **untrusted** by default and silently skips tags —
  pass `trusted: true` to exercise a tag (see `tests/JsonLdTagTest.php`). Rendering through `view()`
  is unaffected.
- `composer.json` sets `minimum-stability: dev` to track Statamic 6 — expect upstream churn.
