# Content

A free-form rich text block for long-form content, rendered in a narrow reading column.

## Usage

It ships in the page builder as the `content` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `content` — the shared core Bard field (`core.content`) with its custom sets (buttons, icon list, opening hours, video, badges, plus text).

Plus the shared section header and section settings.

## Files

- `resources/views/sections/content/_content.antlers.html` — wraps the body in `core/section/section` with `content_width="narrow"` and renders the `core/bard/bard` loop inside `.rich-text`; without content (a header-only call-to-action block) the `.rich-text` wrapper is left out.
- `resources/fieldsets/sections/content.yaml` — the set fieldset (`import: sections.content`).

## Notes

- No CSS of its own: layout comes from the section wrapper (`section__content--width-narrow`) and typography from `.rich-text` (`resources/css/core/bard/bard.css`).
