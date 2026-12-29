# Page band

The coloured opening band of a page: text on the left and, when there is one, an image on the right. The page header section and the article page both render through it, so the two openings cannot drift apart.

## Usage

A pair partial; the slot is the text column:

```antlers
{{ partial src="components/page_band/page_band" section="header" :image="image" }}
    <div class="space-y-6">
        <h1 class="text-h1 font-heading">{{ title }}</h1>
        …
    </div>
{{ /partial }}
```

- `image` — optional asset. With an image the band is two columns from `lg` (3fr / 2fr); below `lg` the image sits centred under the text.
- `image_alt` — optional; defaults to the asset's alt text.
- `width` — `content` (default) or `wide`: the width of the band when there is no image. `content` is the centred 800px column of a page header; `wide` lines the text up with a full-width body (the article).
- `fit` — `contain` (default) or `cover`. `contain` shows the image whole, at its own proportions; `cover` stretches it to the height of the text column and crops it around its focal point (`aspect-video` below `lg`). The page header passes `cover`. The article page passes `cover` too, unless the Articles global has `image_whole` on: then `contain`, for a site whose article images are flyers.
- `section` — optional value for `data-section`. The page header passes `header`, so a coloured section directly under it hugs it; the article passes none, because its band sits inside `<article>`.

## Files

- `resources/views/components/page_band/_page_band.antlers.html` — the `<section data-surface="page-header">` on `bg-page-header`, the grid, the slot and the image.

## Notes

- **With `contain` the image is never cropped.** It renders at its own proportions, capped at `max-h-120` (`max-h-56` below `lg`), so a banner, a square and a flyer all fit.
- **With `cover` the image is at least `min-h-96` tall from `lg`**, so a short text column (an article with a one-line title) doesn't squeeze it into a strip; the band then grows to the image and the text is centred beside it.
- **With `cover` the crop follows the focal point** set on the asset in the control panel (`--band-focus`, read as the image's `object-position`), so an editor decides what stays in view.
- **The image being filled is the switch**: `data-layout` is `split` or `single`; there is no variant field.
- It is `data-surface="page-header"`, so buttons and links inside take the `-on-page-header` tokens (see `core/surface`), and a `pattern` in the caller's context is mixed in as on any band.
- The caller owns the heading, its size and the spacing of its own column; the band only places the two columns.

## Uses

- `image`, `pattern`, `surface`, `theme`.
