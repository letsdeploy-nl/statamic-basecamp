# Focus

The site-wide keyboard focus ring. One stylesheet, no markup; it applies to every page.

## Usage

Imported by the addon's `resources/css/basecamp.css`; nothing to render.

## Files

- `resources/css/core/focus/focus.css` — a `:focus-visible` outline (`2px solid var(--color-ring)`, offset `2px`) on `a`, `button`, `summary` and any element with a `tabindex` other than `-1`.

## Notes

- It is the one source of truth for the focus ring on interactive elements. Using `:focus-visible` means the ring shows for keyboard and assistive-tech users but not on a mouse click.
- Retune it site-wide with the `--color-ring` token in `resources/css/theme.css`. On coloured surfaces (the `primary` section band, the footer, the hero overlay, cover cards) the brand ring would vanish, so those blocks carry a `data-surface` attribute and `core/surface` points `--color-ring` at `--color-ring-on-surface` there — `currentColor` by default, the surface's own text colour, which always contrasts.
- Form fields keep their own ring (see the `form` section), drawn in the same `ring` token.
- In modern browsers the outline follows the element's border radius, so rounded controls get a rounded ring.

## Uses

- `theme` — the `--color-ring` and `--color-ring-on-surface` colors.
