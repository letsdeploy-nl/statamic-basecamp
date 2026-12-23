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

Basecamp is a starter kit for **Statamic 6**: a page builder, a library of Antlers components and
the CSS to match. Install it, set your brand colors, and start building pages.

It copies everything into your site. From then on the views, fieldsets, stylesheets and scripts are
your own files: change or delete whatever you like. The kit itself is removed after installing: your
site does not depend on it, and no `composer update` can change how it looks.

Basecamp is **opinionated, not a bare-bones default**. It ships with the styling we prefer (the
colors, spacing, type scale and component designs we use ourselves), so a site looks finished from
the first page. Everything is a token or a file you own, so you can restyle it; it just doesn't start
from a blank slate.

## What you get

- **A page builder with 19 sections**, grouped for editors:
  - *Intro*: Hero, Page header
  - *Content*: Content, Panels, Asset with links, Stories, Quote, Notice
  - *Lists*: Cards, FAQ, Labels
  - *Social proof*: Reviews, Testimonials, Logos
  - *Actions*: Form, Asset with contact, Location hours
  - *Advanced*: Slice (reusable blocks), Embed
- **A header and footer** driven from the control panel: dropdown navigation, a mobile menu, call-to-action
  buttons, and footer columns you compose yourself.
- **One theme file.** Every color, font, width and radius is a token in `resources/css/theme.css`.
  The font defaults to the system sans-serif stack; set `--font-sans` to use your own.
- **Dark mode** that follows the visitor's system setting: pure CSS, no toggle, no flash.
- **Accessibility built in**: visible focus rings, keyboard-operable menus, a skip link, reduced-motion support.
- **Slices** for reusable blocks, and optional Google reviews through an addon.
- **JSON-LD** for FAQs.

## Requirements

- Statamic 6
- Tailwind CSS 4, built with Vite
- Node, for the Vite build. The installer adds the npm packages (`alpinejs`, `@alpinejs/collapse`,
  `@alpinejs/focus`, `gsap`, `embla-carousel`, `embla-carousel-autoplay`) to your `package.json`

## Installation

```bash
php please starter-kit:install letsdeploy/statamic-basecamp
```

> Installing **overwrites** files at the same paths, including the layout, the
> default template and the 404 page. Commit your work first.

The installer asks whether you want Google reviews, requires `spatie/statamic-responsive-images` and
`spatie/schema-org`, registers `App\Providers\BasecampServiceProvider` in `bootstrap/providers.php` and
adds the npm packages the kit needs to your `package.json`.

The kit does not touch your own entry files, so wire it in yourself:

1. **Import the stylesheets** in `resources/css/site.css`, after Tailwind: the theme first, then one
   line per component.

   ```css
   @import "tailwindcss";

   @import "./theme.css";

   @import "./core/bard/bard.css";
   @import "./core/button/button.css";
   @import "./core/focus/focus.css";
   @import "./core/pattern/pattern.css";
   @import "./core/section/section.css";
   @import "./core/section_header/section-header.css";
   @import "./components/breadcrumbs/breadcrumbs.css";
   @import "./components/card/card.css";
   @import "./components/contact/contact.css";
   @import "./components/faq_accordion/faq-accordion.css";
   @import "./components/media_list/media-list.css";
   @import "./components/opening_hours/opening-hours.css";
   @import "./components/pagination/pagination.css";
   @import "./components/social_proof/social-proof.css";
   @import "./components/testimonial/testimonial.css";
   @import "./shell/floating_action/floating-action.css";
   @import "./shell/footer/footer.css";
   @import "./shell/header/header.css";
   @import "./shell/not_found/not-found.css";
   @import "./sections/cards/cards.css";
   @import "./sections/form/form.css";
   @import "./sections/hero/hero.css";
   @import "./sections/labels/labels.css";
   @import "./sections/location_hours/location-hours.css";
   @import "./sections/logos/logos.css";
   @import "./sections/notice/notice.css";
   @import "./sections/page_header/page-header.css";
   @import "./sections/quote/quote.css";
   @import "./sections/panels/panels.css";
   @import "./sections/reviews/reviews.css";
   @import "./sections/stories/stories.css";
   @import "./sections/testimonials/testimonials.css";
   ```

2. **Register the scripts** in `resources/js/site.js`:

   ```js
   import Alpine from 'alpinejs';
   import collapse from '@alpinejs/collapse';
   import focus from '@alpinejs/focus';
   import { review } from './components/review_clamp/review-clamp.js';
   import { dropdown, mobileMenu } from './shell/header/header.js';
   import { marquee, logoSlots } from './sections/logos/logos.js';
   import { stories } from './sections/stories/stories.js';
   import { reviewCarousel } from './sections/reviews/reviews.js';
   import { heroVideo } from './sections/hero/hero.js';
   import { usps } from './components/social_proof/social-proof.js';
   import { openingHoursToday } from './components/opening_hours/opening-hours.js';

   Alpine.plugin(collapse);
   Alpine.plugin(focus);
   Alpine.data('review', review);
   Alpine.data('dropdown', dropdown);
   Alpine.data('mobileMenu', mobileMenu);
   Alpine.data('marquee', marquee);
   Alpine.data('logoSlots', logoSlots);
   Alpine.data('stories', stories);
   Alpine.data('reviewCarousel', reviewCarousel);
   Alpine.data('heroVideo', heroVideo);
   Alpine.data('usps', usps);
   Alpine.data('openingHoursToday', openingHoursToday);

   Alpine.start();
   ```

   Removing a component later? Delete its lines here too.

