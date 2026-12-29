# Basecamp in this site

This site uses the `letsdeploy/statamic-basecamp` addon for its page builder, components, header,
footer and base styles. The addon's code lives in `vendor/letsdeploy/statamic-basecamp/` and is never
edited there: `composer update` replaces it.

## Changing something the addon renders

Put a file in the site; it replaces the addon's. Copy the addon's file as the starting point, and
override as little as needed, because an overridden file no longer follows updates.

- **A view**: the same path under `resources/views/`, e.g.
  `resources/views/sections/hero/_hero.antlers.html`.
- **A fieldset**: `resources/fieldsets/vendor/basecamp/…`, e.g.
  `resources/fieldsets/vendor/basecamp/sections/hero.yaml`.
- **The page builder** (hide, add or regroup sections):
  `resources/fieldsets/vendor/basecamp/page_builder.yaml`.
- **A globals or navigation blueprint**: its normal path, e.g. `resources/blueprints/globals/brand.yaml`.
- **A token** (color, radius, font, width): `resources/css/theme.css`, inside `@theme { … }`.
- **Tags in the `<head>`** (favicons, analytics, another addon's loader): `resources/views/shell/head/_site.antlers.html`. Don't copy the layout for this.
- **An item of your own in the header** (a cart icon, a language switch): `resources/views/shell/header/_site.antlers.html`. Like the head file it is empty in the addon, so filling it is not an override.
- **A landing-page collection** (logo-only header, short footer with the policy links from the Footer global): `layout: minimal` in the collection's yaml.
- **A script**: `Alpine.data('name', factory)` after `Alpine.plugin(basecamp)` in `resources/js/site.js`.
- **A translation**: `lang/nl.json`.
- **The icons editors pick from**: the SVG files in `resources/icons` (the `icons` set every icon field uses).

Check whether an override already exists before assuming the addon's version is what renders.

## Building a collection

Give each block its own section in the collection's blueprint, in the order wanted:

```yaml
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

- `basecamp::page_builder`: the entry gets a detail page built from sections (the collection needs a
  `route`; the addon's `default` template renders the builder).
- `basecamp::entry.card`: image, icon, excerpt and a detail line. The Cards section then lists the
  collection (Source → Collection); no views are needed.
- `basecamp::entry.settings`: the "hide floating button" toggle.
- `basecamp::entry.article`: a rich-text body and an author (a team member), for a collection whose `template` is
  `articles/show` (the addon's article page). `php artisan vendor:publish --tag=basecamp-articles`
  creates such a collection and the Articles global.

## Adding a section of the site's own

1. `resources/views/sections/{handle}/_{handle}.antlers.html`, its body wrapped in
   `{{ partial src="core/section/section" }}…{{ /partial }}`.
2. `resources/fieldsets/sections/{handle}.yaml`.
3. A stanza in the site's copy of the page builder that imports `sections.{handle}` (no namespace:
   it is the site's fieldset).

Style it with Tailwind utilities built on the theme tokens (`bg-primary`, `rounded-media`), write
copy as `{{ trans key="…" }}` and links as `{{ href }}`.

## Where the details are

- `vendor/letsdeploy/statamic-basecamp/.claude/docs/README.md`: how the parts fit together.
- `vendor/letsdeploy/statamic-basecamp/.claude/docs/{group}/{name}/README.md`: one per component
  (`core`, `components`, `shell`, `sections`), with its fields, files and gotchas. Read the
  component's README before overriding its view or fieldset.
- `vendor/letsdeploy/statamic-basecamp/.claude/docs/theme/README.md`: every token.
- `vendor/letsdeploy/statamic-basecamp/README.md`: installation and updating.

Business details live in three places. How customers reach the business (address, contact details,
opening hours) is the `business_profiles` collection: one entry per place, at least one, and the first
in the list is the main one. Logos, the about text, socials, badges and selling points are on the Brand
global; KVK, VAT number and registration date on the Legal global, which also stores an IBAN and a
registered address for documents such as invoices (no view prints them). There is no Company global. In a view
read `business_profile:contact:phone` for the main profile, or loop `{{ collection:business_profiles }}`;
in an email or PDF use the collection tag. See
`vendor/letsdeploy/statamic-basecamp/.claude/docs/components/business_profile/README.md`. The header
and footer are filled from the Header and Footer globals and the `main_nav` / `footer_nav` navigations.

People shown on the site are entries of the `team` collection (name, role, photo, short text), never
users: an article's author, a form's receiver and a business profile's team are picked from it, and a
Cards section lists it. Users are only for logging in. See
`vendor/letsdeploy/statamic-basecamp/.claude/docs/components/team/README.md`.
