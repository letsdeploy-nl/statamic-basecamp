```
     *        .       /\      *         .      *
         .           /**\        /\        .
   *        /\      /    \   *  /**\    .
      .    /**\    /      \    /    \    /\    *
          /    \  /        \  /      \  /**\
    *    /      \/          \/        \/    \   .
        /                 /\                 \
  _____/_________________/__\_________________\_____
    _
   | |__   __ _ ___  ___  ___ __ _ _ __ ___  _ __
   | '_ \ / _` / __|/ _ \/ __/ _` | '_ ` _ \| '_ \
   | |_) | (_| \__ \  __/ (_| (_| | | | | | | |_) |
   |_.__/ \__,_|___/\___|\___\__,_|_| |_| |_| .__/
                                            |_|
```

# Basecamp

> Every Statamic summit starts here.

Basecamp is an addon for **Statamic 6**: a page builder, a library of Antlers components and the CSS
to match. Require it, set your brand colors, and start building pages.

The addon owns the views, fieldsets, styles and scripts, and it stays installed. Your site holds only
what is yours: its brand, its content, and the files you chose to override. An override is a file at
the same path in your site; there is nothing to eject or publish first.

Basecamp is **opinionated, not a bare-bones default**. It ships with the styling we prefer (the
colors, spacing, type scale and component designs we use ourselves), so a site looks finished from
the first page. Every value is a token and every file can be overridden, so you can restyle it; it
just doesn't start from a blank slate.

## What you get

- **A page builder with 21 sections**, grouped for editors:
  - *Intro*: Hero, Page header
  - *Content*: Content, Panels, Asset with links, Stories, Quote, Notice
  - *Lists*: Cards, FAQ, Labels
  - *Social proof*: Testimonials, Logos
  - *Actions*: Call to action, Form, Asset with contact, Location hours, Map (needs a Mapbox token)
  - *Addons*: Reviews (needs the Reviews addon)
  - *Advanced*: Slice (reusable blocks), Embed
- **A minimal layout for landing pages**: logo-only header and a short footer with your policy links. Set `layout: minimal` on a collection.
- **A header and footer** driven from the control panel: dropdown navigation, a mobile menu, call-to-action
  buttons, and footer columns you compose yourself.
- **One theme.** Every color, font, width and radius is a token; your site sets the ones it changes.
  The font defaults to the system sans-serif stack; set `--font-sans` to use your own.
- **Dark mode** that follows the visitor's system setting: pure CSS, no toggle, no flash.
- **Accessibility built in**: visible focus rings, keyboard-operable menus, a skip link, reduced-motion support.
- **Slices** for reusable blocks, and optional Google reviews through an addon.
- **JSON-LD** for FAQs.

## Requirements

- Statamic 6
- Tailwind CSS 4, built with Vite
- Node, for the Vite build

## Installation

1. **Require the addon.**

   ```bash
   composer require letsdeploy/statamic-basecamp
   ```

2. **Remove the layout, default template and 404 Statamic's scaffold ships**, so the addon's are used.
   A view in your site always wins over the addon's at the same path:

   ```bash
   rm resources/views/layout.antlers.html resources/views/default.antlers.html \
      resources/views/errors/404.antlers.html
   ```

   Statamic's home page and its `home` template stay as they are until you replace them.

3. **Publish what has to live in your site**: the global sets, the navigations, the `slices`
   collection and the page and slice blueprints. Existing files are left alone.

   ```bash
   php artisan vendor:publish --tag=basecamp-site
   ```

4. **Add the npm packages** the components use:

   ```bash
   npm install alpinejs @alpinejs/collapse @alpinejs/focus embla-carousel embla-carousel-autoplay mapbox-gl
   ```

5. **Import the stylesheet** in `resources/css/site.css`, after Tailwind, and your own theme after it:

   ```css
   @import "tailwindcss";
   @import "../../vendor/letsdeploy/statamic-basecamp/resources/css/basecamp.css";
   @import "./theme.css";
   ```

   `basecamp.css` brings the default theme, the addon's few stylesheets and a `@source` for its views
   (Tailwind does not scan `vendor/` by itself). Create `resources/css/theme.css` for your brand; it
   may start empty.

6. **Register the scripts** in `resources/js/site.js`:

   ```js
   import Alpine from 'alpinejs';
   import basecamp from '../../vendor/letsdeploy/statamic-basecamp/resources/js/basecamp.js';

   Alpine.plugin(basecamp);
   Alpine.start();
   ```

7. **Build**:

   ```bash
   npm run build
   ```

8. **Tell Claude about it** (optional): add this line to your site's `CLAUDE.md`, so Claude Code knows
   how to override the addon and where its component docs are:

   ```
   @vendor/letsdeploy/statamic-basecamp/AGENTS.md
   ```

Fill the globals in the control panel (Brand, Company, Header and Footer), fill the navigations, and
build your pages: a page without a template of its own uses the page builder.

The addon is written in English and ships Dutch, for the site and the control panel alike. A site
whose locale is `nl` shows Dutch; add your own `lang/{locale}.json` for any other language.

For search engines the layout prints a title, a canonical link and basic Open Graph tags. Meta
descriptions and richer SEO are left to you, for example with SEO Pro.

## Make it yours

Everything is overridden the same way: put a file in your site and it replaces the addon's.

| To change | Put a file at |
| --- | --- |
| A token (color, radius, font…) | `resources/css/theme.css`, inside `@theme { … }` |
| A view | the same path under `resources/views/`, e.g. `resources/views/sections/hero/_hero.antlers.html` |
| A fieldset | `resources/fieldsets/vendor/basecamp/…`, e.g. `resources/fieldsets/vendor/basecamp/sections/hero.yaml` |
| The page builder | `resources/fieldsets/vendor/basecamp/page_builder.yaml` |
| A globals or navigation blueprint | its normal path, e.g. `resources/blueprints/globals/company.yaml` |
| Tags in the `<head>` (favicons, analytics…) | `resources/views/shell/head/_site.antlers.html` |
| A script | `Alpine.data('stories', yourFactory)` after `Alpine.plugin(basecamp)` in `site.js` |
| A translation | `lang/nl.json` in your site |

Copy the addon's file from `vendor/letsdeploy/statamic-basecamp/resources/` as the starting point.
Editing a fieldset or blueprint in the control panel writes that same override file for you. An
overridden file no longer follows the addon's updates, so override as little as you need.

### Rebrand

For a full reskin, set the brand ramp (`--color-brand-50` … `--color-brand-950`) in your
`resources/css/theme.css`; the other colors derive from it. For smaller changes, set individual tokens:

```css
@theme {
    --color-button: light-dark(oklch(0.6 0.14 152), oklch(0.64 0.15 152));
    --color-footer: var(--color-brand-950);
    --radius-media: 1.5rem;
}
```

A color that differs in dark mode is written as `light-dark(<light>, <dark>)`. The full token list,
multisite brands and the header/footer logo switch are covered in
[`.claude/docs/theme/README.md`](.claude/docs/theme/README.md).

### The page builder

Your page and slice blueprints import the addon's builder (`import: basecamp::page_builder`), so every
section is available and new ones arrive with an update.

To hide sections, regroup them or add your own, copy
`vendor/letsdeploy/statamic-basecamp/resources/fieldsets/page_builder.yaml` to
`resources/fieldsets/vendor/basecamp/page_builder.yaml` and edit the copy. From then on the builder
is your file: sections added to the addon later need their stanza added by hand.

### Add your own section

A section is a view, a fieldset and a stanza in your copy of the page builder:

```
resources/views/sections/pricing/_pricing.antlers.html
resources/fieldsets/sections/pricing.yaml
```

```yaml
pricing:
  display: Pricing
  fields:
    - import: sections.pricing
