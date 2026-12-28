# Logos

Partner, brand or customer logos in one of three looks: an endless scrolling row, a static grid of cards, or four card "slots" that take turns rolling to the next logo. Each logo can link somewhere.

## Usage

It ships in the page builder as the `logos` set (group Social proof); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `logos_variant` — `marquee` (Scrolling, default), `grid` or `slots`.
- `grayscale` — renders every logo in grayscale.
- `white_in_dark` — in dark mode (`prefers-color-scheme: dark`), renders every logo in white (`brightness-0 invert`), so dark single-colour logos stay visible on dark cards and bands. Light mode is untouched. Coloured logos also turn plain white.
- `logos` — a grid of rows: `image` (one asset, required; its alt text is the logo's `alt`) and `link` (optional URL).
- Plus the shared section header and section settings.

## Files

- `resources/views/sections/logos/_logos.antlers.html` — wraps the body in `core/section/section`, normalizes `logos_variant` (empty → `marquee`) and dispatches to `variants/{logos_variant}`. Its inner `<div>` is a named group (`group/logos`) carrying `data-variant`, plus `data-grayscale` / `data-white-in-dark` when those toggles are on.
- `resources/views/sections/logos/_item.antlers.html` — one logo: an `<a>` when the row has a `link`, otherwise a `<span>`. The `<img>` reads the group's data attributes (`group-data-[grayscale]/logos:grayscale`, the `white-in-dark` pair behind a `prefers-color-scheme: dark` media variant, `group-data-[variant=slots]/logos:max-md:h-8`), so one partial serves every variant, including logos moved out of the slots' `<template>` pool.
- `resources/views/sections/logos/variants/_marquee.antlers.html` — a `<ul>` the `marquee` Alpine component duplicates once for a seamless loop.
- `resources/views/sections/logos/variants/_grid.antlers.html` — a static grid of bordered cards.
- `resources/views/sections/logos/variants/_slots.antlers.html` — the first four logos in four borderless cards; the rest wait in a `<template>` pool for the `logoSlots` component.
- No stylesheet: the views carry their Tailwind utilities; the marquee's edge mask and the grid's `flex-basis` are arbitrary values. The `marquee` / `marquee-reverse` keyframes and their speed (`--animate-marquee` / `--animate-marquee-reverse`) live in `resources/css/theme.css`.
- `resources/js/sections/logos/logos.js` — two Alpine components: `marquee` and `logoSlots` (animates with the browser's Web Animations API; finds its slots by `[data-slot-track]`).
- `resources/fieldsets/sections/logos.yaml` — the set fieldset (`import: basecamp::sections.logos`).

## Notes

- **Scrolling:** the track scrolls left (right in RTL) through the `animate-marquee` token (`animate-marquee-reverse` in RTL). The duplicated copy is `aria-hidden` and its links are taken out of the tab order, so screen readers and keyboards meet each logo once. The edges fade out with a CSS mask.
- **Slots:** every round (after a 3 s pause) the slots roll in order, first to fourth, 150 ms apart (`stagger` / `pause` in `logos.js`). A roll stacks the next pool logo on top of the current one (both `absolute inset-0`), and two `element.animate()` calls nudge the old logo up 8px while it fades out and fade the new one in in place (0.3 s, `ease-out`). When it completes, the old logo returns to the end of the pool — so no logo is ever visible twice. That means a slot can only roll when a spare logo is waiting: with 5 logos only the first slot rolls each round, with 6 the first two, with 8 or more all four. Four or fewer logos stay static.
- **Slots in a background tab:** timers keep firing while a tab is hidden, but animations don't advance there, so swaps would pile up unfinished. The component therefore listens to `visibilitychange`: it clears its timers while the tab is hidden and starts a fresh round (after the usual pause) when it becomes visible again.
- **Slots mid-swap:** a slot whose previous swap has not finished (its track still holds two logos) is skipped for that round, instead of stacking a second logo on top.
- **Reduced motion:** the marquee only animates under `motion-safe:` and the slots never roll (`prefers-reduced-motion: reduce`). Without JavaScript the slots show the first four logos.
- The grid uses 2 columns on small screens and grows to 3 and 4. The slots are always 4 columns; on mobile the cards and logos shrink (`h-16` cards, `h-8` logos, `p-2`, `gap-2`) so the four fit side by side. The grid is a wrapping flex row with `justify-center` and each card sized to exactly one column (`flex-basis` = (100% − gaps) / columns), so a short or last row is centred while full rows keep the same column count. The slots stay a CSS grid (always four cards).
- Logos render at `h-12` and keep their aspect ratio (`object-contain`).
- `faded` (toggle, off by default) puts `data-faded` on the wrapper and the logos at `opacity-40`; combine it with `grayscale` for a quiet row of customer logos.
