# Statamic Basecamp

Basecamp is a private Statamic v6 **starter theme** — a page builder, a library of Antlers
components, and the matching CSS — built to stand up a client site fast. It is **copied into the
site** in full: from then on every view, fieldset, stylesheet and script is the site's own code.
Customizing for one client means editing its files; `composer update` never changes how a site
renders.

## Quickstart

Basecamp is a Statamic **starter kit**:

```bash
statamic new acme letsdeploy/statamic-basecamp                # a new site
php please starter-kit:install letsdeploy/statamic-basecamp   # or into an existing one
```

It copies everything into the site — replacing the scaffold's layout, default template and 404 —
and asks about five optional modules: the **slices** collection (default yes, the Slice section
uses it), an **articles** collection, **locations and team** (one module, both collections), a routed **testimonials**
collection and a **vacancies** collection. The kit is `updatable`, so the
package stays in `composer.json` for its runtime PHP. Then:

1. **Hook up the entries** — `resources/css/site.css`:
   ```css
   @import "tailwindcss";
   @import "./basecamp.css";
   ```
   and `resources/js/site.js` (Alpine.js, `@alpinejs/collapse`, `@alpinejs/focus`, GSAP, Embla Carousel and `embla-carousel-autoplay` must be in the bundle; `basecamp.js` registers the two Alpine plugins itself). `basecamp.js` is an
   Alpine plugin that registers every component's `Alpine.data`; the site owns the Alpine instance and starts it:
   ```js
   import Alpine from 'alpinejs';
   import basecamp from './basecamp';

   Alpine.plugin(basecamp);
   Alpine.start();
   ```
2. **Load the Barlow webfont** (referenced by `--font-sans`) — e.g. via Google Fonts in the layout's `<head>`:
   ```html
   <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
   ```
