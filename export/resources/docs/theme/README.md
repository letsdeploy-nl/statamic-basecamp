# Theme

The site's design tokens: brand colour ramp, semantic colours (light and dark), component surfaces, type scale, content widths, section spacing, radii and animation speed. Every component's CSS is built on them.

They all live in one file, `resources/css/theme.css`, the site's brand. It is a single Tailwind `@theme` block, so every token is both a CSS variable and a utility (`--color-footer` → `bg-footer`, `--radius-media` → `rounded-media`). No other stylesheet sets a value: rebranding never touches a component file.

## Usage

`resources/css/basecamp.css` imports `theme.css` first. Tailwind emits only the tokens something uses (a utility or a `var()`), and follows references, so unused ramp stops cost nothing. There is no JavaScript.

## Files

- `resources/css/theme.css`:
  - `@theme`, grouped under short headings:
    - **Brand ramp** — `--color-brand-50` … `--color-brand-950` (OKLCH).
    - **Colors** — the semantic set, each surface with a `-foreground`: `background`, `card`, `popover`, `muted`, `secondary`, `primary`, `accent`, plus `border`, `ring`, `ring-on-surface`, `overlay` (+ `-foreground`), `destructive`, `success`, `warning`, `info` (notices), `rating` (stars), `verified` (badge). All `--color-*`.
    - **Components** — `--color-link`, `--color-button(-foreground)`, `--color-header(-foreground)` + `--header-logo-height`, `--color-page-header(-foreground)`, `--color-footer(-foreground)` + `--footer-logo-height`, `--color-whatsapp(-foreground)`, `--pattern-opacity`.
    - **Typography** — `--font-sans` (`Barlow`), `--font-quote` (system serif), text sizes `display`, `h1`–`h4`, `lead`.
    - **Layout and shape** — `--container-narrow` (600px), `--container-content` (800px), `--container-wide` (1200px), `--container-page` (1400px) as `max-w-narrow` … `max-w-page`; `--spacing-section` (the gap between sections); `--radius-media` (`0.75rem`, images, videos, cards, the form wrapper) and `--radius-review` (`1rem`, review and testimonial cards).
    - **Motion** — `--animate-full-tl` / `--animate-full-tr`, the logos marquee (its keyframes live in `logos.css`).
  - a plain `:root` rule: `color-scheme: light dark` and the logo switches `--header-scheme` / `--footer-scheme` (`light`), flipped to `dark` in an `@media (prefers-color-scheme: dark)` rule. They sit outside `@theme` because they are read by a style query, not a utility, and Tailwind can't put a media query inside `@theme`.

Breakpoints are Tailwind's defaults (`sm` … `2xl`).

## Rebranding

Edit `theme.css`; it is this site's file.

- Full reskin: change the brand ramp. `primary`, `accent` and `ring` derive from it, and the footer from `primary`.
- Surface tweaks: change the semantic or component colours — a colour that should differ in dark mode becomes `light-dark(<light>, <dark>)`. When you recolor `--color-header` or `--color-footer`, set its `--*-scheme` to match the surface's lightness (it picks the logo).
- `--radius-media` reshapes images, videos, cards and the form wrapper at once. The hero image keeps its own radius.
- `--color-overlay` / `--color-overlay-foreground` are the hero overlay and the cover/location card scrims (black and white by default; the strengths are set per component).
- Component CSS should only `@apply` semantic utilities, never raw palette colours, so a rebrand reaches everything.

## Multisite

The layout puts `data-site="{{ site:handle }}"` on `<html>`. A second brand is a block at the end of `theme.css` that overrides only what differs:

```css
[data-site="brand_b"] {
    --color-brand-500: oklch(0.62 0.17 30);
    --color-footer: var(--color-brand-950);
}
```

This works for every token because the utilities read the variables at runtime. Breakpoints and keyframes are compiled in and stay shared. A derived token (`--color-primary: var(--color-brand-500)`) resolves on `<html>`, the same element as the override, so it follows.

## Updating

The kit ships `theme.css` with its defaults, and re-installing overwrites it. To pick up new tokens, compare the site's copy with `vendor/letsdeploy/statamic-basecamp/export/resources/css/theme.css`: added lines are new tokens — copy them in under the same heading and keep the site's own values.

## Notes

- `theme.css` is the one kit file with comments: short group headings, so the site's values are easy to scan.
- `--color-primary-foreground` is `brand-950`, not white: the brand cyan is a light surface (L 0.75), white text on it fails contrast (2.2:1), the darkest brand stop gives 6.3:1. Keep at least 4.5:1 when you change either.
- `--color-ring` is `brand-600`, one stop darker than primary: the focus ring needs 3:1 against white for non-text contrast, which `brand-500` (2.2:1) can't reach. On coloured surfaces it would vanish, so the `primary` section band, the footer, the hero overlay and the cover/location card bodies set `--color-ring: var(--color-ring-on-surface)` (default `currentColor`: the surface's own text colour).
- Dark mode is pure CSS and follows the OS preference: `color-scheme: light dark` on `:root` makes the browser resolve every `light-dark()` itself, so there is no JavaScript, no class and no flash of the light theme. `light-dark()` only holds colours, so the keyword tokens `--header-scheme` / `--footer-scheme` flip in a media rule. There is deliberately no manual toggle; `color-scheme: light` in `theme.css` forces one theme for the colours. Components contain no `dark:` utilities. Needs Chrome 123+, Safari 17.5+, Firefox 120+.
- A deleted component's tokens stay in `theme.css` until you remove them; Tailwind drops them from the build.
- The site must load the `Barlow` webfont itself.
