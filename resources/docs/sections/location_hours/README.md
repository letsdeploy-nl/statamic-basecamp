# Location hours

The business's address, contact links and opening hours in one card, with today highlighted, next to an optional image. Everything comes from the Company global.

## Usage

It ships in the page builder as the `location_hours` set (group Actions); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `image` — one optional asset, shown beside the card from `md` and below it on mobile.
- Plus the shared section header and section settings.

The card reads the Company global: `company:address` (`basecamp::components.address`), `company:contact` (`basecamp::components.contact_details`) and `company:opening_hours` (`basecamp::components.opening_hours`). Its heading is `site:name`.

## Files

- `resources/views/sections/location_hours/_location_hours.antlers.html` — wraps the body in `core/section/section`; renders the card (name, `components/contact/address`, `components/contact/contact`, `components/opening_hours/table` with `list` and `highlight_today`) and, with an image, the media column. The Tailwind utilities are inline; there is no stylesheet. The grid becomes two columns from `md` (`md:grid-cols-2`) only when an image is picked, the name uses `text-h3 font-heading`, and the details column lays the contact buttons out as a wrapping row (`[&>ul]:flex-row [&>ul]:flex-wrap`, targeting the `<ul>` the contact partial renders).
- `resources/fieldsets/sections/location_hours.yaml` — the set fieldset (`import: basecamp::sections.location_hours`).

## Notes

- **Today** is marked in the browser by the opening hours component (`highlight_today`), not on the server, so static or full-page caching never freezes the wrong day.
- Presence-driven like the rest of the contact components: no address, contact or hours means that part is simply absent. Fill every weekday (type "Gesloten" for closed days) so the table shows the full week.
- The address links to `maps_url` when set (that is the route link).
- **One business, one card.** The addon has no locations collection. A site with several locations builds its own: a collection whose entries carry the same three fieldsets, and a loop around this card passing each entry's groups as `:source` / `:hours` to the same partials.

## Uses

- `image` — the `<img>` with its `srcset`.
- `core/section`, `components/contact`, `components/opening_hours`
