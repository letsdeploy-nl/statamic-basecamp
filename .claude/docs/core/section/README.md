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

- `resources/views/core/section/_section.antlers.html` — the `<section>` with `data-section="{variant}"` and its surface utilities (`data-[section=primary]:bg-primary …`, `data-[section=secondary]:bg-secondary …`; the variant is held in `section_variant`, never `variant`, because a variable set here is visible to everything in the slot and a button without its own variant would pick it up; the `primary` band also carries `data-surface="primary"`, where `core/surface` re-points the button and the focus ring), the inner wrapper (`max-w-wide`, `px-gutter` side padding — the `--spacing-gutter` token) and the content column (`data-width="default|narrow"` from `content_width`; `narrow` is `max-w-content`); renders `core/section_header/section_header` when `header_enabled` is on, then the slot.
- `resources/css/core/section/section.css` — only the vertical spacing between sections, keyed on the `data-section` attribute (`default` | `primary` | `secondary` on this wrapper, `header` on the hero and page header). It stays a stylesheet because the gap depends on the *preceding sibling*, which a utility on the element can't express. Everything else is inline in the view.
- `resources/fieldsets/core/section_settings.yaml` — fieldset `basecamp::core.section_settings`: a `settings` group with `variant` (`default` | `primary` | `secondary`, default `default`), `pattern` (imported from `basecamp::core.pattern`) and, behind a `show_advanced` revealer, `section_id`.
- `resources/fieldsets/core/section_overrides.yaml` — fieldset `basecamp::core.section_overrides`: an `overrides` group with a clearable `variant` and a clearable `pattern` button group (same options as `basecamp::core.pattern`, inlined because it has no default: empty means use the slice's own pattern). Imported by the slice section so one placement can recolour a reused slice.

## Notes

- The section header renders only when it has a title, an intro or buttons. `header_enabled` defaults to on, so a section without header content would otherwise get an empty element and, through the wrapper's `space-y-9`, extra space above its body.

- Variant precedence: `overrides:variant`, then `settings:variant`, then `default`. `data-section` is always emitted.
- Pattern precedence: `overrides:pattern`, then `settings:pattern`. Independent of the variant, so a coloured slice recoloured to `default` needs its override pattern set to `none` to drop the motif.
- A chosen pattern adds `pattern pattern--{name}` to the `<section>`; nothing is added when it is empty or `none`.
- `section_id` becomes the `id` attribute, for anchor links.
- Spacing is rules-only, never a field. Each section owns the gap above it: plain sections get `mt-section`; `primary`/`secondary` bands get the gap plus inner padding, except as the first child or directly after a `data-section="header"` block (the hero or page header), where they hug it. Two bands in a row never show a strip of page background between them: the second drops its top margin. Bands of the same variant also join into one surface (the second drops its top padding too, so the gap between their contents equals one section gap); a different variant keeps its own padding, as the color change already separates them. A default section after a hero or page header puts the gap back, and the last default section gets a bottom margin. This only works because the page-builder loop renders sections as flat siblings.
- `section.css` is not in a cascade layer, so its margins and paddings win over any utility: don't put `mt-*`, `pt-*` or `pb-*` on an element that carries `data-section`. A full-bleed section a site builds itself joins the spacing rules by putting `data-section="default|primary|secondary|header"` on its root.
- The motif follows the section's text colour, so it tints itself to the variant. See `core/pattern` for how it is painted and how to add a pattern.
- The width resolves `settings:content_width ?? content_width ?? 'default'`: the editor's choice in the section settings ("Content width": Wide or Narrow, empty by default), then the section's own `content_width` param, then full width. `wide` and `default` are both the full `max-w-wide` column.

## Uses

- `pattern` — the optional background motif.
- `section_header` — renders `core/section_header/section_header` for the header.
- `theme` — the `primary`/`secondary` surfaces, the `default` spacing, the `--spacing-gutter` side padding and `--color-ring-on-surface` (the focus ring on the `primary` band).
