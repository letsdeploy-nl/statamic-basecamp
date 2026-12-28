---
name: add-section
description: Add a new page-builder section to Basecamp (view, fieldset, builder stanza, docs, translations). Use when asked to create a new section or block for the page builder.
---

# Add a page-builder section

1. Create `resources/views/sections/{handle}/` (snake_case) with `_{handle}.antlers.html` (wrap the body in
   `core/section/section` unless full-bleed like `hero`), `resources/fieldsets/sections/{handle}.yaml` (importing
   `basecamp::core.section_header` / `basecamp::core.section_settings` as appropriate), styled with inline utilities (plus
   `resources/js/sections/{handle}/{kebab-handle}.js` if it needs Alpine data). A full-bleed section puts
   `data-section="default|primary|secondary|header"` on its root to join the spacing rules.
2. Add its stanza (`display`, `icon`, `instructions`, `import: basecamp::sections.{handle}`) to the fitting
   group in `resources/fieldsets/page_builder.yaml`, and its factory to `resources/js/basecamp.js` (its stylesheet, if it
   really needs one, to `resources/css/basecamp.css`).
3. Drive every variant from a fieldset key through a data attribute; write copy as
   `{{ trans }}` keys and links as `{{ href }}`.
4. Write its `.claude/docs/sections/{handle}/README.md` (what it is, Usage, Fields, Files, Notes, Uses) — no inline comments.
5. Add its Dutch strings to `lang/nl.json`, then check it renders in a site (the `verify-in-site` skill).

Follow the styling rules and conventions in `.claude/rules/components.md`. To check the result, use the
`verify-in-site` skill.
