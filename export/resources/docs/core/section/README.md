# Section

The shared wrapper around page-builder sections: a `<section>` with its colour variant, optional background pattern and anchor id, a centred content column and an optional section header. Most sections render inside it; full-bleed ones like the hero render their own `<section>`.

## Usage

```antlers
{{ partial src="core/section/section" }}
    …section body…
{{ /partial }}
```

Pass `content_width="narrow"` to cap the column at reading width (the content, form, quote and FAQ sections do):

```antlers
{{ partial src="core/section/section" content_width="narrow" }}…{{ /partial }}
```

## Files

- `resources/views/core/section/_section.antlers.html` — the `<section>`, `.section__inner` (max `1200px`, `px-gutter` side padding — the `--spacing-gutter` token), `.section__content`; renders `core/section_header/section_header` when `header_enabled` is on, then the slot.
- `resources/css/core/section/section.css` — block `.section` with `--variant-default`, `--variant-primary` (`primary` surface), `--variant-secondary` (`secondary` surface), and `__content--width-default` / `__content--width-narrow` (max `800px`).
- `resources/fieldsets/core/section_settings.yaml` — fieldset `core.section_settings`: a `settings` group with `variant` (`default` | `primary` | `secondary`, default `default`), `pattern` (imported from `core.pattern`) and, behind a `show_advanced` revealer, `section_id`.
- `resources/fieldsets/core/section_overrides.yaml` — fieldset `core.section_overrides`: an `overrides` group with a clearable `variant` and a clearable `pattern` button group (same options as `core.pattern`, inlined because it has no default: empty means use the slice's own pattern). Imported by the slice section so one placement can recolour a reused slice.

## Notes

- Variant precedence: `overrides:variant`, then `settings:variant`, then `default`. The variant modifier is always emitted.
- Pattern precedence: `overrides:pattern`, then `settings:pattern`. Independent of the variant, so a coloured slice recoloured to `default` needs its override pattern set to `none` to drop the motif.
- A chosen pattern adds `pattern pattern--{name}` to the `<section>`; nothing is added when it is empty or `none`.
- `section_id` becomes the `id` attribute, for anchor links.
- Spacing is rules-only, never a field. Each section owns the gap above it: plain sections get `mt-section`; `primary`/`secondary` bands get the gap plus inner padding, except as the first child or directly after a `.hero` or `.page-header`, where they hug it. Two bands in a row never show a strip of page background between them: the second drops its top margin. Bands of the same variant also join into one surface (the second drops its top padding too, so the gap between their contents equals one section gap); a different variant keeps its own padding, as the color change already separates them. A default section after a hero or page header puts the gap back, and the last default section gets a bottom margin. This only works because the page-builder loop renders sections as flat siblings.
- The motif follows the section's text colour, so it tints itself to the variant. See `core/pattern` for how it is painted and how to add a pattern.

## Uses

- `pattern` — the optional background motif.
- `section_header` — renders `core/section_header/section_header` for the header.
- `theme` — the `primary`/`secondary` surfaces, the `default` spacing, the `--spacing-gutter` side padding and `--color-ring-on-surface` (the focus ring on the `primary` band).
