# Stories

A swipeable row of portrait photos, story-style: 3:4 cards that scroll horizontally by drag, swipe or the arrow buttons. Photos only for now.

## Usage

It ships in the page builder as the `stories` set (group Content); remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

Requires **`embla-carousel`** in the host bundle (`npm install embla-carousel`), next to Alpine.js.

## Fields

- `images` — assets (container `assets`, required), shown in the order picked.
- Plus the shared section header and section settings.

## Files

- `resources/views/sections/stories/_stories.antlers.html` — wraps the body in `core/section/section`; a `<ul>` of slides inside the Embla viewport, each image rendered with `{{ responsive }}` at a 3:4 ratio (focal-point crop), plus the prev/next buttons centred below it.
- `resources/css/sections/stories/stories.css` — BEM block `.stories` with `__viewport` (full-bleed), `__track`, `__slide`, `__image`, `__controls`, `__button` and `__icon`; no modifiers.
- `resources/js/sections/stories/stories.js` — the `stories` Alpine component, which mounts Embla on `x-ref="viewport"`.
- `resources/fieldsets/sections/stories.yaml` — the set fieldset (`import: sections.stories`).

## Notes

- **Library:** [Embla Carousel](https://www.embla-carousel.com) (~7 KB gzipped, no CSS of its own). Options: `align: start`, `containScroll: trimSnaps` (no empty space at the ends) and `slidesToScroll: auto` (an arrow click moves a full view). No loop, no autoplay.
- **Full width:** like the reviews carousel, the viewport bleeds to the screen edges (`mx-[calc(50%-50vw)]`, with `overflow-x-clip` on the parent `.section` against scrollbar overflow). Each slide's `pl-6` is the gap, and the slide width `(100% - 1.5rem) / --per-view` leaves 1.5rem inside both screen edges at rest; the last slide's `mr-6` keeps that inset at the end.
- **Slides per view:** ¾ of a slide on mobile (the next one peeks in), 2 from `sm`, 3 from `md`, 5 from `lg`, 6 from `2xl`.
- **Arrows** sit below the row in the same round style as the reviews carousel. Each is disabled (dimmed) while there is nothing to scroll to in that direction (`canPrev`/`canNext`, refreshed on Embla's `select` and `reInit`); the pair is hidden when everything fits, and starts hidden (`display: none`) until Alpine runs, so without JavaScript only the first photos show.
- The Embla instance lives in the component's closure, not on Alpine's reactive state, so Alpine never proxies it; `destroy()` tears it down.
- **Reduced motion:** with `prefers-reduced-motion: reduce` the arrow buttons jump instead of animating. Dragging still follows the pointer.
- **Accessibility:** the wrapper is a labelled `region` with `aria-roledescription="carousel"`, each slide `aria-roledescription="slide"`; the region is labelled "Photos" and the icon-only buttons "Previous photos" / "Next photos" — English source strings in `{{ trans }}`, translated through `lang/nl.json`. Image alt text comes from each asset's `alt`.
- Images use the `--radius-media` token (`rounded-media`).

## Uses

- `core/section` (wrapper + section header)
