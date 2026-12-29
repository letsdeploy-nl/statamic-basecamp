# CLAUDE.md

Guidance for Claude Code when working in this repository.

## What this is

`letsdeploy/statamic-basecamp` is a **Statamic v6 addon**: a page builder, a library of Antlers
components and the CSS to match. A site installs it with `composer require` and it stays installed.

- **The addon owns the code; the site owns its brand, content and overrides.** `composer update`
  changes how a site renders, so release with semver and say what changed.
- **Every site using Basecamp is the owner's own.** Breaking changes need no migration tooling or
  compatibility layer; say what breaks.
- **A site overrides with a plain file**: a view at the same path under its `resources/views`; a
  fieldset in `resources/fieldsets/vendor/basecamp/…`; a globals or navigation blueprint at its normal
  path; a token in its own `@theme`; a script by registering `Alpine.data` again; a translation in its
  `lang/nl.json`.
- **The addon is the website, not its content types.** It ships no collections besides `slices`,
  `business_profiles` (how customers reach the business: every site has at least one), `team` (the
  people shown on the site) and the optional
  articles (`--tag=basecamp-articles`: an `articles` collection on the addon's `articles/show`), and
  no demo content. A site builds its own collections from the entry blocks (see `AGENTS.md`).

## Where things are

```
src/ServiceProvider.php        # view fallback, JSON translations, blueprint fallbacks, publish tags, icons set, has_reviews, business_profile
src/Tags/                      # the href, json_ld, static_map and reading_time tags
config/basecamp.php            # the Mapbox token and style for the Map section, from .env
resources/views/{group}/{name}/   # one folder per component; group = core|components|shell|sections
resources/views/layout.antlers.html, minimal.antlers.html (the landing-page layout), default.antlers.html, errors/404.antlers.html
resources/fieldsets/{group}/   # fieldsets, namespace basecamp:: (basecamp::sections.hero)
resources/fieldsets/entry/     # blocks a site attaches to a collection: entry.card, entry.settings, entry.article, entry.business_profile, entry.team_member
resources/fieldsets/page_builder.yaml   # every section's stanza (basecamp::page_builder)
resources/blueprints/globals|navigation/   # fallback blueprints
resources/css/basecamp.css     # the CSS entry a site imports (theme.css + seven stylesheets + @source)
resources/css/theme.css        # every token's default
resources/js/basecamp.js       # the JS entry: an Alpine plugin registering every factory
lang/nl.json                   # Dutch, for the front end and the control panel
stubs/site/                    # published with vendor:publish --tag=basecamp-site
stubs/articles/                # the optional articles, --tag=basecamp-articles
resources/views/articles/show.antlers.html   # the article page
tests/                         # the tags and the addon's wiring
```

## Where the knowledge is

- **`.claude/docs/README.md`**: how the parts fit together (page builder, section wrapper and spacing,
  patterns, fieldsets, tokens, the contracts between components). Read it before a change that
  crosses components.
- **`.claude/docs/{group}/{name}/README.md`**: one per component (usage, fields, files, notes, uses).
  Read it before editing that component; update it after.
- **`.claude/rules/components.md`**: the styling rules and conventions. It loads by itself when you
  touch views, fieldsets, styles, scripts, stubs or translations.
- **Skills**: `add-section` (a new page-builder section) and `verify-in-site` (check a change in a
  real site).
- **`AGENTS.md`**: the guide for Claude working in a site that uses the addon. Keep it in step when
  the override mechanisms, the entry blocks or the install steps change.
- **`README.md`**: installation and the override table, for people.

## Commands

```bash
composer install
vendor/bin/phpunit                       # Orchestra Testbench + Statamic AddonTestCase
vendor/bin/phpunit --filter test_faq     # a single test
composer pint                            # code style
```

- There is **no JS/CSS build step** here; the site's Tailwind v4/Vite compiles the views' utilities
  and the stylesheets. Components have no automated tests: use the `verify-in-site` skill.
- On PHP 8.6 the first unit test of a run errors on a Laravel session-handler deprecation. That is
  the framework, not the addon.
- `composer.json` sets `minimum-stability: dev` to track Statamic 6; expect upstream churn.

## How the addon plugs into a site

- **Views resolve by plain path, no namespace.** The provider calls `View::addLocation()` with
  `resources/views`, searched after the site's. Partial calls stay `{{ partial src="sections/hero/hero" }}`.
  A fresh Statamic site must delete its scaffold `layout`, `default` and `errors/404` views or they
  shadow the addon's.
- **Fieldsets** are registered by Statamic under the `basecamp` namespace (`$fieldsetNamespace`).
- **Globals and navigation blueprints** are registered with `Blueprint::setFallback()`: used when the
  site has no file at that path.
- **Collection blueprints are published**, not registered: Statamic lists a collection's blueprints
  from the site's folder, and `Blueprint::addNamespace('collections.pages', …)` throws in Statamic 6.
- **Content is published** (`stubs/site`: global sets, nav definitions, the `slices`,
  `business_profiles` and `team` collections, the page, slice, business-profile and team-member blueprints) with Laravel's `publishes()`. Existing files are skipped unless `--force`.
- **Entries**: `basecamp.css` and `basecamp.js`. Add a line there when you add a component stylesheet
  or script. Component JS never imports `alpinejs`; the site owns the one Alpine instance.
- **Reviews** come from the optional `letsdeploy/statamic-reviews` addon (the `reviews` collection and
  the Review global). The section checks `has_reviews`; the review summary renders nothing without it.
- **Business details**: there is no Company global. Address, contact details and opening hours are
  entries of the `business_profiles` collection (one or several, same views); the provider puts
  `has_business_profiles` and `business_profile` (the one being viewed, else the first in order) on the
  cascade. Logos, about text, socials, badges and selling points are the Brand global; KVK, VAT number
  and registration date the Legal global (which also stores an IBAN and a registered address that no
  view prints). See `.claude/docs/components/business_profile/README.md`.
- **People** are entries of the `team` collection, never users: the article `author`, the Form
  section's `receiver` and a business profile's `team` are `entries` fields on it. Users are only for
  logging in. See `.claude/docs/components/team/README.md`.
- **A shop** comes from the optional `duncanmcclean/statamic-cargo` addon. Basecamp ships only the Product
  section and its buy box, behind `has_shop`; the cart, checkout, mails and invoices stay in the site.
- **SEO Pro is required** (`statamic/seo-pro` in `composer.json`): the head prints `{{ seo_pro:meta }}`
  and no title, canonical or Open Graph tag of its own.
- **Two slots a site fills without overriding**: `shell/head/_site` (favicons, analytics, other addons'
  loaders) and `shell/header/_site` (an item of its own in the header). Both are empty here.
- Keep runtime PHP to documented Statamic and Laravel APIs.

## Rules that apply everywhere

- No hardcoded copy: `{{ trans key="English source" }}`, with the Dutch in `lang/nl.json`.
- Every link goes through `{{ href }}`; JSON-LD is built in `src/Tags/JsonLd.php`, never in Antlers.
- Styling is Tailwind utilities in the views; variants and state are data attributes; no value is
  declared outside `resources/css/theme.css`.
- No inline comments in component files; explanations go in the component's README.
- Every non-pair partial call is self-closing (`/}}`).
- No icon files in the addon: templates use inline `<svg>`; icon fields pick from the `icons` set, the
  site's own `resources/icons` (Font Awesome Pro is licensed per site and never ships here).
- Fieldsets are imported by namespaced handle (`import: basecamp::core.button`).
