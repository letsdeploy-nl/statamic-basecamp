# Pattern

A decorative brand motif painted behind a block's content. It isn't a wrapper. A block that offers a pattern adds the `pattern` field and puts the `pattern pattern--{name}` classes on its own element, next to its utilities. These two classes are the one place a template still carries a class from a stylesheet: the motif is a masked `::before` with a bundled SVG, which can't be written inline. The section wrapper and the page header use it.

## Usage

Import the field into the block's fieldset:

```yaml
- import: basecamp::core.pattern
```

Add the classes only when a pattern is chosen:

```antlers
<section class="…{{ if pattern && pattern != 'none' }} pattern pattern--{{ pattern }}{{ /if }}">
```

## Fields

- `pattern` — a button group: `none` (default) or `mountain`. Empty (older content) also means no pattern.

## Files

- `resources/css/core/pattern/pattern.css` — `.pattern` (`relative isolate`, paints `::before`) and one `.pattern--{name}` rule per motif, setting `--motif` (the SVG) and `--motif-size` (the tile size, `24rem` for mountain).
- `resources/css/core/pattern/patterns/mountain.min.svg` — the mountain motif.
- `resources/fieldsets/core/pattern.yaml` — fieldset `basecamp::core.pattern`: the `pattern` button group.

## Notes

- Always emit `.pattern` together with a `.pattern--{name}` class. Without one `--motif` is unset, the mask falls away, and `::before` fills the whole block with the 8% tint.
- The motif is a CSS `mask` on `::before`, filled with `currentColor` at `opacity: var(--pattern-opacity)` (`0.08`, set in `resources/css/theme.css`), tiled from the top left, behind the content (`z-index: -1` inside the `isolate` stacking context). It follows the block's text colour and dark mode with no per-variant rules.
- Templates add the classes only when the value is set and not `none`, so both the `None` button and an empty value render nothing.
- The SVG is referenced with a relative `url('./patterns/{name}.min.svg')` so Vite bundles it as a hashed asset. Keep it relative: an absolute path resolves against the stylesheet's origin, which under `vite dev` is the Vite server, and the mask 404s silently.
- To add a pattern: drop a `{name}.min.svg` in `resources/css/core/pattern/patterns/` (optimise with `bunx svgo --multipass -p 1 -i {name}.svg -o {name}.min.svg`), add a `.pattern--{name}` rule setting `--motif` and `--motif-size` to `pattern.css`, and add a `{name}` option to `basecamp::core.pattern`. Every block that uses patterns gets it.

## Uses

Nothing.
