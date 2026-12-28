# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`letsdeploy/statamic-basecamp` is a **Statamic v6 addon** ("Basecamp"): a page-builder system, a
library of Antlers components and matching CSS. It **stays installed** in the site
(`composer require`), owns the views, fieldsets, styles and scripts, and a site overrides any of
them with a file of its own:

- **The addon owns the code; the site owns its brand, content and overrides.** A site holds
  `site.css`, `site.js`, its own `theme.css` (only the tokens it changes), the published content
  and collection blueprints, and whatever it overrode. Nothing else is copied. `composer update`
  therefore changes how a site renders — release with semver and say what changed.
- **Overrides are plain files, one mechanism per kind** (the table is in the README's "Make it
  yours"): a view at the same path under the site's `resources/views`; a fieldset in
  `resources/fieldsets/vendor/basecamp/…` (where CP edits land too); a globals or navigation
  blueprint at its normal site path; a token in the site's `@theme`; a script by registering
  `Alpine.data` again; a translation in the site's `lang/nl.json`.
- **Views resolve by plain path, no namespace.** The provider calls `View::addLocation()` with the
  addon's `resources/views`, which Laravel searches *after* the site's. Every partial call stays
  `{{ partial src="sections/hero/hero" }}`; the layout, `default` template and `errors/404` resolve
  the same way. Consequence: a fresh Statamic site must delete its scaffold `layout`, `default`
  and `errors/404` views, or they shadow the addon's (README step 2). A `basecamp::` view
  namespace is registered too but nothing uses it.
- **Fieldsets are namespaced `basecamp::`** (`import: basecamp::sections.hero`,
  `field: basecamp::core.buttons.buttons`). Statamic's addon provider registers
  `resources/fieldsets` under the namespace; `$fieldsetNamespace` pins it to `basecamp`. The CP lists
  them as one "Basecamp" group. One namespace per folder (`basecamp_sections::hero`, for a grouped CP
  list) was tried and dropped as not worth the extra provider code; don't re-propose.
- **Blueprints, by what Statamic allows.** Globals and navigation blueprints stay in the addon and are
  registered with `Blueprint::setFallback('globals.brand', …)` — used when the site has no file at
  that path. Collection blueprints can't work that way: `Collection::entryBlueprints()` lists the
  site's folder, and `Blueprint::addNamespace('collections.pages', …)` throws in
  `getNamespaceAndHandleFromPath` (tried, Statamic 6). So the page and slice blueprints are
  **published** into the site. Don't re-try the namespace route without checking Statamic changed.
- **What has to live in the site is published by Laravel's `vendor:publish`**, from `stubs/`
  (each mirrors the site root): `--tag=basecamp-site` (`stubs/site`: global sets, navigation
  definitions, the `slices` collection, the page and slice blueprints). Existing files are skipped unless `--force`.
  **No demo content ships**: no home page, no trees, no global values (the footer starts with
  no columns, so it shows just the site name and copyright line until the Footer global is filled). Statamic's scaffold home page and its `home`
  template stay until the site replaces them; nav trees are written by the CP on first save. A
  `basecamp-demo` tag existed briefly and was removed; don't re-add it. Statamic's
  `$publishables` / publish-after-install is not used: it targets `public/vendor` and forces.
- **Not a starter kit.** There is no `starter-kit.yaml`, no `export/`, no post-install hook, no CLI
  of our own. The README lists the npm packages a site installs.
- **The addon is the website, not its content types**: it ships no collections besides `slices`.
  Articles, locations, team, testimonials and vacancies were all removed — a site that needs one
  builds it itself, on the same field names the components read (see Card contract below). Don't
  re-add them. No composer dependencies beyond `statamic/cms`; `letsdeploy/statamic-reviews` is a
  `suggest` and provides the `reviews` collection the Reviews section reads.
- **Every site using Basecamp is the owner's own.** Breaking changes need no migration tooling or
  compatibility layer — say what breaks.
- **One folder per component, in `resources/views/{group}/{name}/`** (Angular-style), grouped by
  type (`core`, `components`, `shell`, `sections`), always the same shape: the entry
  view `_{name}.antlers.html`, other helper partials at the root, and partials dispatched by name
  in a named subfolder — `variants/` (hero, card, logos, reviews), `sets/` (bard), `columns/`
  (footer), `nav/` (header). Only views live here.
- **Styling is inline Tailwind in the views; JS and docs mirror that tree, the Statamic way:** at most one
  `resources/js/{group}/{name}/{kebab-name}.js`, and the component's
  `resources/docs/{group}/{name}/README.md` (folder names stay snake_case, matching the views
  folder). Only five component stylesheets exist, at the same mirrored path (`resources/css/{group}/{name}/{kebab-name}.css`):
  `core/bard`, `core/focus`, `core/pattern`, `core/section` and `sections/form` (see Styling). CSS/JS-only components (`core/focus`, `core/pattern`,
  `components/review_clamp`) have no views folder. Every token is in `resources/css/theme.css` (docs: `resources/docs/theme/README.md`). The
  background-pattern SVGs sit beside their stylesheet in `resources/css/core/pattern/patterns/`.
- The history: a hybrid model (code in vendor under a `basecamp::` *view* namespace, per-site
  `eject`) came first; then a pick-your-components installer with a `component.json` per folder,
  `requires` graph and section-stanza injection; then a starter kit that copied everything into the
  site and removed itself (sites drifted and fixes never reached them). The current addon is the
  first model without its two costs: no view namespace (plain paths + fallback location) and no
  eject command (an override is just a file). Don't re-propose the installer, the starter kit, a
  copy/eject command, or a view namespace in partial calls.

## Commands

```bash
composer install                 # PHP deps (Statamic 6)

vendor/bin/phpunit               # run tests (Orchestra Testbench + Statamic AddonTestCase)
vendor/bin/phpunit --filter test_faq       # run a single test
composer pint                    # code style
```

Host side:

```bash
composer require letsdeploy/statamic-basecamp
php artisan vendor:publish --tag=basecamp-site            # globals, navs, slices, page + slice blueprints
```

- The package has **no JS/CSS build step**. The views' utilities and the few stylesheets (raw `@apply`) are compiled by the
  host's Tailwind v4/Vite. **Two entry files, both in the addon**: `resources/css/basecamp.css`
  (imports `theme.css`, then the five stylesheets, and carries `@source "../views"` — Tailwind skips
  `vendor/`, so without it no utility from the views is generated) and `resources/js/basecamp.js`
  (an Alpine plugin: `Alpine.plugin(collapse)`, `Alpine.plugin(focus)` and one `Alpine.data(…)` per
  factory; it also exports the `components` map). The site's `site.css` is `@import "tailwindcss"`,
  the addon entry, then its own `./theme.css`; its `site.js` is `Alpine.plugin(basecamp);
  Alpine.start()`. **Add a line to the entry when you add a component stylesheet or script.**
  Component JS **never imports `alpinejs`** — it exports plain data factories
  (`export const review = () => ({…})`), so the site owns the one Alpine instance. **Every CSS file
  must be order-independent** — no rule may rely on another file loading first.
- The addon's JS imports `embla-carousel` and the Alpine plugins by bare name; Node resolves them from
  the site's `node_modules` by walking up from `vendor/`. With a **symlinked** `path` repository Vite
  resolves the real path and the build fails: use `"options": {"symlink": false}` on the repository or
  `resolve: { preserveSymlinks: true }` in the site's Vite config (both verified).
- `phpunit.xml` provides the testing env (array cache/session, sync queue). Tests extend
  `tests/TestCase.php`, which boots the real `src/ServiceProvider.php` via
  `Statamic\Testing\AddonTestCase`. `tests/AddonTest.php` covers the wiring (view fallback and site
  override, every fieldset import resolving, the builder listing every section folder, blueprint
  fallbacks, the publish tag, Dutch JSON); `tests/JsonLdTagTest.php` and `tests/HrefTagTest.php` the tags.
- **Components have no automated tests.** Verify them in a fresh site —
  `composer create-project statamic/statamic`, add this repo as a `path` repository (`symlink: false`),
  `composer require letsdeploy/statamic-basecamp:@dev`, then the README's installation steps and
  `npm run build`. After a change here, `composer update letsdeploy/statamic-basecamp` re-mirrors it.
  `.github/workflows/test.yml` runs the unit suite on every push and pull request. On PHP 8.6 the
  first unit test of a run errors on a Laravel session-handler deprecation; that is the framework,
  not the addon.

## Architecture

### Package layout

```
composer.json                  # type statamic-addon, slug basecamp, the provider
src/ServiceProvider.php        # view fallback, JSON translations, blueprint fallbacks, the publish tag, has_reviews
src/Tags/JsonLd.php, Href.php  # the json_ld and href tags (auto-registered from src/Tags)
resources/views/{group}/{name}/  # one folder per component; group = core|components|shell|sections
resources/views/layout.antlers.html, default.antlers.html, errors/404.antlers.html
resources/css/basecamp.css     # the CSS entry a site imports
resources/css/theme.css        # every token's default, one @theme block
resources/css/{group}/{name}/  # the five stylesheets that can't be inline (bard, focus, pattern, section, form)
resources/js/basecamp.js       # the JS entry: an Alpine plugin
resources/js/{group}/{name}/   # a component's script, if any
resources/docs/{group}/{name}/README.md  # its docs (Usage / Fields / Files / Notes / Uses)
resources/fieldsets/{group}/*.yaml    # component fieldsets, namespace basecamp::
resources/fieldsets/page_builder.yaml # every section's stanza (basecamp::page_builder)
resources/blueprints/globals|navigation/  # fallback blueprints
lang/nl.json                   # Dutch: every front-end string and CP label
stubs/site/                    # published with --tag=basecamp-site (content + page/slice blueprints)
```

Paths elsewhere in this file (`resources/views/…`) are the addon's; a site's override of a view sits
at the same relative path in the site.

### PHP surface

Deliberately tiny:
- `src/Tags/JsonLd.php` — the `json_ld` tag;
- `src/Tags/Href.php` — `{{ href }}` builds a link's href from the `link_type` / `url` / `entry` in
  scope (or passed as params): `tel:` (digits and `+`), `mailto:`, `https://wa.me/{digits}`, the entry's
  URL, or the plain URL. `{{ href:target }}` returns the `target` field when set, else `_blank` for
  `url`/`whatsapp` and `_self` otherwise. **Every link in the addon goes through it** — never build a
  `tel:`/`mailto:`/wa.me href in a template;
- `src/ServiceProvider.php` — an `AddonServiceProvider`; everything is in `bootAddon()`: the view
  fallback location, `loadJsonTranslationsFrom`, the blueprint fallbacks, the publish tag and the
  `has_reviews` cascade variable. No commands, no config file, no routes;
- `lang/nl.json` — one file for both the front end and the CP, loaded as a JSON translation path.
  Statamic's translator passes JSON translations to the CP's `__()` (verified). The site's own
  `lang/nl.json` wins per key.

Keep runtime PHP to documented Statamic/Laravel APIs. A config-composed page builder (sets built at
runtime in an `EntryBlueprintFound` listener, or a fieldtype extending Replicator) was considered and
rejected as volatile; don't re-propose.

### Dependencies between components

Nothing tracks them, and everything ships together, so they only matter when a site **overrides**
a view (its copy must keep rendering the partials it calls) or when a component is removed here. Each component's README lists what it uses (`## Uses`). Notable chains: section-header
text renders through the bard loop, and the bard sets render `faq_accordion`, `social_proof`
(→ `contact`) and `opening_hours`; the layout renders the header and footer; the footer renders
`contact`, `opening_hours` and `floating_action`.

### Page builder (the core)

- `resources/fieldsets/page_builder.yaml` is a Replicator whose sets are organised in **set groups**
  (the CP's "add block" picker shows them as sections): `intro` (hero, page_header), `content`
  (content, panels, asset_with_links, stories, quote, notice), `lists` (cards, faq, labels), `social_proof`
  (testimonials, logos), `actions` (form, asset_with_contact, location_hours), `addons` (reviews — sets that
  need another addon installed, so editors see why they can be empty), `advanced` (slice,
  embed). Each section is one stanza (`display`, `icon`, `instructions`,
  `fields: [{import: basecamp::sections.{handle}}]`). Groups are editor-facing only — saved content stores just
  the set `type`, so moving a set between groups never breaks content. **The addon owns this
  file**; a site that wants to hide, add or regroup sections copies it to
  `resources/fieldsets/vendor/basecamp/page_builder.yaml` (Statamic's fieldset override path) and owns that
  copy from then on — new addon sections then need their stanza added there by hand. A site-owned stanza
  file from day one was rejected: nobody edits the builder in most sites.
- The page blueprint imports it as `import: basecamp::page_builder`. Same for the slice blueprint (both in `stubs/site`).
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
`basecamp::core.section_settings` fieldset (a `settings` group); only the `variant` and `pattern` can be overridden per placement by
`basecamp::core.section_overrides` (an `overrides` group). The pattern resolves `overrides:pattern ?? settings:pattern`;
the override is an inlined clearable button group (no default, so empty = keep the slice's pattern). Content width is a developer choice set via a `content_width`
param on the section partial (`narrow` caps the reading column, `default` is full width) — not an editor
field; `content` and `form` pass `narrow`. Full-bleed sections like `hero` opt out and render their own `<section>`.

**Vertical spacing is rules-only — never a field.** The CSS uses a "space-before" model: each section owns
only the gap *above* it, so a colored last band sits flush against the footer for free. The one
exception is `[data-section='default']:last-child`, which gets a bottom margin: the footer lives
outside `<main>` in the layout, so no sibling rule can put a gap above it. The
gap is derived in `resources/css/core/section/section.css` from the block's `data-section` attribute (`default` | `primary` | `secondary` on the section wrapper, `header` on the hero and page-header roots) and its preceding sibling — plain
sections always keep a gap; colored bands (`primary`/`secondary`) keep interior padding plus an outer gap,
**except** they hug the page top or a header (`[data-section='header']`) directly above them. Two bands in a row never show page background between them (the second drops `mt`); bands of the same variant join into one surface (the second also drops `pt`). This relies on
all `<section>`s being flat siblings in the builder loop. `section.css` is unlayered on purpose, so its margins and paddings beat any utility: never put `mt-*`/`pt-*`/`pb-*` on an element that carries `data-section`. The wrapper clips horizontal overflow when it contains a `data-bleed` element (the stories and reviews carousels).

### Background patterns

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

### Composable fieldsets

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

### Section header + Bard set rendering

- The section header is one file, `core/section_header/_section_header.antlers.html`; its `variant`
  (`left` | `narrow` | `split`) is its root's `data-variant`; the children style themselves with `group-data-[variant=…]/section-header:` utilities.
- Bard fields declare custom **sets** (buttons, icon_list, opening_hours, video, image, faq, badges,
  plus default text). `core/bard/_bard.antlers.html` loops and dispatches `{{ partial src="core/bard/sets/{type}" }}`
  → `core/bard/sets/_{type}.antlers.html`, so **every bard set view lives in `core/bard/sets/`** — the reason the whole
  bard component (content fieldset, figure/video markup, the rich-text CSS) is one core component. Sets
  that render another component (`_faq`, `_badges`, `_opening_hours`, `_buttons`) delegate to it,
  hence bard uses them.

### Styling: inline Tailwind (see `resources/docs/theme/README.md` for the full token contract)

- **Templates carry Tailwind utilities directly — no BEM, no per-component stylesheet.** The addon was
  BEM + `@apply` (one stylesheet per component, templates with BEM classes only) until it was
  converted; don't re-propose that, and don't add a stylesheet for something a template can carry.
- **Variants are data attributes.** A field-driven variant is `data-variant="{{ x ?? 'default' }}"` on
  the element (the value mirrors the fieldset YAML key 1:1, the default is always emitted) styled with
  `data-[variant=x]:…`; descendants use a named group (`group/card` on the root,
  `group-data-[variant=x]/card:…` on the child). A variant with its own partial file just carries its
  final classes. Booleans are `{{ if x }} full-class-names{{ /if }}` in the class attribute, or a bare
  data attribute (`data-grayscale`). **Never build a utility name by interpolation** (`bg-{{ x }}`):
  Tailwind only sees complete class names in the source.
- **State is data attributes too.** Alpine binds `:data-open="isOpen"` (styled `data-open:…`) or toggles
  whole utilities in `:class`; scripts set `dataset` values (`data-today`, `data-active`, `data-rotating`)
  and select on `data-*` hooks (`data-mobile-menu-item`, `data-slot-track`) — never on classes.
- **No conflicting utilities on one element.** Two utilities for the same property only resolve
  predictably when one is variant-prefixed and the other plain (the prefixed one wins); otherwise make
  the conditions mutually exclusive or emit only the winner. A parent never restyles a child component
  by class — it uses an element variant on itself (`[&_a]:justify-center`, `[&>ul]:flex-row`).
- **What stays a stylesheet, and only this** (the imports in `resources/css/basecamp.css`): `theme.css`;
  `core/focus/focus.css` (the global focus ring); `core/pattern/pattern.css` (the mask and the relative
  SVG url); `core/bard/bard.css` (`.rich-text` rules for editor HTML, which carries no classes — in
  `@layer components`, so a utility on a classed child wins); `core/section/section.css` (the
  sibling-spacing rules, unlayered); `sections/form/form.css` (the inputs Statamic's `{{ field }}`
  renders, keyed on `[data-form-field]`). Unlayered rules beat every utility — hence
  `focus-visible:outline-none!` on the card link. **Each stays order-independent.**
- **Motion is CSS, no animation library.** State changes are `transition-*` utilities on a data or aria
  variant (the mobile menu: `data-open`, `data-covered`, `data-active`, `group-aria-expanded`), each with
  `motion-reduce:transition-none`; the one scripted animation (the logo slots) uses the Web Animations
  API (`element.animate()`). GSAP was dropped for this (it was ~45% of the bundle); don't re-add it or
  another animation package. Style, media and container
  queries are arbitrary variants (`[@container_style(--header-scheme:dark)]:hidden`, `motion-safe:…`).
- The `layout.antlers.html` stub carries the sticky-footer column on `<body>` (`flex min-h-dvh flex-col`;
  the footer is `mt-auto`) and the skip link's `sr-only focus:not-sr-only`.
- **Design tokens: one file, one `@theme` block.** `resources/css/theme.css` (the defaults, imported first by
  `basecamp.css`; a site overrides tokens in its own `theme.css`, an `@theme` block imported after the addon entry, so
  its values win and new tokens arrive with an update) declares **every token directly as a Tailwind theme variable** — `--color-primary`, `--color-footer`,
  `--radius-media`, `--header-logo-height`, … — so each is a CSS variable and a utility at once
  (`bg-footer`, `rounded-media`). No shadcn `--x` + `@theme inline { --color-x: var(--x) }` mapping layer
  (dropped: it doubled every name for nothing; plain `@theme` vars are read at runtime, so overrides still
  work). Grouped under short heading comments (the one addon file with comments): Brand ramp, Colors,
  Components, Typography, Layout and shape, Motion. Outside `@theme`, one plain `:root` rule holds
  `color-scheme: light dark` and `--header-scheme`/`--footer-scheme` (read by a style query, not a utility,
  and flipped in an `@media (prefers-color-scheme: dark)` rule — `@theme` can't hold a media query).
  **No other stylesheet and no view declares a value** — an update must be able to replace any view or stylesheet without
  touching a site's brand; a new token goes in `theme.css` under its heading. A view may *re-point* a token on a
  surface (`[--color-ring:var(--color-ring-on-surface)]` on the primary band, footer, hero overlay,
  cover card bodies) but never set a literal colour. The marquee keyframes live in `theme.css`, inside `@theme` beside their `--animate-*` tokens.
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
  `--spacing-header-md` (`h-header`, `top-header-md`); every title uses `--font-weight-heading`
  (`font-heading`);
  breakpoints are Tailwind's defaults. New markup uses semantic utilities — never raw
  palette colors, never `black`/`white`.
  **Dark mode is pure CSS, OS-driven, no toggle** (deliberate — don't add a `.dark` class or JS):
  `color-scheme: light dark` + `light-dark()` colors; keyword tokens (`--*-scheme`) and
  non-color rules (logos `white_in_dark`) use `@media (prefers-color-scheme: dark)`. No `dark:` utilities in components. `--font-sans` ships as the system sans-serif stack — the addon loads no webfont; a site that wants one loads it itself and sets the token.
- **Corner radius is four tokens, by role.** `--radius-media` (`rounded-media`: cards, images, videos,
  the form wrapper, icon chips), `--radius-button` (`rounded-button`: buttons and button-shaped nav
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

### Other component contracts

- Globals blueprints (`resources/blueprints/globals/`: `brand`, `company`, `header`,
  `footer`, `floating_action`), each listed in its component's `files`. Global **sets**
  and navigation **definitions** (`content/…`; `main_nav` max_depth 3, `footer_nav`
  max_depth 2 matching the heading + links its column renders) are content — the CP needs those files to exist;
  a blueprint alone doesn't make a global or nav appear. Trees are written by the CP on first save.
- **Main nav: one rule, no variants.** `shell/header/nav/_item` renders every dropdown item at every depth and
  calls itself for children: a link when the item has a `url`, a `<p>` label when it doesn't, plus the
  `description` / `icon` of `basecamp::shell.nav_item` when filled (presence-driven; `nav/_label` is the shared
  content). A "group" is just a URL-less item with children. Only the top level is special (the bar; children
  open a dropdown; on mobile, one sliding panel per top-level item, which lists the parent's own link first).
  `main_nav` keeps `max_depth: 3` on purpose: unlimited depth with a drill-down mobile menu (a panel per
  nested parent, a `path` stack in `mobileMenu`) was built and reverted as too complicated; don't re-propose. An earlier version had a per-item `variant` select (`simple`/`description`/`icon`), a
  `group`/`leaf` split and three hard-coded levels; dropped — don't re-add a variant field or depth-specific
  partials. Nav titles are short on purpose ("Main nav", "Footer nav", "Nav item"); the `navigation` folder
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
  dispatches each set to `shell/footer/columns/_{type}.antlers.html`. Column sets: `about`, `contact` (the Company address, contact,
  hours, socials and `components/contact/_business_ids`), `opening_hours` (the Company hours; no output when no day is filled), `nav` (one column per top-level nav item; picker falls back `menu:handle ?? menu ?? 'footer_nav'`).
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
  `components/social_proof/_badges` (loops `company:badges`, building hrefs from the link fieldset's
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
  collection comes from the optional `letsdeploy/statamic-reviews` addon (the `reviews` module), so
  `_reviews` wraps everything in `{{ if has_reviews }}` and renders nothing without it.
- **Floating corner action.** Configured by the `floating_action` global,
  `shell/floating_action/_floating_action.antlers.html`, included once from `shell/footer/_footer`. `type`
  switch: `whatsapp` (default; `company:contact:whatsapp`) or `button` (labelled pill from a `button`
  group). No global → WhatsApp branch.
- **Company is the only source of business details.** The Company global holds `contact` (a group of
  `basecamp::components.contact_details`: phone, email, whatsapp), `address` (`basecamp::components.address`),
  `opening_hours` (`basecamp::components.opening_hours`), `socials` (`basecamp::components.socials`), plus `info`,
  `registration_date`, `kvk`/`btw`, `badges` and `usps`. One business, one address, one set of hours:
  there is **no locations or team collection** and no per-location override. `_contact`, `_address`
  and `opening_hours/_table` still take their data as a param (`:source` / `:hours`) and render nothing
  without it — the addon always passes the Company groups, and the param is the extension point for a
  site that builds its own locations. `_socials` and `_business_ids` read the Company global directly.
  `location_hours` is one card (address, contact, hours with today highlighted, optional image);
  `asset_with_contact` lists the Company phone/WhatsApp/email. `_table` loops a list of day keys, is
  presence-driven and takes optional `caption`, `list` and `highlight_today` params.
- **Media list.** `asset_with_contact` and `asset_with_links` are the same layout — an image beside a
  list of linked rows — so both render through `components/media_list` (`_media_list` as a pair, one
  `_item` per row with `label`, optional `meta` and its href from `{{ href }}`). Neither section has
  layout markup of its own.
- **Card contract (how a site adds its own collection).** `components/card` reads `title`, `content`
  or `excerpt`, `featured_image`, `icon`, `date`, `url` and `card_meta` from the entry. A site-built
  collection (blog, team, vacancies, treatments…) gets the editable ones from a "Listing card" section in its blueprint that imports
  `basecamp::entry.card` (`featured_image`, `icon`, `excerpt`, `card_meta`); `title`, `url` and
  `date` come from the entry. It is then listed by the `cards` set with Source → Collection and needs no
  views. The cards section's custom rows reference the fieldset's `featured_image` and `icon` by field
  (`field: basecamp::entry.card.icon`), not by import, so they don't gain `excerpt`. Give the collection a `route` and `import: basecamp::page_builder` for detail pages.
- **Entry blocks: how a blueprint is put together.** `resources/fieldsets/entry/` holds what a site attaches to
  a collection's entries: `entry.card` (the card's fields) and `entry.settings` (`hide_floating_action`); the third
  block is `basecamp::page_builder`. **Each goes in its own blueprint section** (`display`, optional
  `instructions`, `collapsible`) so it shows as one panel and the site controls the order — never import one
  loose among other fields. The published page blueprint (title; Page builder; Listing card and Entry settings, both
  collapsed) is this recipe and nothing else: no `content` field, no hand-written `featured_image`. The README's
  "Building a collection's blueprint" has the recipe. The fieldset and its section are titled "Listing card", not
  "Card": in the CP's fieldset picker a bare "Card" reads like one card of the Cards section. Per-entry card *design* (variant per entry) was declined:
  the Cards section decides the variant. A `card` group field (nests the data) and runtime injection of the
  fields (no order control) were rejected too. A new attachable block goes in `entry/` with a row in that README table.
- **Cards are the listing for any collection.** There is no articles feature and no listing section
  per content type: the `cards` set lists whatever collection a site builds (`cards_variant`
  `default`|`cover`, `cards_paginate` collection-only; `cards_limit` becomes per-page). **Cover cards**:
  the cover variant fills a 4/5 frame, title on a fixed black scrim; `components/card/_card`
  normalizes the variant once and dispatches `components/card/variants/{variant}` (one file per variant
  — never branch variants inside one template). The card image is a plain `assets` field (`featured_image`) rendered through `core/image/image`.
  Excerpts run `content | bard_text | strip_tags` — `bard_text` receives the *augmented* array, hence
  `strip_tags` after it; bare `strip_tags` on bard-with-sets TypeErrors. **Pagination**:
  `paginate="true"` changes the collection tag's shape (entries nest in `{{ entries }}`), so
  `sections/cards/_cards` has a dedicated branch and `components/pagination/_pagination` renders
  *inside* the tag pair.
- Interactivity uses **Alpine.js** plus its **`@alpinejs/collapse`** (FAQ `x-collapse`) and **`@alpinejs/focus`**
  (`x-trap` on the open mobile menu) plugins — `resources/js/basecamp.js` calls `Alpine.plugin(…)` for both, which doesn't break the
  never-import-`alpinejs` rule; the stories section uses
  **Embla Carousel** and the reviews `carousel` variant Embla plus **`embla-carousel-autoplay`** — all host-bundle deps. 
- **Images go through one partial, `core/image/image`** — an `<img>` with a WebP `srcset` built by
  Statamic's own `glide` tag (params `:image`, `class`, `sizes`, optional `alt`, `loading`, `ratio`;
  see `resources/docs/core/image/README.md`). Image fields are plain `assets` fields (`max_files: 1`),
  read as `image:url` / `image:focus_css`. Each call site hand-writes `sizes` from its layout —
  update it when a grid changes. `spatie/statamic-responsive-images` (its `responsive` fieldtype,
  `{{ responsive:image }}`, `image:src:…`) was dropped: editors never used ratio/fit/breakpoints and
  the placeholder was always off. Don't re-add it.
- **JSON-LD is built in PHP, never inlined in Antlers.** `src/Tags/JsonLd.php` (plain
  arrays, no schema library — `spatie/schema-org` was dropped; don't re-add it) reads everything from the cascade via `$this->context`, so call sites take no
  params: `{{ push:json_ld }}{{ json_ld:faq }}{{ /push:json_ld }}` (the one schema the addon ships;
  renders nothing when the questions grid is empty). The layout stub renders `{{ stack:json_ld }}`
  in its `<head>`. Optional properties are omitted (not `null`), Bard text goes through
  `Modify::value(...)->bardText()->stripTags()->decode()`, and the tag's `script()` helper encodes with
  `JSON_HEX_TAG`/`JSON_UNESCAPED_SLASHES`/`JSON_UNESCAPED_UNICODE` (`JSON_HEX_TAG` stops a `</script>` in a value closing the element). New schema types belong here — but only content-shaped
  ones; site-shaped schemas (BreadcrumbList) stay the host/SEO Pro's concern.

## Adding a page-builder section

1. Create `resources/views/sections/{handle}/` (snake_case) with `_{handle}.antlers.html` (wrap the body in
   `core/section/section` unless full-bleed like `hero`), `resources/fieldsets/sections/{handle}.yaml` (importing
   `basecamp::core.section_header` / `basecamp::core.section_settings` as appropriate), styled with inline utilities (plus
   `resources/js/sections/{handle}/{kebab-handle}.js` if it needs Alpine data). A full-bleed section puts
   `data-section="default|primary|secondary|header"` on its root to join the spacing rules.
2. Add its stanza (`display`, `icon`, `instructions`, `import: basecamp::sections.{handle}`) to the fitting
   group in `resources/fieldsets/page_builder.yaml`, and its factory to `resources/js/basecamp.js` (its stylesheet, if it
   really needs one, to `resources/css/basecamp.css`).
3. Drive every variant from a fieldset key through a data attribute; write copy as
   `{{ trans }}` keys and links as `{{ href }}`.
4. Write its `resources/docs/sections/{handle}/README.md` (what it is, Usage, Fields, Files, Notes, Uses) — no inline comments.
5. Add its Dutch strings to `lang/nl.json`, then require the addon in a fresh site and check it renders (see Commands).

## Conventions & gotchas

- **No hardcoded copy in views.** Every visible string, `aria-label` and Alpine label is
  `{{ trans key="English source string" }}` (params as extra attributes: `{{ trans key=":count out of 5
  stars" :count="stars" }}`), with the Dutch in `lang/nl.json`. English is the addon's default; a site
  with locale `nl` gets Dutch. Dates are `{{ date | iso_format('L') }}` (locale-aware), never a fixed
  `d-m-Y`. CP labels and instructions in fieldsets are English too and translated in the same file —
  add the Dutch line when you add a field, and keep Dutch examples out of English instructions.
- **Variants, one rule.** A section's variant field is `{handle}_variant` (`hero_variant`,
  `cards_variant`, `logos_variant`, `reviews_variant`, `notice_variant`), its partials live in
  `variants/`, and the view always applies a default (`{x_variant ?? 'default'}`). Fields inside a group
  (the section header's `variant`, `settings:variant`) are already namespaced and stay plain.
- **Fieldsets and blueprints are one YAML style** (2-space indent, `- handle:` lists, as PyYAML's block
  style writes them). Keep it when hand-editing so site diffs against upstream stay quiet.

- **No icon files, no icon set.** The addon ships no `resources/svg`. Every icon a template renders is
  inline `<svg … aria-hidden="true" viewBox="0 0 640 640">` markup sized with
  a utility; the drawings are the few Font Awesome icons the templates need (see
  `resources/docs/icons/README.md`). Icon *fields* use Statamic's built-in set (no `set:` key). The addon
  once shipped the full Font Awesome set, which breaks their terms; it was purged from the git
  history. Never bring back an icon folder or ship an icon set as files — a site with its own licence adds its icons in its own repo.

- **No inline comments in component files** (Antlers `{{# #}}`, CSS `/* */`, JS `//`). Everything
  worth explaining — params, presence rules, gotchas, accessibility reasons — goes in the
  component's `resources/docs/{group}/{name}/README.md` (Usage / Files / Notes / Uses). Change the code → update its README.
- Reference views by **plain slash paths** (`{{ partial src="components/card/card" }}`, `components/card/variants/{variant}`)
  and fieldsets by their namespaced handle (`import: basecamp::core.section_settings`) — an un-namespaced
  import would look in the site's `resources/fieldsets`. The builder is
  `import: basecamp::page_builder` (`resources/fieldsets/page_builder.yaml`).
- Published files are real files in `stubs/`, at the path they get in the site — never heredocs, never
  generated at publish time.
- **Every non-pair partial call is self-closing** (`{{ partial src="components/contact/address" :source="address" /}}`).
  A bare `{{ partial … }}` gets paired with a later `{{ /partial }}` in the same template (the section
  wrapper, a button) — it silently swallows the markup in between, or throws "Unclosed if" / "Unpaired
  else" when the pairing crosses a control structure. Only `core/section/section`, `core/button/button`,
  `core/{type}/{type}` and `components/media_list/media_list` are used as pairs.
- Don't capture a tag's result into a variable (`{{ x = {nav:breadcrumbs} }}` rendered nothing,
  silently). Loop the tag pair directly and gate inside it with loop meta variables
  (`total_results`, `first`, `last`); unbalanced *HTML* across iterations is fine, only Antlers
  pairs must nest (see `components/breadcrumbs/_breadcrumbs`).
- In tests, `Antlers::parse($str, $data)` runs **untrusted** by default and silently skips tags —
  pass `trusted: true` to exercise a tag (see `tests/JsonLdTagTest.php`). Rendering through `view()`
  is unaffected.
- `composer.json` sets `minimum-stability: dev` to track Statamic 6 — expect upstream churn.
