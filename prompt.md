# Plan: migrate to copy-in (publish components into the host)

## Goal

Sites own their component files. The package only **installs** them. `composer update` never
changes how a site renders. Customising means editing a local file, the same for a human or an AI.

Accepted cost: upstream fixes (a11y, Statamic 6 churn) no longer flow to sites automatically.
Taking a fix means deliberately re-publishing one component (see "Updating").

## Principles

1. **No transforms at publish time.** Package paths mirror host paths 1:1, so a publish is just
   `copy(package/X, host/X)`. No ref rewriting, no templating, no YAML injection into component files.
2. **One folder per component** (Angular-style): its view(s), fieldset, CSS and JS sit together.
3. **No state.** The command doesn't track what is installed: no lockfile, no host-side manifest.
   Copy and stanza injection are idempotent, so re-running is always safe.
4. **Fill-missing by default.** Existing host files are never touched unless overwrite is confirmed
   (`--force`).
5. **One command, interactive by default.** `php please basecamp` replaces init, add, eject, list,
   install-blog and install-testimonials.

## Target layout: one folder per component, directly in `resources/views`

The package's `resources/views/` becomes the host's `resources/views/`, verbatim: one folder per
component, no `basecamp/` grouping level.
Laravel only treats template files as views, so the CSS, JS and YAML next to them are ignored by
the view finder:

```
resources/views/
├── hero/
│   ├── component.json            ← manifest, never published
│   ├── _hero.antlers.html
│   ├── hero.yaml                 ← the set fieldset
│   └── hero.css
├── faq/
│   ├── component.json
│   ├── _faq.antlers.html
│   ├── faq.yaml
│   └── faq.css
├── card/
│   ├── component.json
│   ├── _card.antlers.html
│   ├── body/_default.antlers.html
│   ├── body/_cover.antlers.html
│   ├── card.css
│   └── cover.css
├── header/
│   ├── component.json
│   ├── _header.antlers.html
│   ├── _sidenav.antlers.html
│   ├── header.css
│   ├── sidenav.css
│   └── sidenav.js
├── section/                      ← core
│   ├── component.json
│   ├── _section.antlers.html
│   ├── settings.yaml
│   ├── overrides.yaml
│   ├── section.css
│   └── pattern-mountain.css + mountain.min.svg
└── …
```

- **Folder name = component name = set handle, in snake_case** (`page_header/`, `faq_accordion/`).
  The builder loop dispatches by set `type`, so the folder must match it. The CLI accepts both
  `page-header` and `page_header`.
- **Site-built sections use the same pattern.** The builder loop dispatches `{type}/{type}`, so a
  host folder `pricing/` with `_pricing.antlers.html` + `pricing.yaml` (imported as
  `basecamp::pricing.pricing`) is a section like any Basecamp one, with no extra mechanism.
- **Component folders share `resources/views` with the site's own templates** (`layout`,
  `default`, `{collection}/show`). Component views all start with `_`, so Statamic's template
  picker hides them. Avoid component names that are likely collection handles.
- **Core is split into folders too** (`section`, `section_header`, `button`, `bard`, `icon_list`,
  `focus`, `tokens`, …), each with `"type": "core"`. "Core is always installed" means every
  `type: core` folder is included.
- **The relative `url()` in pattern CSS keeps working**: the SVG sits next to its CSS file.

### Refs: plain view paths; fieldsets keep one namespace

**Views need no namespace.** They're ordinary host views:

| Before                                              | After                                        |
|-----------------------------------------------------|----------------------------------------------|
| `{{ partial src="basecamp::components/section" }}`  | `{{ partial src="section/section" }}`          |
| `{{ partial src="basecamp::page_builder/{type}" }}` | `{{ partial src="{type}/{type}" }}`            |

**Fieldsets need one line.** Statamic reads fieldsets only from `resources/fieldsets/` plus
registered namespaces; there's no way to add a plain extra folder. So the package's
`ServiceProvider` registers:

```php
Fieldset::addNamespace('basecamp', resource_path('views'));
```

| Before                              | After                                              |
|-------------------------------------|----------------------------------------------------|
| `import: basecamp::sets.hero`       | `import: basecamp::hero.hero`                      |
| `import: basecamp::section_header`  | `import: basecamp::section_header.section_header`  |

