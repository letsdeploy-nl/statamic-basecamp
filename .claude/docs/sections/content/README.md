# Content

A free-form rich text block for long-form content, rendered in a narrow reading column.

## Usage

It ships in the page builder as the `content` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `content` — the shared core Bard field (`basecamp::core.content`) with its custom sets (buttons, icon list, opening hours, video, badges, plus text).

Plus the shared section header and section settings.

## Files

- `resources/views/sections/content/_content.antlers.html` — wraps the body in `core/section/section` with `content_width="narrow"` and renders the `core/bard/bard` loop inside a `rich-text` wrapper; without content (a header-only call-to-action block) the wrapper is left out.
- `resources/fieldsets/sections/content.yaml` — the set fieldset (`import: basecamp::sections.content`).

## Notes

- No CSS of its own: layout comes from the section wrapper (`content_width="narrow"`) and typography from the `.rich-text` rules (`resources/css/core/bard/bard.css`).
