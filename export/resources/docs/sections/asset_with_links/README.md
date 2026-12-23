# Asset with links

An image on one side and a list of services or links on the other, each row a bordered link with an arrow and an optional short description. Image takes 3/5 and the list 2/5 of the width on `md+`.

## Usage

It ships in the page builder as the `asset_with_links` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `image` — responsive image (assets container `assets`, no breakpoints or ratio picker).
- `services` — grid (stacked) of rows, each with:
  - the shared link fields (`core.link`) — label and target;
  - `description` — optional markdown, shown under the label with its bold and italic formatting.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/asset_with_links/_asset_with_links.antlers.html` — wraps the body in `core/section/section` and renders `components/media_list/media_list` (the image and the list) with one `components/media_list/item` per `services` row, passing the description as `meta`.
- `resources/fieldsets/sections/asset_with_links.yaml` — the set fieldset (`import: sections.asset_with_links`).
- No CSS of its own: the markup and styling are the `media_list` component's (BEM block `.media-list`).

## Notes

- Each row's `href` comes from the shared `{{ href }}` tag, so every link type of the link fieldset works: `entry`, `url`, `tel`, `email` and `whatsapp`. `url` and `whatsapp` rows open in a new tab (`{{ href:target }}`), the others in the same one.
- The description goes through `strip_tags('p')`, so it fits inside the inline `meta` span: only the paragraph tags are removed, bold and italic stay.
- The image honours the asset's focal point: the template passes `image:src:focus_css` as the `--media-focus` custom property, used as `object-position` (default `50% 50%`).

## Uses

- `media_list` — the image, the list and each row.
- `core.link` fieldset (`resources/fieldsets/core/link.yaml`) — the link fields of each row.
