# Section header

The title block at the top of a section: a heading, an optional rich-text intro and a row of buttons, in one of three layouts. It renders inside `core/section/section` when the editor leaves the header enabled.

## Usage

`core/section/section` renders it for you, with the `header` group in scope:

```antlers
{{ header }}
    {{ partial src="core/section_header/variants/{variant}" /}}
{{ /header }}
```

A section opts in by importing `core.section_header` into its set fieldset.

## Files

- `resources/views/core/section_header/variants/_left.antlers.html` — left-aligned, stacked.
- `resources/views/core/section_header/variants/_narrow.antlers.html` — a centred column, max `800px` wide, with the text left-aligned.
- `resources/views/core/section_header/variants/_split.antlers.html` — two columns from `md` (`2fr` / `3fr`): title and actions on the left, intro on the right.
- `resources/css/core/section_header/section-header.css` — block `.section-header` (`__title`, `__content`, `__actions`) with `--variant-left`, `--variant-narrow`, `--variant-split`.
- `resources/fieldsets/core/section_header.yaml` — fieldset `core.section_header`: `header_enabled` toggle (default on) and a `header` group with `variant` (`left` default, `narrow`, `split`), `heading` (`h1`–`h6`, default `h2`), an optional `title`, plus the intro and buttons imports.
- `resources/fieldsets/core/intro.yaml` — fieldset `core.intro`: an `intro` Bard (bold, italic, lists, quote, link; Antlers allowed) with one `icon_list` set.

## Notes

- The three variants have identical markup; only the modifier class differs, so layout lives entirely in the CSS.
- The heading level is the editor's `heading` choice (default `h2`). Pick `h1` only on a page without a hero or page header, since those already render the page's `<h1>`. The level only sets the tag: the title is always styled `text-h2`.
- The title, intro and `.section-header__actions` are each only rendered when filled, so a header can be just an intro and/or buttons and never leaves an empty wrapper (or its flex gap) behind. To drop the header entirely, switch off `header_enabled`.
- The intro is a `.prose` block and loops its sets through the Bard set partials, so text and icon lists render the same as in body content.

## Uses

- `bard` — `core/bard/sets/{type}` for the intro.
- `button` — `core/button/buttons` for the actions and the `core.buttons` fieldset.
