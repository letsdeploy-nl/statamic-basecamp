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

- **A page builder with 22 sections**, grouped for editors:
  - *Intro*: Hero, Page header
  - *Content*: Content, Panels, Asset with links, Stories, Quote, Notice
  - *Lists*: Cards, FAQ, Labels
  - *Social proof*: Testimonials, Logos
  - *Actions*: Call to action, Form, Asset with contact, Business profile, Map (a picture with a pin; needs a Mapbox token in `.env`)
  - *Addons*: Reviews (needs the Reviews addon), Product (needs the Cargo addon)
  - *Advanced*: Slice (reusable blocks), Embed
- **A minimal layout for landing pages**: logo-only header and a short footer with your policy links. Set `layout: minimal` on a collection.
- **A header and footer** driven from the control panel: dropdown navigation, a mobile menu, call-to-action
  buttons, and footer columns you compose yourself.
- **One theme.** Every color, font, width and radius is a token; your site sets the ones it changes.
  The font defaults to the system sans-serif stack; set `--font-sans` to use your own, and
  `--font-heading` for titles in another face.
- **Dark mode** that follows the visitor's system setting: pure CSS, no toggle, no flash.
- **Accessibility built in**: visible focus rings, keyboard-operable menus, a skip link, reduced-motion support.
- **Slices** for reusable blocks, and optional Google reviews through an addon.
- **A team**: one entry per person, used as the author of an article, the receiver of a form and the
  people at a business profile. Nobody needs a control-panel account to appear on the site.
- **Articles**, as one optional install step: an article page with author, date, reading time, the image
  beside the title, share links and more articles.
- **JSON-LD** for FAQs and articles.

## Requirements

- Statamic 6
- Tailwind CSS 4, built with Vite
- Node, for the Vite build

## Installation

These steps start from a fresh `composer create-project statamic/statamic` site.

1. **Require the addon.** SEO Pro comes with it: the title, meta description, canonical link and
   Open Graph tags are SEO Pro's, and the layout prints none of its own.

   ```bash
   composer require letsdeploy/statamic-basecamp
   ```

2. **Remove the views Statamic's scaffold ships**, so the addon's are used. A view in your site
   always wins over the addon's at the same path:

   ```bash
   rm resources/views/layout.antlers.html resources/views/default.antlers.html \
      resources/views/home.antlers.html resources/views/errors/404.antlers.html
   ```

   Also take `template: home` out of the scaffold's home entry (`content/collections/pages/home.md`),
   or the home page looks for a view that is gone.

3. **Publish what has to live in your site.** Existing files are left alone.

   ```bash
   php artisan vendor:publish --tag=basecamp-site
   ```

   That gives you the global sets (Brand, Legal, Header, Footer, Floating action), the two
   navigations, the `slices`, `business_profiles` and `team` collections with their blueprints, and
   the page blueprint. For articles (a blog, news), also run:

   ```bash
   php artisan vendor:publish --tag=basecamp-articles
   ```

4. **Set the site's language.** Front-end strings follow the site's `lang` in `resources/sites.yaml`,
   not the app's locale. For Dutch it must be `lang: nl`; `nl_NL` does not match and shows English.
   The control panel follows `APP_LOCALE` and each user's own preference, so it can stay English.

5. **Add the npm packages** the components use (`bun add` works the same):

   ```bash
   npm install alpinejs @alpinejs/collapse @alpinejs/focus embla-carousel embla-carousel-autoplay
   ```

6. **Import the stylesheet** in `resources/css/site.css`, after Tailwind, and your own theme after it:

   ```css
   @import "tailwindcss";
   @import "../../vendor/letsdeploy/statamic-basecamp/resources/css/basecamp.css";
   @import "./theme.css";
   ```

   `basecamp.css` brings the default theme, the addon's few stylesheets and a `@source` for its views
   (Tailwind does not scan `vendor/` by itself). Create `resources/css/theme.css` for your brand; it
   may start empty.

7. **Register the scripts** in `resources/js/site.js`:

   ```js
   import Alpine from 'alpinejs';
   import basecamp from '../../vendor/letsdeploy/statamic-basecamp/resources/js/basecamp.js';

   Alpine.plugin(basecamp);
   Alpine.start();
   ```

8. **Add your icons.** Icon fields pick from the SVG files in `resources/icons`: one file per icon,
   named after it. Our own sites put Font Awesome Pro's `solid` and `brands` folders there. Icon sets
   are licensed per site and never ship with the addon; without the folder editors get Statamic's
   built-in icons.

9. **Add your tags to the `<head>`**: favicons, analytics and other addons' loaders go in
   `resources/views/shell/head/_site.antlers.html`. An item of your own in the header (a cart icon, a
   language switch) goes in `resources/views/shell/header/_site.antlers.html`. Both files are empty in
   the addon and meant to be filled, so they are not overrides.

10. **Build**:

    ```bash
    npm run build
    ```

11. **Tell Claude about it** (optional): add this line to your site's `CLAUDE.md`, so Claude Code
    knows how to override the addon and where its component docs are:

    ```
    @vendor/letsdeploy/statamic-basecamp/AGENTS.md
    ```

### First content

- **A business profile** (Collections → Business profiles) with your address, contact details and
  opening hours. The footer, the contact sections, the forms and the floating WhatsApp button read
  it, and a site needs at least one.
- **Team members** (Collections → Team) for the people who appear on the site: an article's author
  and a form's receiver are picked from them.
- **The globals**: Brand (logos, about text, socials, badges, selling points), Legal (KVK, VAT
  number), Header and Footer. Then the navigations, and your pages: a page without a template of its
  own uses the page builder.

### Optional addons

