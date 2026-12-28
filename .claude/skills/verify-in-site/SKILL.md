---
name: verify-in-site
description: Check a Basecamp change in a real Statamic site (install or refresh the addon, build, fetch pages). Use after changing views, fieldsets, styles, scripts or the provider, or when asked to test the addon in a site.
---

# Verify a change in a site

Components have no automated tests. A change counts as checked when a site that uses the addon builds
and renders it.

## Use the existing test site when there is one

A sibling folder `../basecamp-site` is a Statamic site with this repository as a symlinked Composer
`path` repository. Edits here show up there at once.

1. `npm run build` in the site (CSS and JS changes need it; view and fieldset changes don't).
2. `php please stache:clear` in the site if content files or trees changed.
3. Start `php artisan serve` on a free port, fetch the pages that use the component with `curl`, and
   check the status code and the rendered HTML. Stop the server you started.
4. For interaction (menus, carousels, toggles), say that it needs a look in the browser; HTML alone
   doesn't prove it.

## Set one up from scratch

1. `composer create-project statamic/statamic {dir}` next to this repository, then commit it so
   later changes are visible in `git status`.
2. `composer config repositories.basecamp path ../statamic-basecamp` and
   `composer require letsdeploy/statamic-basecamp:@dev`.
3. Follow the Installation steps in `README.md` (remove the scaffold views, publish
   `--tag=basecamp-site`, npm packages, `site.css`, `site.js`).
4. The path repository is a symlink, so add `resolve: { preserveSymlinks: true }` to the site's Vite
   config, or the build can't find the addon's npm imports.
5. `npm run build`.

## What to check for a new mechanism

When the change touches how a site overrides things, test one of each in the site: a view at the same
path, a fieldset in `resources/fieldsets/vendor/basecamp/`, a token in the site's `theme.css`. Remove
the test overrides afterwards.

Always run `vendor/bin/phpunit` here too.