3. **Build**:

   ```bash
   npm install
   npm run build
   ```

The kit ships a home page built with the page builder, footer columns and navigation
trees, so the site renders right away. Fill the globals in the control panel (Brand, Company, Header and Footer) and replace the home page
with your own.

The kit is written in English and ships Dutch in `lang/nl.json`, for the site and the control panel
alike. A site whose locale is `nl` shows Dutch; add a file for any other language.

For search engines the layout prints a title, a canonical link and basic Open Graph tags. Meta
descriptions and richer SEO are left to you, for example with SEO Pro.

## Make it yours

### Rebrand

Open `resources/css/theme.css`. For a full reskin, change the brand ramp
(`--color-brand-50` … `--color-brand-950`); the other colors derive from it. For smaller changes,
set individual tokens:

```css
--color-button: light-dark(oklch(0.6 0.14 152), oklch(0.64 0.15 152));
--color-footer: var(--color-brand-950);
--radius-media: 1.5rem;
```

A color that differs in dark mode is written as `light-dark(<light>, <dark>)`. The full token list,
multisite brands and the header/footer logo switch are covered in
[`resources/docs/theme/README.md`](export/resources/docs/theme/README.md).

### Trim

You probably don't need all 19 sections. Remove the ones you don't use from
`resources/fieldsets/page_builder.yaml` and delete their folders. Each component's README lists what
it depends on, so you can see what is safe to remove.

### Add your own section

A section is a view, a fieldset and an entry in the page builder:

```
resources/views/sections/pricing/_pricing.antlers.html
resources/fieldsets/sections/pricing.yaml
resources/css/sections/pricing/pricing.css
```

Add a `pricing` set to `page_builder.yaml` that imports `sections.pricing`, and a line for the
stylesheet to `resources/css/site.css`. The page builder picks it up by its handle.

## Collections

The kit ships the `pages` blueprint and a `slices` collection (reusable page-builder blocks for the
**Slice** section). The installer offers one extra: the
[`letsdeploy/statamic-reviews`](https://github.com/letsdeploy-nl/statamic-reviews) addon, which fills a
`reviews` collection from Google for the **Reviews** section (it shows nothing without the addon).

Anything else (articles, team, vacancies, locations, testimonials) is yours to build. Give a collection's
blueprint the fields the card reads (`title`, `content`, `featured_image` or `icon`) and the
**Cards** section lists it; add a `route` and `import: page_builder` for detail pages. The business's
address, contact details and opening hours live on the Company global.

## How it is organised

Every component has its own folder, and its stylesheet, script and docs sit at the same path in
their own trees:

```
resources/
├── views/sections/hero/         the templates
├── css/sections/hero/hero.css   its stylesheet
├── js/sections/hero/hero.js     its script, if it needs one
├── docs/sections/hero/README.md its documentation
└── fieldsets/sections/hero.yaml its fields
```

Components are grouped as `core` (section wrapper, buttons, rich text), `components` (cards,
contact details, opening hours…), `shell` (header, footer) and `sections` (the page-builder blocks).

Templates use BEM class names only; the styling lives in the component's stylesheet, written with
Tailwind's `@apply` and the theme tokens.

## Documentation

Every component ships its own README in `resources/docs/`: usage, fields, files and gotchas. Good
places to start:

| Topic | Read |
| --- | --- |
| Tokens, rebranding, dark mode, multisite | [`theme`](export/resources/docs/theme/README.md) |
| The page builder | [`core/page_builder`](export/resources/docs/core/page_builder/README.md) |
| Section wrapper, variants and spacing | [`core/section`](export/resources/docs/core/section/README.md) |
| Header navigation and actions | [`shell/header`](export/resources/docs/shell/header/README.md) |
| Footer columns | [`shell/footer`](export/resources/docs/shell/footer/README.md) |
| Contact details, address and opening hours | [`components/contact`](export/resources/docs/components/contact/README.md) |
| Background patterns | [`core/pattern`](export/resources/docs/core/pattern/README.md) |

## Updating

Because your site owns the files, updates are never applied for you. To take a fix from a newer
version, copy the changed files from this repository's `export/` folder into your site and review the
result with `git diff`. Or re-run `php please starter-kit:install letsdeploy/statamic-basecamp` on a
branch and `git checkout` the files you want to keep.

Component stylesheets hold no values of their own, so they can always be replaced wholesale. For
`theme.css`, compare your copy with the one in this repository: added lines are new tokens to copy in.

## Contributing

```bash
composer install
vendor/bin/phpunit
composer pint
```

Everything a site receives lives in `export/`, at the path it gets in the site. Components have no
automated tests; check a change by installing the kit into a fresh Statamic site.
