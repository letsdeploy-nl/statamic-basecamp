# Embed

Drops raw HTML or third-party embed code (videos, maps, widgets) into the page inside the standard section wrapper.

## Usage

It ships in the page builder as the `embed` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `code` — code field; its value is output as-is.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/embed/_embed.antlers.html` — wraps `{{ code }}` in `core/section/section`.
- `resources/fieldsets/sections/embed.yaml` — the set fieldset (`import: sections.embed`).

## Notes

- The code is not escaped or sanitized: whatever an editor pastes (including `<script>`) ends up in the page.
- No CSS of its own; the embed is full content width.
