# Panels

Stacked rows that each pair an image with rich text, side by side on `md+` (image left or right per panel) and stacked on mobile, text first and image below. Use a single panel for one image-beside-text block.

## Usage

It ships in the page builder as the `panels` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `panels` — grid (stacked) of panels, each with:
  - `image` — responsive image (spatie `responsive` fieldtype, assets container `assets`, no breakpoints or ratio picker);
  - `image_position` — `left` (default) or `right`: which side the image sits on from `md` up;
  - `content` — the shared content Bard (`core.content`) with its buttons, icon list, opening hours, video and badges sets.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/panels/_panels.antlers.html` — wraps the body in `core/section/section`; per panel a `.panels__media` image and a `.panels__content rich-text` column rendered through `core/bard/bard`.
- `resources/css/sections/panels/panels.css` — BEM block `.panels` with `__item` (modifier `--image-right`), `__media`, `__image`, `__content`. `__media` is `order-last` on mobile and `md:order-first` from `md` up; `--image-right` switches it back to `md:order-last`.
- `resources/fieldsets/sections/panels.yaml` — the set fieldset (`import: sections.panels`).

## Notes

- The image fills its frame with `object-cover`; the frame's minimum height grows from `min-h-60` to `md:min-h-90` and `lg:min-h-120`, and it uses the shared `rounded-media` radius.
- The image honours the asset's focal point: `image:src:focus_css` (the responsive value's asset) is passed as `--media-focus` and used as `object-position` (default `50% 50%`).
- The content column is vertically centered. The gap widens to `lg:gap-12`, so running text never sits against the image.

## Uses

- `core/bard` — renders each panel's content and its sets.
