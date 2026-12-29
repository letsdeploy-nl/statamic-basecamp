# Surface

What changes for everything placed on a coloured surface: which button, focus ring and status colour it gets. One stylesheet and one attribute; no markup of its own.

## Usage

A block that paints its own background names itself with `data-surface`:

```antlers
<section data-surface="primary" class="bg-primary text-primary-foreground">
    …
</section>
```

Everything inside reads the same tokens as anywhere else (`bg-button`, `var(--color-ring)`); the surface decides what those tokens mean there. A button, a card or a site's own markup needs no variant for it.

| `data-surface` | Set by | Re-points |
| --- | --- | --- |
| `primary` | `core/section` when the variant is `primary` | the button (`--color-button-on-primary`, `-foreground`, `-hover`), rich-text links (`--color-link-on-primary`, `currentColor` by default) and the focus ring |
| `page-header` | `sections/page_header` | the button (`--color-button-on-page-header`, `-foreground`, `-hover`) and rich-text links (`--color-link-on-page-header`, the normal link by default) |
| `footer` | `shell/footer` (both footers) | the focus ring |
| `overlay` | the hero's overlay variant, the cover card body | the focus ring; `--color-success` becomes `currentColor` |

## Files

- `resources/css/core/surface/surface.css` — one rule per surface, each pointing a token at another token. Imported by `resources/css/basecamp.css`.
- `resources/css/theme.css` — the values: `--color-button-on-primary` and `--color-button-on-page-header` (each with `-foreground` and a derived `-hover`), `--color-link-on-primary`, `--color-link-on-page-header`, `--color-ring-on-surface`.

## Notes

- **Why it exists.** A brand whose button colour equals its primary colour would get an invisible button on the primary band. The site sets `--color-button-on-primary` (and its foreground) in its `theme.css`; nothing else changes. The defaults are the normal button, so a site that sets nothing sees no difference.
- **The button doesn't know where it is.** CSS variables inherit, so the surface sets `--color-button` on itself and every button inside picks it up, however deep.
- **Hover has its own token per surface.** `--color-button-hover` is computed on `:root` from `--color-button`, so it would not follow a surface's button colour; `--color-button-on-primary-hover` is derived from the surface's own pair in `theme.css` and follows a site's values.
- **No value lives here.** Every declaration is `var(--other-token)` or `currentColor`; colours stay in `theme.css`. Views carry no `[--color-…]` classes: a re-point belongs in this file.
- **A new surface**: add the attribute value to the block's root, a rule here, its tokens to `theme.css` and a row to the table above.
- The page header has its own button tokens, separate from the primary band's: by default it is a light tint where the normal button is right, while a site may colour it like its primary band.

## Uses

- `theme` — the tokens it points at.
