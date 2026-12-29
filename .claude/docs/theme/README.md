# Theme

The site's design tokens: brand colour ramp, semantic colours (light and dark), component surfaces, type scale, content widths, spacing, radii and animation speed. Every component's CSS is built on them.

The defaults all live in one file, the addon's `resources/css/theme.css`. A site sets its brand by redeclaring the tokens it changes in its own `resources/css/theme.css`. It is a single Tailwind `@theme` block, so every token is both a CSS variable and a utility (`--color-footer` → `bg-footer`, `--radius-media` → `rounded-media`). No other stylesheet and no view sets a value: rebranding never touches a component file.

## Usage

The site's `resources/css/site.css` imports Tailwind, then the addon's `resources/css/basecamp.css` (which imports this file first, then the addon's few stylesheets), then the site's own `theme.css`:

```css
@import "tailwindcss";
@import "../../vendor/letsdeploy/statamic-basecamp/resources/css/basecamp.css";
@import "./theme.css";
```

The site's file is a `@theme` block holding only what differs. It comes last, so its values win. The views use the tokens as utilities. Tailwind emits only the tokens something uses (a utility or a `var()`), and follows references, so unused ramp stops cost nothing. There is no JavaScript.

## Files

- `resources/css/theme.css`:
  - `@theme`, grouped under short headings:
    - **Brand ramp** — `--color-brand-50` … `--color-brand-950` (OKLCH).
    - **Colors** — the semantic set, each surface with a `-foreground`: `background`, `card`, `popover`, `muted`, `secondary`, `primary`, `accent`, plus `border`, `ring`, `ring-on-surface`, `overlay` (+ `-foreground`), `destructive`, `success`, `warning`, `info` (notices), `rating` (stars), `verified` (badge). All `--color-*`.
    - **Components** — `--color-link` (+ `--color-link-on-primary`, `--color-link-on-page-header`: rich-text links on those surfaces), `--color-button(-foreground)` + `--color-button-hover` (derived: the fill mixed 15% towards the foreground; follows a site's `--color-button`), `--color-button-on-primary` and `--color-button-on-page-header` (each with `-foreground` and a derived `-hover`; the button on the primary band and on the page header, both default to the normal button), `--color-header(-foreground)` + `--header-logo-height` (+ `--header-logo-height-md`, the height from `md`; defaults to the base height) + `--spacing-header` / `--spacing-header-md` (the header bar's height, `4rem` and `5rem` from `md`: `h-header`, `md:h-header-md`, and `top-header-md` for the dropdown panel), `--color-page-header(-foreground)`, `--color-footer(-foreground)` + `--footer-logo-height`, `--color-whatsapp(-foreground)`, `--pattern-opacity`, `--color-icon-chip(-foreground)` (the tinted square behind a card or nav-item icon; defaults to `accent`), `--spacing-badge` / `--spacing-badge-md` (the height of trust badges: `h-badge`, `md:h-badge-md`; 3rem and 3.5rem).
    - **Typography** — `--font-sans` (system sans-serif), `--font-quote` (system serif), the title tokens `--font-heading` (the family, defaults to `--font-sans`), `--font-weight-heading` (`600`) and `--font-heading-settings` (`font-variation-settings` for a variable font, `normal`), all three applied by the `font-heading` utility on every title, `--font-weight-body` (`400`, `font-body` on `<body>`), text sizes `body` (`1.125rem`: the running text from `md` up; below `md` the page uses Tailwind's `text-base`, 1rem), `display`, `h1`–`h4`, `lead`.
    - **Layout and shape** — `--container-narrow` (600px), `--container-content` (800px), `--container-wide` (1200px), `--container-bleed` (1600px) as `max-w-narrow` … `max-w-bleed`; `--breakpoint-bleed` (1600px, the `bleed:` variant: the width from which the stacked hero's media stops touching the viewport edges and gets rounded corners — keep it equal to `--container-bleed`); `--spacing-section` (the gap between sections) and `--spacing-gutter` (`px-gutter`, the page's side padding: section, header, footer, hero, page header, 404); `--aspect-card-cover` (`4 / 5`, the shape of the cover and business-profile cards: `aspect-card-cover`); `--radius-media` (`0.75rem`, images, videos, cover cards, the form wrapper), `--radius-card` (the default card and its icon chip; defaults to `--radius-media`), `--radius-review` (`1rem`, review and testimonial cards), `--radius-button` (`rounded-button`, a full pill by default: buttons, the floating action pill, the header's top-level nav items) and `--radius-control` (`rounded-control`, `0.5rem`: form fields and alerts, dropdown and mobile-menu items, media list rows).
    - **Motion** — `--animate-marquee` / `--animate-marquee-reverse`, the logos marquee (its keyframes `marquee` / `marquee-reverse` live in `logos.css`).
  - a plain `:root` rule: `color-scheme: light dark` and the logo switches `--header-scheme` / `--footer-scheme` (`light`), flipped to `dark` in an `@media (prefers-color-scheme: dark)` rule. They sit outside `@theme` because they are read by a style query, not a utility, and Tailwind can't put a media query inside `@theme`.

Breakpoints are Tailwind's defaults (`sm` … `2xl`), plus `bleed`.

## Rebranding

Set the tokens in the site's own `theme.css`, inside `@theme { … }`. Never edit the addon's copy in `vendor/`.

- Full reskin: change the brand ramp. `primary`, `accent` and `ring` derive from it.
- Surface tweaks: change the semantic or component colours — a colour that should differ in dark mode becomes `light-dark(<light>, <dark>)`. When you recolor `--color-header` or `--color-footer`, set its `--*-scheme` to match the surface's lightness (it picks the logo).
- When the button colour is the same as `--color-primary` (or `--color-page-header`), the button would vanish on that surface: set `--color-button-on-primary` and `--color-button-on-primary-foreground` (or the `-on-page-header` pair). The hover follows.
- A logo that should be taller on wide screens sets `--header-logo-height-md`; `@theme` cannot hold a media query, so the second token is the way.
- `--color-icon-chip` recolours the icon squares on cards and in the navigation without touching `accent`; `--spacing-badge` resizes the trust badges; `--aspect-card-cover` reshapes the cover cards (`1 / 1` for square).
- `--radius-media` reshapes images, videos, cards and the form wrapper at once. The hero image keeps its own radius.
- `--radius-button` reshapes every button (set `0.5rem` for squared buttons); `--radius-control` the form fields, alerts, menu items and media list rows.
- `--text-body` is the size of all running text from `md` up (18px by default, the same as `--text-lead`, so intros and body text don't differ); phones get 16px. Intros carry `md:text-lead`, so below `md` they are the body's 16px too, and a site that sets a larger `--text-lead` only enlarges them from `md` up. Set it to `1rem` for a 16px site.
- `--font-heading` sets the font of every title and `--font-weight-heading` its weight: section headers, the hero and page header, rich-text headings, card and location titles, the 404, and the site name shown in place of a logo.
- `--spacing-gutter` is the side padding of every page-wide container; `--spacing-header` / `--spacing-header-md` the header bar's height.
- `--color-overlay` / `--color-overlay-foreground` are the hero overlay and the cover card scrim (black and white by default; the strengths are set per component).
- Component CSS should only `@apply` semantic utilities, never raw palette colours, so a rebrand reaches everything.

## A light-only site

Dark mode cannot be switched off with one token: a colour scheme is not a value a utility reads. Put this at the end of the site's `theme.css`:

```css
:root {
    color-scheme: light;
}

@media (prefers-color-scheme: dark) {
    :root {
        --header-scheme: light;
        --footer-scheme: light;
    }
}
```

`color-scheme: light` makes every `light-dark()` colour resolve to its light value; the media rule keeps the two logo switches from flipping. A site whose header or footer is a dark surface sets that one to `dark` in both rules.

## Multisite

The layout puts `data-site="{{ site:handle }}"` on `<html>`. A second brand is a block at the end of the site's `theme.css` that overrides only what differs:

```css
[data-site="brand_b"] {
    --color-brand-500: oklch(0.62 0.17 30);
    --color-footer: var(--color-brand-950);
}
```

This works for every token because the utilities read the variables at runtime. Breakpoints and keyframes are compiled in and stay shared. A derived token (`--color-primary: var(--color-brand-500)`) resolves on `<html>`, the same element as the override, so it follows.

## Updating

The defaults arrive with `composer update`: a new token works at once with the addon's value, and the site's overrides keep winning. Nothing has to be merged.

## Notes

- `theme.css` is the one addon file with comments: short group headings, so the tokens are easy to scan.
- `--color-primary-foreground` is `brand-950`, not white: the brand cyan is a light surface (L 0.75), white text on it fails contrast (2.2:1), the darkest brand stop gives 6.3:1. Keep at least 4.5:1 when you change either.
- `--color-ring` is `brand-600`, one stop darker than primary: the focus ring needs 3:1 against white for non-text contrast, which `brand-500` (2.2:1) can't reach. On coloured surfaces it would vanish, so the `primary` section band, the footer, the hero overlay and the cover card bodies set `--color-ring: var(--color-ring-on-surface)` (default `currentColor`: the surface's own text colour). The hero overlay re-points `--color-success` to `currentColor` the same way, so the selling-point checks stay legible on the image. Re-pointing a token on a surface is the only thing component CSS does with tokens, and it happens in one file, `core/surface/surface.css`, keyed on the block's `data-surface`; it never sets a literal value.
- Dark mode is pure CSS and follows the OS preference: `color-scheme: light dark` on `:root` makes the browser resolve every `light-dark()` itself, so there is no JavaScript, no class and no flash of the light theme. `light-dark()` only holds colours, so the keyword tokens `--header-scheme` / `--footer-scheme` flip in a media rule. There is deliberately no manual toggle; `color-scheme: light` in `theme.css` forces one theme for the colours. Components contain no `dark:` utilities. Needs Chrome 123+, Safari 17.5+, Firefox 120+.
- Tokens nothing uses are dropped from the build by Tailwind.
- `font-heading` is one utility defined in `resources/css/core/heading/heading.css` (`@utility`), not Tailwind's generated one: with both a `--font-heading` and a `--font-weight-heading` token Tailwind would emit only the family for that class name. A title never needs a second class for its font.
- `--font-sans` ships as the system sans-serif stack, so no webfont is loaded. For a brand font, load it in the site (a `<link>` in the layout's `<head>` or an `@import` in `site.css`) and set `--font-sans: 'Your Font', sans-serif;`.
