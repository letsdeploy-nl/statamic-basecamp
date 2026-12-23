# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`letsdeploy/statamic-basecamp` is a **Statamic v6 starter theme** ("Basecamp"): a page-builder
system, a library of Antlers components and matching CSS, distributed as a **Statamic starter
kit** (`starter-kit.yaml`, not `updatable`: the package is removed from the site after install):

- **`starter-kit:install` copies everything into the site**, which owns it from then on.
  **The package is not a runtime dependency**: nothing of it stays in the site's `composer.json`, so no
  `composer update` can change how a site renders; customizing = editing the site's files
  (human or AI). Sites trim what they don't use by deleting it. Accepted cost: upstream fixes don't
  flow to sites automatically — a site copies changed files from this repo's `export/` (or re-installs
  on a branch and `git checkout`s its brand/builder/content) and reviews `git diff`.
- **`export/` mirrors a site's tree.** Statamic copies the `export_paths` from `export/` to the same
  paths in the site — a plain copy, **no transforms**, no manifest, no install state. The `slices`
  collection always ships. One optional **module** (prompted on install): `reviews` copies nothing — it only requires the
  `letsdeploy/statamic-reviews` addon (module `dependencies`), which provides the `reviews` collection
  the Reviews section reads. **The kit is the website, not its content types**: it ships no other
  collections. Articles, locations, team, testimonials and vacancies were all removed — a site that
  needs one builds it itself, on the same field names the components read (see Card contract below).
  Don't re-add them. The kit has **no composer dependencies** (`starter-kit.yaml` has no top-level `dependencies`). A demo home page, default footer columns and nav trees ship too. The site's own entries
  (`resources/css/site.css`, `resources/js/site.js`) are **not** shipped — the README gives the lines
  a site adds to them (the `@import`s for the theme and the kit's few stylesheets, theme first; the component imports and `Alpine.data` calls). Don't ship them again.
- **The PHP ships as site files too**: `app/Tags/JsonLd.php` and `app/Tags/Href.php` (Statamic
  auto-registers `app/Tags`), `app/Providers/BasecampServiceProvider.php` (the `has_reviews` cascade
  variable) and `lang/nl.json` (front-end and CP translations). `StarterKitPostInstall.php` does the two
  things a copy can't, both additive and idempotent: it adds the provider to `bootstrap/providers.php`
  (Laravel's `ServiceProvider::addProviderToBootstrapFile()`) and merges the kit's npm packages into
  the site's `package.json` `dependencies` — the site's own tooling and versions are left alone, which
  is why the kit does not ship a `package.json`. Keep the hook to those two; no other file transforms.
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
composer install                 # PHP deps (Statamic 6)

vendor/bin/phpunit               # run tests (Orchestra Testbench + Statamic AddonTestCase)
vendor/bin/phpunit --filter test_faq       # run a single test
composer pint                    # code style
```

Host side — Statamic's starter-kit installer, no CLI of our own:

```bash
statamic new acme letsdeploy/statamic-basecamp                # new site
php please starter-kit:install letsdeploy/statamic-basecamp   # existing site (overwrites every exported file)
```

- The package has **no JS/CSS build step**. The views' utilities and the few stylesheets (raw `@apply`) are compiled by the
  host's Tailwind v4/Vite, which scans `resources/views` by itself. There are **no kit entry files**: the site's own `site.css` imports
  `tailwindcss`, then `./theme.css`, then the five kit stylesheets, and its `site.js` imports the
  component scripts, calls `Alpine.plugin(collapse)` / `Alpine.plugin(focus)` and `Alpine.data(…)` for
  each factory, then `Alpine.start()`. **Both lists live in the README's Installation section and are
  hand-maintained** — add/remove a line there when you add/remove a component file. An earlier
  version shipped `basecamp.css` / `basecamp.js` entries (and briefly `site.css` / `site.js`); dropped
  so the site's entry files are the only list. Don't re-propose. Component JS **never imports
  `alpinejs`** — it exports plain data factories (`export const review = () => ({…})`), so the site
  owns the one Alpine instance. **Every CSS file must be order-independent** — no
  rule may rely on another file loading first.
- `phpunit.xml` provides the testing env (array cache/session, sync queue). Tests extend
  `tests/TestCase.php`, which boots `tests/TestServiceProvider.php` (a test-only stand-in that lists the
  tags a site would auto-register from `app/Tags`) via `Statamic\Testing\AddonTestCase`; `App\` maps to
  `export/app/` in `autoload-dev`. The tests namespace sits under `autoload` (not `-dev`) only because
  `AddonTestCase` looks the provider's namespace up there. The unit suite covers the PHP —
  `tests/JsonLdTagTest.php`, `tests/HrefTagTest.php`.
- **Components have no automated tests.** Verify them by installing into a fresh site —
  `composer create-project statamic/statamic`, add this repo as a `path` repository,
  `php please starter-kit:install letsdeploy/statamic-basecamp --local`, wire `site.css` / `site.js`
  from the README, `npm install && npm run build`. `.github/workflows/test.yml` runs the unit suite
  on every push and pull request. An install smoke test (`bin/smoke-test.sh`) existed briefly and was
  removed. On PHP 8.6 the first unit test of a run errors on a Laravel
  session-handler deprecation; that is the framework, not the kit.

## Architecture

### Package layout

```
starter-kit.yaml               # export_paths, dependencies, the reviews module
StarterKitPostInstall.php      # registers the provider, adds the npm packages to the site's package.json
export/                        # everything a site gets, at its site path:
  resources/views/{group}/{name}/  # one folder per component; group = core|components|shell|sections
  resources/css/{group}/{name}/    # the five stylesheets that can't be inline (bard, focus, pattern, section, form)
  resources/css/theme.css        # every token, one @theme block — the site's brand
  resources/js/{group}/{name}/     # its script, if any
  resources/docs/{group}/{name}/README.md  # its docs (Usage / Fields / Files / Notes / Uses)
  resources/views/layout.antlers.html, default.antlers.html, errors/404.antlers.html
  resources/fieldsets/{group}/*.yaml    # component fieldsets
  resources/fieldsets/page_builder.yaml # every section's stanza
  resources/blueprints/…       # page, slice, globals, main_nav
  content/globals|navigation/… # global sets, nav definitions, the slices collection
  content/collections/pages/home.md, content/trees/…, content/globals/default/footer.yaml   # demo home page, page + nav trees, default footer columns
  app/Tags/JsonLd.php, Href.php # the json_ld and href tags
  app/Providers/BasecampServiceProvider.php  # has_reviews
  lang/nl.json                 # Dutch: every front-end string and CP label
```

Paths elsewhere in this file are **site paths** (`resources/views/…`); in this repo they live
under `export/`. A new top-level export dir must be added to `export_paths` (or a module).

### PHP surface (site files, no package runtime)

Deliberately tiny, and all of it copied into the site like everything else:
- `app/Tags/JsonLd.php` — the `json_ld` tag;
- `app/Tags/Href.php` — `{{ href }}` builds a link's href from the `link_type` / `url` / `entry` in
  scope (or passed as params): `tel:` (digits and `+`), `mailto:`, `https://wa.me/{digits}`, the entry's
  URL, or the plain URL. `{{ href:target }}` returns the `target` field when set, else `_blank` for
  `url`/`whatsapp` and `_self` otherwise. **Every link in the kit goes through it** — never build a
  `tel:`/`mailto:`/wa.me href in a template;
- `app/Providers/BasecampServiceProvider.php` — sets the `has_reviews` cascade variable;
- `lang/nl.json` — one file for both the front end and the CP. Laravel loads the app's JSON
  translations and Statamic passes them to the CP's `__()` helper. A site with its own `lang/nl.json`
  gets it overwritten on install.

This repo has no `src/` and no service provider of its own. An earlier version kept this PHP in the
package (`updatable: true`); dropped so a site doesn't need Basecamp installed to run. Don't re-propose.

### Installing (Statamic's starter-kit installer)

`starter-kit:install` copies every `export_paths` file (and each accepted module's) over the site's
— **unconditionally**: no fill-missing, no protected files. On a fresh site that's the point (it
replaces the scaffold's layout, default template and 404). On a live site, re-installing overwrites
the brand (`resources/css/theme.css`), the trimmed `page_builder.yaml` and collection/global config — entries
and global values live elsewhere and survive. Non-interactive installs take each module's
`default` (reviews: no).

**Modules never gate component files.** `page_builder.yaml` and the README's `site.css` / `site.js` lists reference
every section and the installer can't edit them, so a section's files always ship; a module only adds
what nothing references (collection config, blueprints) or a composer dependency. A section that needs
something optional guards itself (`has_reviews`) and renders nothing without it.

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
- The page blueprint imports it unqualified: `import: page_builder`. Same for the slice blueprint.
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
exception is `[data-section='default']:last-child`, which gets a bottom margin: the footer lives
outside `<main>` in the layout, so no sibling rule can put a gap above it. The
gap is derived in `resources/css/core/section/section.css` from the block's `data-section` attribute (`default` | `primary` | `secondary` on the section wrapper, `header` on the hero and page-header roots) and its preceding sibling — plain
sections always keep a gap; colored bands (`primary`/`secondary`) keep interior padding plus an outer gap,
**except** they hug the page top or a header (`[data-section='header']`) directly above them. Two bands in a row never show page background between them (the second drops `mt`); bands of the same variant join into one surface (the second also drops `pt`). This relies on
all `<section>`s being flat siblings in the builder loop. `section.css` is unlayered on purpose, so its margins and paddings beat any utility: never put `mt-*`/`pt-*`/`pb-*` on an element that carries `data-section`. The wrapper clips horizontal overflow when it contains a `data-bleed` element (the stories and reviews carousels).

### Background patterns

Its own core component, `core/pattern`, **mixed into** the block that offers it (not a wrapper). The
`core.pattern` fieldset is a `pattern` button group (`none` (default) | `mountain`; empty from older content
also = none), imported inside `core.section_settings` (→ `settings:pattern`) and top-level in
`sections.page_header` (→ `pattern`). A chosen value adds the classes `pattern pattern--{v}` (the kit's only class hooks besides `.rich-text`) to the block's root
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
`components.socials` [contact], `shell.nav_item` [header], plus each
section's `sections.{handle}`. Composition
through `import:` is the primary authoring mechanism — prefer it over duplicating fields. Note the
transitive core surface: `section_header` imports `intro` + `buttons`, `intro` imports `icon_list`,
and section-header text renders through the bard loop — which is why the bard kit is core.

### Section header + Bard set rendering

- The section header is one file, `core/section_header/_section_header.antlers.html`; its `variant`
  (`left` | `narrow` | `split`) is its root's `data-variant`; the children style themselves with `group-data-[variant=…]/section-header:` utilities.
- Bard fields declare custom **sets** (buttons, icon_list, opening_hours, video, image, faq, badges,
  plus default text). `core/bard/_bard.antlers.html` loops and dispatches `{{ partial src="core/bard/sets/{type}" }}`
  → `core/bard/sets/_{type}.antlers.html`, so **every bard set view lives in `core/bard/sets/`** — the reason the whole
  kit (content fieldset, figure/video markup, the rich-text CSS) is one core component. Sets
  that render another component (`_faq`, `_badges`, `_opening_hours`, `_buttons`) delegate to it,
  hence bard uses them.

### Styling: inline Tailwind (see `resources/docs/theme/README.md` for the full token contract)

- **Templates carry Tailwind utilities directly — no BEM, no per-component stylesheet.** The kit was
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
- **What stays a stylesheet, and only this** (the README's `site.css` list): `theme.css`;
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
- **Design tokens: one file, one `@theme` block.** `resources/css/theme.css` (shipped, site-owned, imported
  first in the site's `site.css`; re-installing overwrites it, updates are merged by diffing it against the kit repo's
  copy) declares **every token directly as a Tailwind theme variable** — `--color-primary`, `--color-footer`,
  `--radius-media`, `--header-logo-height`, … — so each is a CSS variable and a utility at once
  (`bg-footer`, `rounded-media`). No shadcn `--x` + `@theme inline { --color-x: var(--x) }` mapping layer
  (dropped: it doubled every name for nothing; plain `@theme` vars are read at runtime, so overrides still
  work). Grouped under short heading comments (the one kit file with comments): Brand ramp, Colors,
  Components, Typography, Layout and shape, Motion. Outside `@theme`, one plain `:root` rule holds
  `color-scheme: light dark` and `--header-scheme`/`--footer-scheme` (read by a style query, not a utility,
  and flipped in an `@media (prefers-color-scheme: dark)` rule — `@theme` can't hold a media query).
  **No other stylesheet and no view declares a value** — a site must be able to replace any view or stylesheet with
  upstream's; a new token goes in `theme.css` under its heading. A view may *re-point* a token on a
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
  non-color rules (logos `white_in_dark`) use `@media (prefers-color-scheme: dark)`. No `dark:` utilities in components. `--font-sans` ships as the system sans-serif stack — the kit loads no webfont; a site that wants one loads it itself and sets the token.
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
  `footer`, `review`, `floating_action`), each listed in its component's `files`. Global **sets**
  and navigation **definitions** (`content/…`, `main_nav` max_depth 3 / `footer_nav`
  max_depth 2 matching what the partials render) are content — the CP needs those files to exist;
  a blueprint alone doesn't make a global or nav appear. Trees are written by the CP on first save.
- **Header actions.** The `header` global holds an `actions` replicator of `button` sets.
  `shell/header/_header` renders it in the header's actions row (desktop, `lg+`) and `shell/header/_sidenav`
  repeats it as the last `<li>` of the mobile menu (`mt-auto`-pinned; carries `data-mobile-menu-item` so
  it joins the stagger, and `@click="toggleMenu()"`). Both dispatch `core/{type}/{type}` →
  `core/button/_button`, whose href comes from `{{ href }}`. The `core.button` and `core.link` fieldsets
  share one `link_type` vocabulary: `entry`, `url`, `tel`, `email`, `whatsapp`. One file: `submit="true"` swaps the `<a>`
  for a `<button type="submit">`. It takes **no `title` param**: it is always a pair and renders just
  `{{ slot }}` — text, and an inline `<svg>` icon before or after it if wanted (no icon fields, so editors
  can't add icons in the CP). Content-driven buttons pass the `core.button` `title` field as the slot:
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
- **Social proof.** `components/social_proof/_review_summary` (reads the `review` global) and
  `components/social_proof/_badges` (loops `company:badges`, building hrefs from the link fieldset's
  `link_type`) — opted in per placement via independent `show_reviews`/`show_badges` toggles on
  hero + page_header (default on; each part renders nothing without data). Badges are also a Bard set. Sized `h-12 md:h-14` — distinct
  from the larger `labels` section.
- **Testimonials.** The `testimonials` set uses the source idiom (`inline` default | `collection`)
  through **one** partial, `components/testimonial/_testimonial.antlers.html` — presence-driven (`stars`
  optional → the star row *is* the review-ness; `url` renders "Verder lezen" else the Alpine clamp
  toggle, `x-data="review"` from `resources/js/components/review_clamp/review-clamp.js`). `components.testimonial` is the
  single source of truth: the inline grid imports it, and a site's own testimonials collection
  (the kit ships none) imports it in its blueprint. Grid `name`/`url` map to entry `title`/`permalink`. The Google `reviews` section
  (`sections/reviews/_review` in `variants/_masonry` or the autoplaying `variants/_carousel`, picked by `reviews_variant`; collection-only) is a *different shape* and stays separate. Its `reviews`
  collection comes from the optional `letsdeploy/statamic-reviews` addon (the `reviews` module), so
  `_reviews` wraps everything in `{{ if has_reviews }}` and renders nothing without it.
- **Floating corner action.** Configured by the `floating_action` global,
  `shell/floating_action/_floating_action.antlers.html`, included once from `shell/footer/_footer`. `type`
  switch: `whatsapp` (default; `company:contact:whatsapp`) or `button` (labelled pill from a `button`
  group). No global → WhatsApp branch.
- **Company is the only source of business details.** The Company global holds `contact` (a group of
  `components.contact_details`: phone, email, whatsapp), `address` (`components.address`),
  `opening_hours` (`components.opening_hours`), `socials` (`components.socials`), plus `info`,
  `registration_date`, `kvk`/`btw`, `badges` and `usps`. One business, one address, one set of hours:
  there is **no locations or team collection** and no per-location override. `_contact`, `_address`
  and `opening_hours/_table` still take their data as a param (`:source` / `:hours`) and render nothing
  without it — the kit always passes the Company groups, and the param is the extension point for a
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
  collection (team, vacancies, treatments…) that uses those handles is listed by the `cards` set with
  Source → Collection and needs no views; give it a `route` and `import: page_builder` for detail pages.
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
  (`x-trap` on the open mobile menu) plugins — the site's `site.js` calls `Alpine.plugin(…)` for both, which doesn't break the
  never-import-`alpinejs` rule; the stories section uses
  **Embla Carousel** and the reviews `carousel` variant Embla plus **`embla-carousel-autoplay`** — all host-bundle deps. 
- **Images go through one partial, `core/image/image`** — an `<img>` with a WebP `srcset` built by
  Statamic's own `glide` tag (params `:image`, `class`, `sizes`, optional `alt`, `loading`, `ratio`;
  see `resources/docs/core/image/README.md`). Image fields are plain `assets` fields (`max_files: 1`),
  read as `image:url` / `image:focus_css`. Each call site hand-writes `sizes` from its layout —
  update it when a grid changes. `spatie/statamic-responsive-images` (its `responsive` fieldtype,
  `{{ responsive:image }}`, `image:src:…`) was dropped: editors never used ratio/fit/breakpoints and
  the placeholder was always off. Don't re-add it.
- **JSON-LD is built in PHP, never inlined in Antlers.** `app/Tags/JsonLd.php` (plain
  arrays, no schema library — `spatie/schema-org` was dropped; don't re-add it) reads everything from the cascade via `$this->context`, so call sites take no
  params: `{{ push:json_ld }}{{ json_ld:faq }}{{ /push:json_ld }}` (the one schema the kit ships;
  renders nothing when the questions grid is empty). The layout stub renders `{{ stack:json_ld }}`
  in its `<head>`. Optional properties are omitted (not `null`), Bard text goes through
  `Modify::value(...)->bardText()->stripTags()->decode()`, and the tag's `script()` helper encodes with
  `JSON_HEX_TAG`/`JSON_UNESCAPED_SLASHES`/`JSON_UNESCAPED_UNICODE` (`JSON_HEX_TAG` stops a `</script>` in a value closing the element). New schema types belong here — but only content-shaped
  ones; site-shaped schemas (BreadcrumbList) stay the host/SEO Pro's concern.

## Adding a page-builder section

1. Create `resources/views/sections/{handle}/` (snake_case) with `_{handle}.antlers.html` (wrap the body in
   `core/section/section` unless full-bleed like `hero`), `resources/fieldsets/sections/{handle}.yaml` (importing
   `core.section_header` / `core.section_settings` as appropriate), styled with inline utilities (plus
   `resources/js/sections/{handle}/{kebab-handle}.js` if it needs Alpine data). A full-bleed section puts
   `data-section="default|primary|secondary|header"` on its root to join the spacing rules.
2. Add its stanza (`display`, `icon`, `instructions`, `import: sections.{handle}`) to the fitting
   group in `resources/fieldsets/page_builder.yaml`, and its JS lines to the `site.js` block in the root `README.md`.
3. Drive every variant from a fieldset key through a data attribute; write copy as
   `{{ trans }}` keys and links as `{{ href }}`.
4. Write its `resources/docs/sections/{handle}/README.md` (what it is, Usage, Fields, Files, Notes, Uses) — no inline comments.
5. Add its Dutch strings to `lang/nl.json`, then install the kit into a fresh site and check it renders (see Commands).

## Conventions & gotchas

- **No hardcoded copy in views.** Every visible string, `aria-label` and Alpine label is
  `{{ trans key="English source string" }}` (params as extra attributes: `{{ trans key=":count out of 5
  stars" :count="stars" }}`), with the Dutch in `lang/nl.json`. English is the kit's default; a site
  with locale `nl` gets Dutch. Dates are `{{ date | iso_format('L') }}` (locale-aware), never a fixed
  `d-m-Y`. CP labels and instructions in fieldsets are English too and translated in the same file —
  add the Dutch line when you add a field, and keep Dutch examples out of English instructions.
- **Variants, one rule.** A section's variant field is `{handle}_variant` (`hero_variant`,
  `cards_variant`, `logos_variant`, `reviews_variant`, `notice_variant`), its partials live in
  `variants/`, and the view always applies a default (`{x_variant ?? 'default'}`). Fields inside a group
  (the section header's `variant`, `settings:variant`) are already namespaced and stay plain.
- **Fieldsets and blueprints are one YAML style** (2-space indent, `- handle:` lists, as PyYAML's block
  style writes them). Keep it when hand-editing so site diffs against upstream stay quiet.

- **No icon files, no icon set.** The kit ships no `resources/svg`. Every icon a template renders is
  inline `<svg … aria-hidden="true" viewBox="0 0 640 640">` markup sized with
  a utility; the drawings are the few Font Awesome icons the templates need (see
  `resources/docs/icons/README.md`). Icon *fields* use Statamic's built-in set (no `set:` key). The kit
  once shipped the full Font Awesome set, which breaks their terms; it was purged from the git
  history. Never bring back an icon folder or ship an icon set as files — a site with its own licence adds its icons in its own repo.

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
