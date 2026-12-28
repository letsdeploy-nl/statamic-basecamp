# Embed

Drops raw HTML or third-party embed code (videos, maps, widgets) into the page inside the standard section wrapper.

## Usage

It ships in the page builder as the `embed` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `code` — code field; its value is output as-is.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/embed/_embed.antlers.html` — wraps `{{ code }}` in `core/section/section`.
- `resources/fieldsets/sections/embed.yaml` — the set fieldset (`import: basecamp::sections.embed`).

## Notes

- The code is not escaped or sanitized: whatever an editor pastes (including `<script>`) ends up in the page.
- No CSS of its own; the embed is full content width.
