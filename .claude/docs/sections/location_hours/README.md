# Business profile (section)

In the page builder this section is called **Business profile** (its fieldset is titled "Business profile section"). Its handle, folder and set type stay `location_hours`, so existing content keeps working.

The address, contact links and opening hours of a business profile in one card, with today highlighted, next to an optional image. A business with several profiles gets a tab per profile.

## Usage

It ships in the page builder as the `location_hours` set (group Actions); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `image` — one optional asset, shown beside the card from `md` and below it on mobile. A profile's own `featured_image` takes its place when set.
- Plus the shared section header and section settings.

The card reads each entry of the `business_profiles` collection: `address` (shown when `address_visible` is on), `note`, `contact`, `opening_hours` and the `cta` button. Its heading is the profile's `title`.

## Files

- `resources/views/sections/location_hours/_location_hours.antlers.html` — wraps the body in `core/section/section`; inside `{{ if has_business_profiles }}` it loops the collection and renders per profile the card (name, `components/contact/address`, the note, `components/contact/contact`, `components/opening_hours/table` with `list` and `highlight_today`, the `cta` button) and, with an image, the media column. With more than one profile it first renders a `role="tablist"` of buttons and each card becomes a `role="tabpanel"` shown by a small inline Alpine state (`x-data="{ active: 0 }"`). The Tailwind utilities are inline; there is no stylesheet. The grid becomes two columns from `md` (`md:grid-cols-2`) only when an image is picked, the name uses `text-h3 font-heading`, and the details column lays the contact buttons out as a wrapping row (`[&>ul]:flex-row [&>ul]:flex-wrap`, targeting the `<ul>` the contact partial renders).
- `resources/fieldsets/sections/location_hours.yaml` — the set fieldset (`import: basecamp::sections.location_hours`).

## Notes

- **Today** is marked in the browser by the opening hours component (`highlight_today`), not on the server, so static or full-page caching never freezes the wrong day.
- Presence-driven like the rest of the contact components: no address, contact or hours means that part is simply absent. Fill every weekday (type "Gesloten" for closed days) so the table shows the full week.
- The address links to `maps_url` when set (that is the route link).
- **One profile, one card; several, tabs.** The same loop serves both: `total_results > 1` adds the tab row. The selected tab carries `aria-selected` and is styled from it; the other panels start `display: none`, so the first profile shows without JavaScript.
- **On a profile's own page** (`page:collection:handle == 'business_profiles'`) the section shows only that profile, without tabs.
- **`address_visible` off** leaves the address out of the card; the hours and contact details stay.
- Without the `business_profiles` collection, or with no entries, the section renders only its header.

## Uses

- `image` — the `<img>` with its `srcset`.
- `core/section`, `components/contact`, `components/opening_hours`, `core/button`
- `business_profile` — the collection it loops.