The namespace now covers all of `resources/views`, so the name `basecamp::` is only a label. Any
`.yaml` under `resources/views` shows up as a fieldset in the CP; in practice that's only component
fieldsets.

That's a mechanical rewrite of 152 refs across 79 files. The host builder import stays
`import: page_builder`.

**CP gotcha:** editing a namespaced fieldset in the CP saves a copy to
`resources/fieldsets/vendor/basecamp/…`, which then shadows the file in the component folder. That's
Statamic behaviour (`FieldsetRepository::save`). Document it: edit component fieldsets in the folder,
not in the CP.

### Files outside the folder

Some files have to live at Statamic's own paths: blueprints, global sets, navigation, collections,
`layout`/`default`, svg icons. A component lists them in `component.json` `files` as host-relative
paths, and the package stores them at that same path under `stubs/`:
`stubs/resources/blueprints/globals/header.yaml` → `resources/blueprints/globals/header.yaml`.
Still a plain copy. This replaces the six publish tags.

## `component.json`

The folder *is* the file list, so `files` only lists what lives outside it:

```json
{
  "type": "section",
  "description": "Full-bleed hero with media, buttons and optional social proof.",
  "requires": ["social_proof"],
  "set": { "display": "Hero", "icon": "…", "instructions": "…" },
  "files": [],
  "notes": []
}
```

```json
{
  "type": "chrome",
  "description": "Sticky header with mega-menu dropdowns and mobile sidenav.",
  "requires": ["button"],
  "files": [
    "resources/blueprints/globals/header.yaml",
    "content/globals/header.yaml",
    "resources/blueprints/navigation/main_nav.yaml",
    "content/navigation/main_nav.yaml"
  ]
}
```

`registry.json` disappears. The registry is the glob `resources/views/*/component.json`.
`RegistryManifestTest` shrinks:
- every folder has a `component.json`
- every listed `files` entry exists under `stubs/`, and every `stubs/` file is claimed exactly once
- requires resolve and are acyclic
- every section folder has `{name}.yaml` and `_{name}.antlers.html`

## The command: `php please basecamp`

One command and one interactive screen, built on Laravel Prompts (already used by today's
`PicksComponents`).

```
php please basecamp                     # TTY: pick components (below)
php please basecamp hero cards          # scripted/CI: add these, no prompts
php please basecamp hero --force        # scripted: re-publish hero over the host copies
```

```
 ┌ Which components? (space to toggle) ──────────────┐
 │ Sections                                          │
 │ ◻ hero            Full-bleed hero …               │
 │ ◻ faq             Accordion of questions …        │
 │ Features                                          │
 │ ◻ blog            Dated article collection …      │
 └───────────────────────────────────────────────────┘
 ┌ Overwrite files that already exist? ─ No / Yes ┐
```

- **One multiselect of every component**, grouped by type with sections first. There is no
  "installed" state: picking a new component and re-publishing an old one are the same action.
  Core is always included and never shown.
- **One confirm: overwrite existing files?** The default is No, which fills in missing files only.
  Yes re-publishes them, then the command prints "review with `git diff`". `tokens.css` is never
  overwritten.
- Its `requires` are added automatically and listed in the output.
- No remove and no diff view: delete a component's folder by hand, and use git to see changes.

### Under the hood

1. Resolve `requires` transitively, plus every core folder.
2. Per component, copy its folder (minus `component.json`) and its `files` from `stubs/`. Fill in
   missing files only, or overwrite them when confirmed.
3. Inject section stanzas into `page_builder.yaml` through the YAML facade (today's `injectSet`,
   with the import now `basecamp::{name}.{name}`), skipping handles already there. This is the only
   structured file mutation.
4. Print the `@import` / `import` lines and the notes of the picked components.

The blog and testimonials components ship their collection YAML, blueprint and show template as
plain `files`. That removes both install commands and their `--handle` option (rename by hand if a
site needs to).

## CSS/JS: the host imports them itself

No generated or shipped entry file. The site adds its own lines to `site.css` / `site.js`:

```css
@import "../views/tokens/tokens.css";
@import "../views/section/section.css";
@import "../views/hero/hero.css";
```

