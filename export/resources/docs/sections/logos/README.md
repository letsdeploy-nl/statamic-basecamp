# Logos

Partner, brand or customer logos in one of three looks: an endless scrolling row, a static grid of cards, or four card "slots" that take turns rolling to the next logo. Each logo can link somewhere.

## Usage

It ships in the page builder as the `logos` set (group Social proof); remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `logos_variant` — `marquee` (Scrolling, default), `grid` or `slots`.
- `grayscale` — renders every logo in grayscale.
- `white_in_dark` — in dark mode (`prefers-color-scheme: dark`), renders every logo in white (`brightness-0 invert`), so dark single-colour logos stay visible on dark cards and bands. Light mode is untouched. Coloured logos also turn plain white.
- `logos` — a grid of rows: `image` (one asset, required; its alt text is the logo's `alt`) and `link` (optional URL).
- Plus the shared section header and section settings.

## Files

- `resources/views/sections/logos/_logos.antlers.html` — wraps the body in `core/section/section`, normalizes `logos_variant` (empty → `marquee`) and dispatches to `variants/{logos_variant}`.
- `resources/views/sections/logos/_item.antlers.html` — one logo: an `<a class="logos__item">` when the row has a `link`, otherwise a `<span>`.
- `resources/views/sections/logos/variants/_marquee.antlers.html` — a `<ul>` the `marquee` Alpine component duplicates once for a seamless loop.
- `resources/views/sections/logos/variants/_grid.antlers.html` — a static grid of bordered cards.
- `resources/views/sections/logos/variants/_slots.antlers.html` — the first four logos in four borderless cards; the rest wait in a `<template>` pool for the `logoSlots` component.
- `resources/css/sections/logos/logos.css` — BEM block `.logos` with modifiers `--variant-marquee|grid|slots`, `--grayscale` and `--white-in-dark`; elements `__item`, `__image`, `__marquee`, `__track`, `__list`, `__grid`, `__slots`, `__card`, `__slot`, `__slot-track`. It also holds the `marquee` / `marquee-reverse` keyframes behind the marquee (their speed is `--animate-marquee` / `--animate-marquee-reverse` in `resources/css/theme.css`).
- `resources/js/sections/logos/logos.js` — two Alpine components: `marquee` and `logoSlots` (animates with `gsap`).
- `resources/fieldsets/sections/logos.yaml` — the set fieldset (`import: sections.logos`).

## Notes

- **Scrolling:** the track scrolls left (right in RTL) through the `animate-marquee` token (`animate-marquee-reverse` in RTL). The duplicated copy is `aria-hidden` and its links are taken out of the tab order, so screen readers and keyboards meet each logo once. The edges fade out with a CSS mask.
- **Slots:** every round (after a 3 s pause) the slots roll in order, first to fourth, 150 ms apart (`stagger` / `pause` in `logos.js`). A roll stacks the next pool logo on top of the current one (both `absolute inset-0`), and a GSAP timeline nudges the old logo up 8px while it fades out and fades the new one in in place (0.3 s, `power2.out`). When it completes, the old logo returns to the end of the pool — so no logo is ever visible twice. That means a slot can only roll when a spare logo is waiting: with 5 logos only the first slot rolls each round, with 6 the first two, with 8 or more all four. Four or fewer logos stay static.
- **Slots in a background tab:** timers keep firing while a tab is hidden, but GSAP runs on `requestAnimationFrame`, which the browser pauses there, so swaps would pile up unfinished. The component therefore listens to `visibilitychange`: it clears its timers while the tab is hidden and starts a fresh round (after the usual pause) when it becomes visible again.
- **Slots mid-swap:** a slot whose previous swap has not finished (its track still holds two logos) is skipped for that round, instead of stacking a second logo on top.
- **Reduced motion:** the marquee stops and the slots never roll (`prefers-reduced-motion: reduce`). Without JavaScript the slots show the first four logos.
- The grid uses 2 columns on small screens and grows to 3 and 4. The slots are always 4 columns; on mobile the cards and logos shrink (`h-16` cards, `h-8` logos, `p-2`, `gap-2`) so the four fit side by side. The grid is a wrapping flex row with `justify-center` and each card sized to exactly one column (`flex-basis` = (100% − gaps) / columns), so a short or last row is centred while full rows keep the same column count. The slots stay a CSS grid (always four cards).
- Logos render at `h-12` and keep their aspect ratio (`object-contain`).