```

The page builder renders a set with the view of the same name, whether it is yours or the addon's.
Style it with Tailwind utilities in the view.

## Collections

The addon provides the `pages` blueprint and a `slices` collection (reusable page-builder blocks for
the **Slice** section). For the **Reviews** section, add the
[`letsdeploy/statamic-reviews`](https://github.com/letsdeploy-nl/statamic-reviews) addon, which fills a
`reviews` collection and the Review global from Google. Both the section and the review summary in the
hero and page header show nothing without it; the section sits in its own *Addons* group in the page builder.

Anything else (blog, team, vacancies, locations, testimonials) is yours to build. The business's
address, contact details and opening hours live on the Company global.

### Building a collection's blueprint

Basecamp gives you three blocks to put in a blueprint. Give each its own section, in the order you
want, between your own fields:

```yaml
title: Post
tabs:
  main:
    sections:
      - fields:
          - handle: title
            field:
              type: text
              required: true
      - display: Page builder
        fields:
          - import: basecamp::page_builder
      - display: Listing card
        instructions: How this entry looks when a Cards section lists it.
        collapsible: true
        fields:
          - import: basecamp::entry.card
      - display: Entry settings
        collapsible: true
        fields:
          - import: basecamp::entry.settings
```

| Block | Gives the entry | Needed for |
| --- | --- | --- |
| `basecamp::page_builder` | the page builder | a detail page (the collection also needs a `route`) |
| `basecamp::entry.card` | image, icon, excerpt and a detail line | being listed by the **Cards** section |
| `basecamp::entry.settings` | the "hide floating button" toggle | per-entry settings |

The same works in the control panel's blueprint editor: add a section, name it, and import the
fieldset. The published page blueprint is exactly this recipe, so change it the same way.

## How it is organised

Every component has its own folder, and its script and docs sit at the same path in their own trees:

```
resources/
├── views/sections/hero/         the templates
├── js/sections/hero/hero.js     its script, if it needs one
├── docs/sections/hero/README.md its documentation
└── fieldsets/sections/hero.yaml its fields
```

Components are grouped as `core` (section wrapper, buttons, rich text), `components` (cards,
contact details, opening hours…), `shell` (header, footer) and `sections` (the page-builder blocks).

Styling is Tailwind utilities written in the templates, built on the theme tokens (`bg-primary`,
`rounded-media`). Variants are a data attribute on the element (`data-variant="outline"`) styled with
`data-[variant=outline]:…` utilities. Six stylesheets remain for what a template can't carry: the
theme, the focus ring, the background pattern, rich text from the editor (`.rich-text`), the spacing
between sections and the form fields Statamic renders.

## Documentation

Every component has its own README in `.claude/docs/`: usage, fields, files and gotchas. Good
places to start:

| Topic | Read |
| --- | --- |
| Tokens, rebranding, dark mode, multisite | [`theme`](.claude/docs/theme/README.md) |
| The page builder | [`core/page_builder`](.claude/docs/core/page_builder/README.md) |
| Section wrapper, variants and spacing | [`core/section`](.claude/docs/core/section/README.md) |
| Header navigation and actions | [`shell/header`](.claude/docs/shell/header/README.md) |
| Footer columns | [`shell/footer`](.claude/docs/shell/footer/README.md) |
| Contact details, address and opening hours | [`components/contact`](.claude/docs/components/contact/README.md) |
| Background patterns | [`core/pattern`](.claude/docs/core/pattern/README.md) |
| Images, `srcset` and `sizes` | [`core/image`](.claude/docs/core/image/README.md) |

## Updating

```bash
composer update letsdeploy/statamic-basecamp
npm run build
```

An update changes how your site renders, so read the release notes and look the site over
afterwards. Files you overrode keep your version; compare them with the addon's when a release
mentions them.

## Developing against a local copy

With the addon as a Composer `path` repository, Composer symlinks it into `vendor/`, and Vite then
resolves the addon's npm imports from the addon's own folder instead of your site's `node_modules`.
Either set `"options": {"symlink": false}` on the repository or add `resolve: { preserveSymlinks: true }`
to your Vite config.

## Contributing

```bash
composer install
vendor/bin/phpunit
composer pint
```

The unit suite covers the PHP and the addon's wiring. Components have no automated tests; check a
change by requiring the addon in a fresh Statamic site.