3. **Rebrand** by editing `resources/css/theme.css`, the one file holding every value
   (see [Rebranding](#rebranding)).
4. **Trim to the site.** The page builder offers all 20 sections — remove the stanzas a site doesn't
   need from `resources/fieldsets/page_builder.yaml`, and delete anything else you won't use; each
   component's `resources/docs/{group}/{name}/README.md` lists what it uses.
5. **Build a page.** Fill the Header, Footer, Company and Brand globals in the CP and publish — the
   layout + `default` template already render header → page builder → footer.

## How it works

- **The site owns the code.** After install every view, fieldset, stylesheet and script is the
  site's own file; `composer update` never changes how a site renders. Only the `json_ld` tag, the
  CP translations and the spatie dependencies (responsive images, schema.org) stay in the package.
- **One folder per component, grouped by type:** `resources/views/{group}/{name}/`, with the groups
  `core`, `components`, `shell`, `sections` and `features`. Inside, the same shape every time:
  ```
  sections/hero/
  ├── _hero.antlers.html     the entry view
  └── variants/              partials dispatched by name: variants/, sets/, columns/, nav/
      ├── _overlay.antlers.html
      └── _stacked.antlers.html
  ```
  Views are plain site views (`{{ partial src="sections/hero/hero" /}}`).
- **Stylesheets, scripts and docs mirror that tree** in `resources/css/{group}/{name}/`,
  `resources/js/{group}/{name}/` and `resources/docs/{group}/{name}/`: one stylesheet (and at most
  one script) per component, named after it in kebab-case — `resources/css/sections/hero/hero.css` —
  and one `README.md` (`resources/docs/sections/hero/README.md`). Every token value lives in
  `resources/css/theme.css`, one Tailwind `@theme` block; component stylesheets only hold rules.
- **Fieldsets live where Statamic expects them:** `resources/fieldsets/{group}/{name}.yaml`, imported
  plainly (`import: sections.hero`, `import: core.section_settings`) and editable in the CP.
- **CSS and JS entries:** `resources/css/basecamp.css` imports `theme.css`, the tokens and every component
  stylesheet, `resources/js/basecamp.js` every script. All CSS is order-independent; drop the lines
  of components you delete.
- **The page builder** (`resources/fieldsets/page_builder.yaml`) has one stanza per section
  importing `sections.{handle}`, grouped for editors into Intro, Content, Lists, Social proof,
  Actions and Advanced. The loop dispatches each set to `sections/{type}/{type}`, so a
  section you build yourself — `resources/views/sections/pricing/_pricing.antlers.html` plus
  `resources/fieldsets/sections/pricing.yaml` and a stanza — works exactly like a Basecamp one.
- **Taking an upstream fix:** copy the changed files from `vendor/letsdeploy/statamic-basecamp/export/`
  into the site and review with `git diff`. Re-running the starter-kit install also works, but it
  overwrites *every* file — restore your `resources/css/theme.css`, `page_builder.yaml` and `content/` with
  `git checkout` afterwards. Since no value lives in a component stylesheet, component CSS can always be
  taken wholesale; for `theme.css`, compare it with the vendor copy — added lines are new tokens to copy in.

## Articles

The **articles** module adds a dated `articles` collection routed at `/artikelen/{slug}` with its blueprint
(`import: features.article` — responsive featured image, author, and the article Bard with
image/video/buttons/FAQ sets); the collection template `resources/views/features/articles/show.antlers.html` is always installed.
To use another handle, rename the collection file and blueprint folder by hand.

The detail view renders the byline, date, read time, featured image, share links, `Article` JSON-LD and a
"Meer artikelen" footer. There is no separate listing section — use the **Cards** page-builder section:

- **Teaser** (e.g. homepage): Source → Collection, Articles, a limit of 3, Variant → Cover.
- **Articles index** (e.g. `/artikelen`): a normal page with a Cards section, Variant → Cover and **Pagination** on
  (the amount of cards then acts as the page size, with `?page=n` links below the grid).

The **testimonials** module works the same way: a dated, routed `testimonials` collection whose blueprint imports
the testimonial fieldset plus the page builder — pick Source → Collection on a Testimonials section
to list them.

## Vacancies

The **vacancies** module adds an orderable `vacancies` collection routed at `/vacatures/{slug}` with its
blueprint: a job title, a short **Summary** (the card text), an optional icon *or* featured image for the
card, and the page builder for the vacancy page itself. There is no vacancy template: entries use the
default template, so build each page like any other — start with a **Page header**, then e.g. a Content
section for the role and a Buttons/FAQ block to apply. Drag entries in the CP to set the listing order.

- **Vacancies index** (e.g. a `/vacatures` page): a Cards section, Source → Collection, Vacancies,
  Variant → Default. Each card shows the icon or image, title and summary, and links to the vacancy.
- With no open vacancies the grid renders empty, so hide or disable the section in the page builder.

The **Reviews** section reads a `reviews` collection and the Review global; the
**Form** section needs a form created in the CP.

## Header navigation

The header (`shell/header/_header.antlers.html`) and mobile sidenav (`shell/header/_sidenav.antlers.html`) render the `main_nav` navigation. Each top-level item is one of:

- **Item only** — no children: a direct link.
- **Item with children** — a dropdown (desktop) / slide-in submenu (mobile).

Inside a dropdown, every child is rendered through `shell/header/nav/_item`, which dispatches to:

- **A group** — a child that itself has children. Its title becomes a label and its children render as links beneath it (`shell/header/nav/_group`).
- **A link** — a leaf, rendered in the `variant` chosen on the item (`shell/header/nav/_leaf`):
  - `simple` — title only (`nav/_simple`)
  - `description` — title + supporting description (`nav/_description`)
  - `icon` — icon tile + title + description (`nav/_icon`)

Grouping is one level deep: a dropdown holds links and/or groups, and a group holds links.

### Wiring up the nav fields

Basecamp ships both navigations — `main_nav` (header) and `footer_nav` (footer) — as empty
definitions in `content/navigation/`, ready to fill in the CP under **Navigation**. Their depth
matches what the partials render: three levels for the header (item → dropdown → group links), two
for the footer.

The per-item fields live in the `shell.nav_item` fieldset (`resources/fieldsets/shell/nav_item.yaml`) (`variant`, plus `description` and
`icon`, each shown only for the variants that use it). It also ships the ready-made
`resources/blueprints/navigation/main_nav.yaml` — use it as-is if your nav handle is `main_nav`,
otherwise copy/rename it to match, or import the fieldset in your own navigation blueprint:

```yaml
title: 'Main navigation'
tabs:
  main:
    sections:
      - fields:
          - import: shell.nav_item
```

The `icon` field uses the `fontawesome` icon set (`resources/svg`), matching the rest of Basecamp.

### Variant styling

Each variant is its own BEM block (`nav-simple`, `nav-description`, `nav-icon`) with a group label block (`nav-group`) — their rules live in the header's `header.css`, their partials in `resources/views/shell/header/nav/`. They use the semantic tokens (`text-foreground`, `text-muted-foreground`, `bg-muted`, `bg-accent`), so no new tokens are required.

### Header actions

The call-to-action buttons next to the navigation live in the **Header** global, not in the nav: an
`actions` replicator of buttons (label, variant, prefix/suffix icon, link). The header renders them on
the right of the bar (desktop), and the mobile menu repeats them pinned at its bottom.

Basecamp ships both halves: the blueprint (field definitions) and the global **set**
(`content/globals/header.yaml`), so the global shows up in the CP ready to fill in.

### Composable footer

The footer is composed per site in the **Footer** global: a `Columns` replicator where each set is a
column type. An empty replicator shows only the logo and copyright line.

Column types:

- **About** — heading (empty = site name), markdown text (empty = the company info text), optional
  social icons.
- **Contact** — the Company contact details. One location: its address, opening hours and any
  contact details of its own (empty fields fall back to Company). Several locations: the Company
  contact details plus a list of the location names — linked when locations have pages — instead of
  repeating every location in full. Toggles for address, opening hours and socials. KVK/BTW numbers
  from the Company global render here when filled.
- **Opening hours** — one table for a single location, the per-day overview for several; nothing
  without locations.
- **Navigation** — one column per **top-level item** of a nav, child items as links. Picks any nav;
  empty means `footer_nav`. Group several link lists ("Diensten", "Werkgebieden") as top-level items of
  one nav, or point separate Navigation sets at separate navs.

A Navigation set may produce several columns; the grid divides the row equally among however many
columns come out. Everything is presence-driven: empty fields hide.

## Contact and locations

**Contact details belong to the business.** The **Company** global holds one phone number, email and
WhatsApp number, next to the legal and brand identity (info text, registration date, KVK/BTW, badges
and the brand's socials). The footer, the Asset with contact section, the form's WhatsApp link and
the floating WhatsApp button all read it — so a zzp'er without a physical place needs nothing else.

**Locations are optional.** The **locations** module installs the **Locations** and **Team**
collections together; skip it for a business without a place visitors come to. Without it, the
location components (Location hours section, opening hours block, footer opening-hours column) render
nothing.

A location has a name, image, address, opening hours, a **team** (people picked from the **Team**
collection — one person can work at several locations) with a label like "Kapsters", an optional
call-to-action button ("Afspraak maken") and **optional contact details of its own**. Fill those only
when the location has its own number: empty fields fall back to the Company details.

- **Opening hours:** one location shows a table; several show a per-day overview. Fill every day
  (type "Gesloten" for closed days) so the overview stays complete.
- **Location-bound places** (Location hours section, the footer with one location) show the
  location's own contact details, falling back to Company per field. **Business-wide places** (the
  floating WhatsApp button, the form) always use Company. The Asset with contact section shows the
  Company links plus labelled links ("Bel Woerden") for every location with details of its own.
- **Location pages are opt-in:** add `route: '/locaties/{slug}'` to `content/collections/locations.yaml`
  and each location gets a page built with its own page builder (the location's Page tab). Cards and
  the footer then link to those pages automatically.

## Styling

Components are BEM-classed Antlers partials with their CSS in the mirrored `resources/css/{group}/{name}/` folder. Components carry **no inline Tailwind**; all styling lives in the components' CSS files and is composed from the Tailwind tokens via `@apply` — compiled by your Vite/Tailwind build. Every CSS file is order-independent, so the import order in `resources/css/basecamp.css` doesn't matter (`theme.css` first).

### Design tokens

Every token is in **one site-owned file, `resources/css/theme.css`** — the per-site brand. It is a
single Tailwind `@theme` block, so each token is both a CSS variable and a utility
(`--color-footer` → `bg-footer`). The kit ships it with its defaults, grouped under short headings:

- **Brand ramp** — `--color-brand-50 … --color-brand-950` (OKLCH);
- **Colors** — the semantic set (shadcn-style surface + `-foreground` pairs, all `--color-*`);
- **Components** — `--color-button…`, `--color-header…`, `--color-page-header…`, `--color-footer…`,
  `--color-link`, `--color-whatsapp…`, the logo heights and `--pattern-opacity`;
- **Typography**, **Layout and shape** (content widths `max-w-narrow` / `content` / `wide` / `page`,
  the section gap `--spacing-section`, the radii) and **Motion** (marquee speed).

No other stylesheet sets a value, so you never edit a component file to rebrand. The full map is in
`resources/docs/theme/README.md`. Light values that repeat are references
(`--color-card: var(--color-background)`), and colors that differ in dark mode are one `light-dark()`
value each.

You provide the **`Barlow`** webfont (referenced by `--font-sans`). The quote section uses `--font-quote`, which defaults to the system serif stack (Georgia); point it at a webfont in `theme.css` if the brand has one.

#### Rebranding

`theme.css` is this site's — change the values in place. For a full reskin, edit the brand
ramp (`--color-brand-50 … 950`); the semantic tokens derive from it. For surface-level
tweaks, the usual knobs (a color that differs in dark mode is written `light-dark(<light>, <dark>)`):

```css
--color-primary: var(--color-brand-500);    /* the brand action color */
--color-primary-foreground: …;              /* keep ≥ 4.5:1 contrast against primary */
--color-button: light-dark(oklch(0.6 0.14 152), oklch(0.64 0.15 152));  /* the CTA fill — separate from primary */
--color-footer: light-dark(var(--color-primary), var(--color-background));  /* the footer surface */
--color-header: var(--color-background);    /* the sticky header bar */
--color-overlay: oklch(0 0 0);              /* hero overlay + cover/location card scrims */
```

When you recolor the header or footer, set `--header-scheme` / `--footer-scheme` to match (see below);
they sit in the `:root` rule under the `@theme` block.

The full color set: `background`, `foreground`, `card(-foreground)`, `popover(-foreground)`,
`primary(-foreground)`, `button(-foreground)`, `footer(-foreground)`, `header(-foreground)`,
`page-header(-foreground)`, `secondary(-foreground)`, `muted(-foreground)`, `accent(-foreground)`,
`overlay(-foreground)`, `border`, `ring`, `ring-on-surface`, `link`, `destructive`, `success`, `warning`,
`rating`, `verified`, `whatsapp(-foreground)`. Convention: every
surface has a matching `*-foreground` text color; **`accent`** = light brand tint (icon chips, hovers),
**`muted`** = neutral hover / subtle surface + dim text (`muted-foreground`), **`button`** = the
primary-button fill, kept separate from `primary` so the CTA can differ (ships green by default),
**`footer`** = the footer surface, separate from `primary` so the footer can differ (defaults to
`primary`), **`header`** = the fixed header bar surface, separate from `background` so the header
can differ (defaults to `background`), **`page-header`** = the page-header band surface, separate
from `accent` so the band can differ (defaults to `accent`), **`overlay`** = the dark layer over
images. To recolor the whole brand at once, override the ramp instead — `--color-primary` derives
from `--color-brand-500`.

#### Multisite

The layout sets `data-site="{{ site:handle }}"` on `<html>`. Give another site its own brand with a
block at the end of `theme.css` that overrides only what differs:

```css
[data-site="brand_b"] {
    --color-brand-500: oklch(0.62 0.17 30);
    --color-footer: var(--color-brand-950);
}
```

Every token works this way because the utilities read the variables at runtime. Breakpoints and keyframes are compiled in and stay shared.

#### Updating `theme.css`

Re-installing overwrites `theme.css` with the kit's defaults. To take new tokens from an update, compare
your copy with `vendor/letsdeploy/statamic-basecamp/export/resources/css/theme.css` (or let an AI do it):
added lines are new tokens — copy them in under the same group and keep your own values.

#### Corner radius (images / videos / cards)

Framed content — images, videos and cards — shares one radius token, `--radius-media`,
the `rounded-media` utility. It defaults
to `0.75rem` (Tailwind's `rounded-xl`) and is **not** flipped in dark mode. Override it
once in `resources/css/theme.css` to reshape every framed surface at once:

```css
--radius-media: 1.5rem;   /* softer corners everywhere (or 0 for square) */
```

The review and testimonial cards have their own knob, `--radius-review` (default `1rem`, the
`rounded-review` utility). The hero's stacked image (`rounded-4xl`) is art-directed and has none.

#### Header & footer logo variant

The header and footer each render both brand logo assets (`brand:logo_on_light` and `brand:logo_on_dark`)
and show one based on a companion switch — `--header-scheme` / `--footer-scheme` (`light` | `dark`) — via a
CSS **style query**, so the logo tracks *that surface's* lightness, not the page color scheme. Defaults:
both follow page mode — `light`, flipping to `dark` in an `@media (prefers-color-scheme: dark)` rule — because the default brand
`primary` (the footer surface) is a light cyan. When you give a surface a custom color, set its scheme to
match — e.g. a dark header in light mode needs `--header-scheme: dark` so the on-dark logo shows. Requires a
browser with custom-property style-query support (Chrome 111+, Safari 18, Firefox 128+).

#### Dark mode

Dark mode follows the visitor's OS/browser preference with **no JavaScript and no class**. `:root` sets
`color-scheme: light dark`, and every color that differs is written once with both values:

```css
--color-background: light-dark(oklch(1 0 0), oklch(0.18 0 0));
```

The browser picks the value itself, so there is no flash of the light theme and nothing to load first.
Tokens that don't differ (`--color-primary`, `--color-ring`, …) are plain values, and references
(`--color-card-foreground: var(--color-foreground)`) follow along. There are no `dark:` utilities inside the
components. The two keyword tokens `light-dark()` can't hold, `--header-scheme` / `--footer-scheme`,
flip in an `@media (prefers-color-scheme: dark)` rule, as does the logos section's `white_in_dark`.

There is deliberately no manual theme toggle. Forcing one theme for the whole site is
`color-scheme: light` (or `dark`) in `theme.css`, though the scheme switches and `white_in_dark` still
follow the OS. Requires `light-dark()` support (Chrome 123+, Safari 17.5+, Firefox 120+), already
below the style-query baseline above.

### Accessibility

The theme ships sensible a11y defaults, so every site inherits them:

- **Visible focus** — a `:focus-visible` ring on every interactive element, themeable via the
  `--color-ring` token (`resources/css/core/focus/focus.css`). On colored surfaces (the primary band,
  footer, hero overlay, cover cards) it switches to `--color-ring-on-surface` — the surface's own
  text color by default — so focus never disappears into the background.
- **Reduced motion** — the logo marquee and the mobile-menu animation honor
  `prefers-reduced-motion: reduce`.
- **Keyboard + ARIA** — the header dropdown and mobile menu are keyboard-operable (Escape closes and
  returns focus) with `aria-expanded` / `aria-controls`; the FAQ and testimonial toggles, the icon-only
  controls (hamburger, WhatsApp), and the opening-hours table (`<th scope="row">`) are all labelled.

The published `layout.antlers.html` wires up the rest: `<html lang>`, a `<main id="main" tabindex="-1">`
landmark around the template content, and a visible-on-focus skip link targeting it (the
`tabindex="-1"` matters — without it audits report "skip link is not focusable"). If you swap in your
own layout, keep those pieces:

```antlers
<a href="#main" class="sr-only focus:not-sr-only">Naar inhoud</a>
{{ partial src="shell/header/header" /}}
<main id="main" tabindex="-1">{{ template_content }}</main>
{{ partial src="shell/footer/footer" /}}
```

One thing stays yours regardless: **one `<h1>` per page** — the hero and the page-header section each
render an `<h1>`, so use one *or* the other on a given page (section headers render `<h2>`–`<h6>`).

### Background patterns

Sections and the page header can carry a decorative brand motif behind their content. The shared
`core.pattern` fieldset adds a clearable `Background pattern` select (currently `Mountain`). Sections get it
through their **settings** (`core.section_settings`); the page header has it as a top-level field.
Editors opt in per placement. A chosen pattern mixes the `pattern pattern--{value}` classes into the
block's element. With no pattern selected nothing is added, so the DOM stays untouched.

The motif is painted as a CSS `mask` on `.pattern::before` and filled with `currentColor`, so it
inherits the block's foreground color (white on the `primary` / `secondary` bands, dark on a plain
section) and flips with dark mode automatically — no variant-specific rules.

Each pattern is one `.pattern--{name}` rule in `resources/css/core/pattern/pattern.css` setting
`--motif` to its SVG (`resources/css/core/pattern/patterns/{name}.min.svg`) with a **relative `url()`**, and `--motif-size`. Because
your app compiles the CSS through Vite, the SVG is picked up as a regular Vite asset — a hashed,
long-cacheable file in production builds, served directly by the dev server under `vite dev` — instead
of tens of kilobytes of path data inlined into every CSS bundle.

To add a pattern, drop `{name}.min.svg` into `resources/css/core/pattern/patterns/`, add a
`.pattern--{name}` rule to `pattern.css` (relative `url('./patterns/{name}.min.svg')`), and add a `{name}`
option to `resources/fieldsets/core/pattern.yaml`. Every block that offers patterns gets the new one.

### BEM contract

Each component has one stylesheet named after it, holding its BEM blocks; each block has optional `--variant-{value}` modifiers driven by fieldset values. Examples:

```html
<section class="section section--variant-primary">
    <div class="section__inner">
        <div class="section__content section__content--width-default">
            …
        </div>
    </div>
</section>
```

Modifier keys mirror fieldset YAML keys 1:1 (`variant` → `--variant-{value}`). The default value is always emitted (no implicit state). Spacing is the exception — it is **not** a modifier; vertical rhythm is computed in CSS from each section's variant and the section before it, so no `--spacing-*` classes exist.

To extend a component without editing it, target the block/modifier classes directly — do **not** re-target the block alone, since that would override every variant:

```css
/* site.css: extend, don't override base */
.section--variant-primary {
    @apply rounded-3xl;
}
```

For bigger changes, edit the component's own files in `resources/views/{group}/{component}/` (and its `resources/css/…` / `resources/js/…` mirror) — they're yours.
