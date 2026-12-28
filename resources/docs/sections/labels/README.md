# Labels

A centered, wrapping row of badge or label images (quality marks, certifications, memberships), each linking to a destination.

## Usage

It ships in the page builder as the `labels` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `labels` — grid (stacked) of rows, each with:
  - `image` — one asset;
  - the shared link fields (`basecamp::core.link`) — `label` is used as the image `alt` and link `title`.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/labels/_labels.antlers.html` — wraps the body in `core/section/section`; one `<a>` with an `<img>` per row; `href` and `target` come from the `{{ href }}` tag.
- No stylesheet: the view carries its Tailwind utilities (a centred wrapping flex row; images `h-20`, `md:h-24`).
- `resources/fieldsets/sections/labels.yaml` — the set fieldset (`import: basecamp::sections.labels`).

## Notes

- The link's `href` comes from the shared `{{ href }}` tag (`src/Tags/Href.php`, see `core/button`), so every link type of the link fieldset works: `entry`, `url`, `tel`, `email` and `whatsapp`.
- `target` is `{{ href:target }}`: `url` and `whatsapp` links open in a new tab, the others in the same one. Every link carries `rel="noopener"`.
- Every row renders as a link, also when neither an entry nor a URL is filled, so give each label a destination.
- Labels are larger than the social-proof badges on hero / page header (`h-12 md:h-14`).