| Addon | Unlocks | Also needs |
| --- | --- | --- |
| [`letsdeploy/statamic-turnstile`](https://github.com/letsdeploy-nl/statamic-turnstile) | Spam protection on forms: add its Turnstile field to a form's blueprint | `{{ turnstile:scripts }}` in `shell/head/_site`, and `TURNSTILE_SITE_KEY` / `TURNSTILE_SECRET_KEY` in `.env` |
| [`letsdeploy/statamic-reviews`](https://github.com/letsdeploy-nl/statamic-reviews) | The **Reviews** section and the review summary in the hero and page header | its own publish steps and Apify token (see its README) |
| `duncanmcclean/statamic-cargo` | The **Product** section: a product with its price and an add-to-cart button | your own cart and checkout pages, as Cargo documents |

The **Map** section needs no addon, only `MAPBOX_TOKEN` in `.env` (and optionally `MAPBOX_STYLE`). It
shows a map picture with a pin; a click opens the place in Google Maps.

### Multisite

The published collections and global sets know nothing about your sites. After publishing, add
`sites:` (and `propagate: false` where each site has its own entries) to `business_profiles`, `team`
and, if you use them, `articles` in `content/collections/`, and create each global's data per site in
the control panel. Every site needs its own business profile. A second brand's colours go in a
`[data-site="…"]` block in `theme.css` (see the theme README).

### Developing against a local copy

With the addon as a Composer `path` repository, Composer symlinks it into `vendor/`, and the build
then looks for the addon's npm imports in the addon's own folder instead of your site's
`node_modules`. The scaffold ships `vite.config.ts` (on vite-plus); add this to its config object, or
set `"options": {"symlink": false}` on the repository:

```ts
resolve: { preserveSymlinks: true },
```

The addon is written in English and ships Dutch, for the site and the control panel alike. Add your
own `lang/{locale}.json` for any other language.

## Make it yours

Everything is overridden the same way: put a file in your site and it replaces the addon's.

| To change | Put a file at |
| --- | --- |
| A token (color, radius, font…) | `resources/css/theme.css`, inside `@theme { … }` |
| A view | the same path under `resources/views/`, e.g. `resources/views/sections/hero/_hero.antlers.html` |
| A fieldset | `resources/fieldsets/vendor/basecamp/…`, e.g. `resources/fieldsets/vendor/basecamp/sections/hero.yaml` |
| The page builder | `resources/fieldsets/vendor/basecamp/page_builder.yaml` |
| A globals or navigation blueprint | its normal path, e.g. `resources/blueprints/globals/brand.yaml` |
| Tags in the `<head>` (favicons, analytics…) | `resources/views/shell/head/_site.antlers.html` |
| An item of your own in the header | `resources/views/shell/header/_site.antlers.html` |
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

The addon provides the `pages` blueprint and three collections: `slices` (reusable page-builder
blocks for the **Slice** section), `business_profiles` and `team`.

For articles (a blog, news), run `php artisan vendor:publish --tag=basecamp-articles`. It adds an `articles` collection
at `/blog/{slug}` and an Articles global. An article is a title, one rich-text body, an author (a team member) and the
Listing card (image and excerpt); the page is the addon's `articles/show` template. List the articles
on any page with the **Cards** section, and fill the Articles global to show a contact card beside
every article or to turn on share links. See [`components/article`](.claude/docs/components/article/README.md). For the **Reviews** section, add the
[`letsdeploy/statamic-reviews`](https://github.com/letsdeploy-nl/statamic-reviews) addon, which fills a
`reviews` collection and the Review global from Google. Both the section and the review summary in the
hero and page header show nothing without it; the section sits in its own *Addons* group in the page builder. The **Product** section sits in the same group: with
`duncanmcclean/statamic-cargo` installed it shows a product, its price and an add-to-cart button; the
cart and checkout pages stay your own.

The `business_profiles` collection holds how customers reach the business: one entry with the name,
address, contact details and opening hours, or one per location for a business with several. Turn off
"Show address to customers" on a profile for a business nobody can visit; the hours then read as the
hours you can be reached. The first profile in the list is the main one. With several, the opening-hours
section shows a tab per profile and the footer lists them; give the collection a `route` when each
should have a page of its own. Logos, the about text, socials, badges and selling points are on the
Brand global; KVK, VAT number and registration date on the Legal global, which also holds an IBAN and a
registered address for your own documents (neither is shown on the site). See
[`components/business_profile`](.claude/docs/components/business_profile/README.md).

The `team` collection holds the people behind the business: a name, a role, a photo and a short text
each. Pick a team member as the author of an article or the receiver of a form, add them to a business
profile's team, or list the collection on a page with the **Cards** section. They are not users: a
user is for logging in, and a person shown on the site needs no account. Give the collection a `route`
when each member should have a page. See [`components/team`](.claude/docs/components/team/README.md).

Anything else (vacancies, testimonials) is yours to build.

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
└── fieldsets/sections/hero.yaml its fields
.claude/docs/sections/hero/README.md   its documentation
```

Components are grouped as `core` (section wrapper, buttons, rich text), `components` (cards,
contact details, opening hours…), `shell` (header, footer) and `sections` (the page-builder blocks).

Styling is Tailwind utilities written in the templates, built on the theme tokens (`bg-primary`,
`rounded-media`). Variants are a data attribute on the element (`data-variant="outline"`) styled with
`data-[variant=outline]:…` utilities. Eight stylesheets remain for what a template can't carry: the
theme, the focus ring, the heading utility, the background pattern, rich text from the editor (`.rich-text`), the spacing
between sections, what coloured surfaces change for their content and the form fields Statamic renders.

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

## Contributing

```bash
composer install
vendor/bin/phpunit
composer pint
```

The unit suite covers the PHP and the addon's wiring. Components have no automated tests; check a
change by requiring the addon in a fresh Statamic site.
