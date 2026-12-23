# Asset with links

An image on one side and a list of services or links on the other, each row a bordered link with an arrow and an optional short description. Image takes 3/5 and the list 2/5 of the width on `md+`.

## Usage

It ships in the page builder as the `asset_with_links` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `image` — responsive image (assets container `assets`, no breakpoints or ratio picker).
- `services` — grid (stacked) of rows, each with:
  - the shared link fields (`core.link`) — label and target;
  - `description` — optional markdown (bold/italic only), shown under the label.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/asset_with_links/_asset_with_links.antlers.html` — wraps the body in `core/section/section`; renders the image and one `<li>` per `services` row.
- `resources/fieldsets/sections/asset_with_links.yaml` — the set fieldset (`import: sections.asset_with_links`).
- `resources/css/sections/asset_with_links/asset-with-links.css` — BEM block `.asset-with-links` with `__media`, `__image`, `__list`, `__item`, `__link`, `__text`, `__label`, `__description`, `__icon`; no modifiers.

## Notes

- Each row's `href` is `entry.url || url`: a linked entry wins, otherwise the link field's URL.
- The description's outer `<p>` is stripped (`strip_tags:p`) so it fits inside the inline label span.
- The image honours the asset's focal point: the template passes `image:src:focus_css` as the `--media-focus` custom property, used as `object-position` (default `50% 50%`).
