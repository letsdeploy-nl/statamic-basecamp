# Image

One `<picture>` with an AVIF `<source>` and a WebP `<img>`, each with its own `srcset`, built with Statamic's own `glide` tag. Every content image in the addon renders through it; there is no image package.

## Usage

```antlers
{{ partial src="core/image/image" :image="image" class="size-full object-cover" sizes="(min-width: 768px) 50vw, 100vw" /}}
```

Params:

- `image` — the asset (an `assets` field with `max_files: 1`), or an asset URL when looping assets (`:image="url"`, together with `ratio`). Nothing renders without it.
- `class` — the Tailwind utilities for the `<img>`. The `<picture>` around it is `display: contents`, so the `<img>` lays out as if it were the direct child of the caller's element.
- `sizes` — the rendered width of the image, as a `sizes` attribute. Defaults to `100vw`. Write it from the component's layout: the browser uses it to pick a file from the `srcset`.
- `alt` — optional; defaults to the asset's own alt text.
- `loading` — `lazy` (default) or `eager`. `eager` also sets `fetchpriority="high"`; use it only for the image at the top of the page (the hero).
- `ratio` — optional, width divided by height as a decimal (`0.75` for 3:4). Crops every size to that ratio around the asset's focal point.

## Files

- `resources/views/core/image/_image.antlers.html` — the partial. No stylesheet, no script.

## Notes

- Without `ratio` the image keeps its own proportions and is offered at 400, 800, 1200, 1600 and 2400 pixels wide (`fit="max"`, so a small original is never enlarged). `width` and `height` come from the asset, which reserves the space while it loads. Cropping to the frame is left to the caller's `class` (`object-cover`).
- With `ratio` it is cropped by Glide (`fit="crop_focal"`) at 400, 800 and 1200 pixels wide. Use it when the frame is much taller than the source (the stories' 3:4 slides): the `srcset` widths then describe the cropped image, so the browser doesn't pick a file that is too small.
- A browser that supports AVIF takes the `<source>`; any other takes the WebP `<img>`. Both offer the same widths and share `sizes`. SVG and GIF assets are output as a plain `<img>`, without `<picture>` or `srcset`.
- AVIF is made at `quality="50"`. Glide's default quality gives an AVIF larger than the WebP (286 KB against 193 KB for a 1200-pixel photo); at 50 it is about half the WebP (100 KB). WebP keeps Glide's default.
- `fetchpriority`, `loading`, `width`, `height`, `alt` and `class` sit on the `<img>`; the browser applies them whichever format it picks.
- Each photo is ten files (five widths in two formats), six with `ratio`. Glide makes each one the first time it is requested and caches it. To have them ready before the first visitor, cache the pages (static caching) or warm them after deploy.
- `sizes` is hand-written and only as right as the layout it describes: change a grid's columns and update the `sizes` at its call site.
- Fields are plain `assets` fields (`container: assets`, `max_files: 1`), stored as a file path.

## Uses

Nothing.
