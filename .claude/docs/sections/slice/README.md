# Slice

Reuses a "slice": an entry in the `slices` collection holding its own page builder, rendered in place, with an optional per-placement variant override.

## Usage

It ships in the page builder as the `slice` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). The `slices` collection and its blueprint always ship with the addon. Build a slice once in the CP, then pick it on any page.

## Fields

- `slice` — one entry from the `slices` collection.
- `overrides` — the shared section overrides (`basecamp::core.section_overrides`): a clearable `variant` (`default`, `primary`, `secondary`); empty keeps each section's own setting.

No section header or section settings of its own.

## Files

- `resources/views/sections/slice/_slice.antlers.html` — loops the slice entry's `page_builder` and dispatches each set to `sections/{type}/{type}`, like the main builder loop.
- `resources/fieldsets/sections/slice.yaml` — the set fieldset (`import: basecamp::sections.slice`).
- `stubs/site/resources/blueprints/collections/slices/slice.yaml` — the slice blueprint: a required `title` plus `import: basecamp::page_builder`.
- `stubs/site/content/collections/slices.yaml` — the collection (no route, no revisions).

## Notes

- The override wins over each inner section's own `settings:variant` because `core/section/section` resolves `overrides:variant ?? settings:variant ?? 'default'`. Full-bleed sections (`hero`, `page_header`) ignore it.
- The slice adds no wrapper: its sections render as flat siblings of the page's other sections, so the space-before spacing rules keep working.
- The slice blueprint imports the full page builder, `slice` set included, so a slice can pick another slice; nothing prevents a slice from referencing itself.
- There is no CSS or JS of its own.
