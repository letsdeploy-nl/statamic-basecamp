# Call to action

A band with only a section header: a title, a short text and buttons that send the visitor to the next step.

## Usage

It ships in the page builder as the `cta` set (group *Actions*); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

The shared section header (variant, heading level, title, intro, buttons) and section settings. It has no fields of its own.

## Files

- `resources/views/sections/cta/_cta.antlers.html` — the section wrapper with an empty body; the header is the whole section.
- `resources/fieldsets/sections/cta.yaml` — the set fieldset (`import: basecamp::sections.cta`).

## Notes

- It reads best as a coloured band: pick the `primary` or `secondary` variant in the settings, and the `center` header variant for a centred block.
- With the header switched off the section renders an empty band; there is nothing else to show.
- It exists so editors don't have to add a Content section and leave its content empty.

## Uses

- `core/section` (the wrapper), which renders `core/section_header`.
