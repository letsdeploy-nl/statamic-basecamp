# Panels

Stacked rows that each pair an image with rich text, side by side on `md+` (image left or right per panel) and stacked on mobile, text first and image below. Use a single panel for one image-beside-text block.

## Usage

It ships in the page builder as the `panels` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `panels` — grid (stacked) of panels, each with:
  - `image` — one image (assets container `assets`);
  - `image_position` — `left` (default) or `right`: which side the image sits on from `md` up;
  - `content` — the shared content Bard (`basecamp::core.content`) with its buttons, icon list, opening hours, video and badges sets.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/panels/_panels.antlers.html` — wraps the body in `core/section/section`; per panel a media column with the image and a `rich-text` column rendered through `core/bard/bard`. The Tailwind utilities are inline: the media column is `order-last` on mobile and `md:order-first` from `md` up, or `md:order-last` when `image_position` is `right`.
- `resources/fieldsets/sections/panels.yaml` — the set fieldset (`import: basecamp::sections.panels`).

## Notes

- The image fills its frame with `object-cover`; the frame's minimum height grows from `min-h-60` to `md:min-h-90` and `lg:min-h-120`, and it uses the shared `rounded-media` radius.
- The image honours the asset's focal point: `image:focus_css` is passed as `--media-focus` and used as `object-position` (default `50% 50%`).
- The content column is vertically centered. The gap widens to `lg:gap-12`, so running text never sits against the image.

## Uses

- `image` — the `<img>` with its `srcset`.
- `core/bard` — renders each panel's content and its sets.
