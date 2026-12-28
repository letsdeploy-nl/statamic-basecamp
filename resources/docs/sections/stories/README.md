# Stories

A swipeable row of portrait photos, story-style: 3:4 cards that scroll horizontally by drag, swipe or the arrow buttons. Photos only for now.

## Usage

It ships in the page builder as the `stories` set (group Content); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

Requires **`embla-carousel`** in the host bundle (`npm install embla-carousel`), next to Alpine.js.

## Fields

- `images` — assets (container `assets`, required), shown in the order picked.
- Plus the shared section header and section settings.

## Files

- `resources/views/sections/stories/_stories.antlers.html` — wraps the body in `core/section/section`; a `<ul>` of slides inside the Embla viewport, each image rendered through `core/image/image` with `ratio="0.75"` (3:4, focal-point crop), plus the prev/next buttons centred below it. The Tailwind utilities are inline (the image's are passed to `core/image/image` as its `class` param); there is no stylesheet.
- `resources/js/sections/stories/stories.js` — the `stories` Alpine component, which mounts Embla on `x-ref="viewport"`.
- `resources/fieldsets/sections/stories.yaml` — the set fieldset (`import: basecamp::sections.stories`).

## Notes

- **Library:** [Embla Carousel](https://www.embla-carousel.com) (~7 KB gzipped, no CSS of its own). Options: `align: start`, `containScroll: trimSnaps` (no empty space at the ends) and `slidesToScroll: auto` (an arrow click moves a full view). No loop, no autoplay.
- **Full width:** like the reviews carousel, the viewport bleeds to the screen edges (`mx-[calc(50%-50vw)]`, and the root carries `data-bleed`, the hook the section wrapper uses to clip horizontal overflow from the scrollbar). Each slide's `pl-6` is the gap, and the slide width `(100% - 1.5rem) / --per-view` leaves 1.5rem inside both screen edges at rest; the last slide's `last:mr-6` keeps that inset at the end.
- **Slides per view:** ¾ of a slide on mobile (the next one peeks in), 2 from `sm`, 3 from `md`, 5 from `lg`, 6 from `2xl`.
- **Arrows** sit below the row in the same round style as the reviews carousel. Each is disabled (dimmed) while there is nothing to scroll to in that direction (`canPrev`/`canNext`, refreshed on Embla's `select` and `reInit`); the pair is hidden when everything fits, and starts hidden (`display: none`) until Alpine runs, so without JavaScript only the first photos show.
- The Embla instance lives in the component's closure, not on Alpine's reactive state, so Alpine never proxies it; `destroy()` tears it down.
- **Reduced motion:** with `prefers-reduced-motion: reduce` the arrow buttons jump instead of animating. Dragging still follows the pointer.
- **Accessibility:** the wrapper is a labelled `region` with `aria-roledescription="carousel"`, each slide `aria-roledescription="slide"`; the region is labelled "Photos" and the icon-only buttons "Previous photos" / "Next photos" — English source strings in `{{ trans }}`, translated through `lang/nl.json`. Image alt text comes from each asset's `alt`.
- Images use the `--radius-media` token (`rounded-media`).

## Uses

- `image` — the `<img>` with its `srcset`.
- `core/section` (wrapper + section header)