- After publishing, the command **prints** the exact lines for the picked components (every `.css`
  and `.js` in their folders). It never writes them. A forgotten import otherwise just renders
  unstyled, without any error.
- **Every CSS file must be order-independent**, because the host picks the order. Fix the one real
  dependency today, nav variants before header/sidenav: give them the same BEM specificity and no
  overlapping properties, or fold the variants into the files that use them.
- `tokens.css` comes first; the printed output says so. The `@source` vendor line goes away:
  Tailwind's automatic source detection already scans `resources/`.

## What stays in the package (runtime)

- **`ServiceProvider`**: registers the `basecamp` fieldset namespace at
  `resource_path('views')`, the command and the `json_ld` tag. No view namespace. No publish tags, no
  `afterInstalled` hook, no blueprint namespace.
- **`src/Tags/JsonLd.php`**: real PHP, small and tested. Keep it in the package. Together with the
  fieldset namespace line it's the only runtime surface `composer update` can change, and that's
  acceptable.
- The `spatie/statamic-responsive-images` and `spatie/schema-org` dependencies, so the package stays
  in `require`, not `require-dev`.

## Updating a site

- Default: never. A site's look is frozen at install time.
- Taking fixes: pick the component again and confirm overwrite (or `php please basecamp hero
  --force`), then review `git diff`. Git is the merge tool, and updates are scoped per component.

## Tests

- `TestCase` adds the package's `resources/views` as a view location and points the `basecamp`
  fieldset namespace at the package's `resources/views/` instead of the host's. The rendering tests (`FooterRenderingTest`,
  `BlogRenderingTest`, `ReviewMasonryTest`, `JsonLdTagTest`) then run against the source unchanged.
- `InstallTest` is rewritten around the command's non-interactive form (the prompt UI stays
  untested, as today):
  - folders and `files` are copied, `component.json` isn't, requires are resolved and core is
    implicit
  - fill-missing keeps edits, and `--force` overwrites only that component (never `tokens.css`)
  - the stanza is idempotent
  - the printed import lines match the picked components' CSS/JS files
- Delete the eject, init, list and install-* tests.

## Migration steps (in order)

1. Create `resources/views/{name}/` per component and `git mv` each component's views, fieldsets,
   CSS and JS into it (driven by today's `registry.json` `files`). Split `core` into its sub-folders.
   Rewrite view refs to plain `{name}/…` paths and fieldset imports to `basecamp::{name}.{file}`. Point `TestCase` at the new folder and run the tests.
2. Write a `component.json` per folder from `registry.json`, then delete `registry.json`. Adapt
   `RegistryManifestTest`.
3. Move blueprints/globals/nav/svg/layout/default/collections under `stubs/` at their host paths and
   list them in the owning components' `files`. Delete the publish tags and the `afterInstalled` hook.
4. Make the CSS order-independent (nav variants vs header/sidenav). Delete `resources/css/index.css`
   and `resources/js/index.js`.
5. Write `php please basecamp`: first the apply logic (copy plus `injectSet` plus printed imports)
   as a plain class, then the Prompts multiselect on top. Delete init, eject, list, install-blog,
   install-testimonials and the related `Installer`/`Registry` code.
6. Rewrite `InstallTest`. Update README and CLAUDE.md (drop the hybrid rationale and the
   "don't re-propose copy-in" line).

## Decisions and open questions

- `tokens.css` is never force-overwritten: it is the brand.
- Should the layout/default templates live in core or a separate `starter` component, so an
  existing site can skip them? Lean towards `starter`.
- **First run on a fresh Statamic site.** The skeleton ships its own `layout.antlers.html`,
  `default.antlers.html` and pages blueprint, so "overwrite = No" keeps those and the page builder
  never appears. Default the overwrite prompt to Yes when `resources/views/tokens/tokens.css`
  doesn't exist yet (that's a file check, not install state). Keep today's warning when no
  blueprint imports `page_builder`.
- Is the fieldset handle `basecamp::hero.hero` too repetitive? The alternative is naming the file
  `set.yaml` in each section folder (`basecamp::hero.set`). That's shorter, but every editor tab
  then reads `set.yaml`. Lean towards `hero.yaml`.
