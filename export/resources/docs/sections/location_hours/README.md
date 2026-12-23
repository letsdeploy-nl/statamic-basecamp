# Location hours

Opening hours per location in a card — name, address, contact links, the week's hours with today highlighted, and the location's booking button — next to the location's featured image. With several locations, pill tabs switch between them; with one, the tab bar is left out. On a location's own page (an entry in the Locations collection) it shows only that location, without tabs.

## Usage

It ships in the page builder as the `location_hours` set (group Actions); remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `show_image` — toggle (default on): show each location's `featured_image` beside the card (below the card on mobile, beside it from `md`).
- `image` — one asset, only used without the Locations module: the image beside the Company card (shown when `show_image` is on).
- Plus the shared section header and section settings.

Everything else comes from the Locations collection (renders nothing without it — the `locations` module is optional): `title`, `address` (`components.address`), `contact` (`components.contact_details`), `opening_hours` (`components.opening_hours`), `cta` (`core.button` group) and `featured_image`.

## Files

- `resources/views/sections/location_hours/_location_hours.antlers.html` — wraps the body in `core/section/section`; counts the locations, renders the tab bar only when there are two or more, then one panel per location: the card (name, `components/contact/address`, `components/contact/contact` with the location's `contact` as `:source` and `company:contact` as `:fallback`, `components/opening_hours/table` with `list` and `highlight_today`, and the `cta` through `core/button/button`) and the media column.
- `resources/css/sections/location_hours/location-hours.css` — BEM block `.location-hours` (`__tabs`, `__tab`, `__panel`, `__card`, `__details`, `__name`, `__actions`, `__media`, `__image`), modifier `--with-image` (from `show_image`).
- `resources/js/sections/location_hours/location-hours.js` — the `locationHours` Alpine component: `active` index and arrow-key `move()`.
- `resources/fieldsets/sections/location_hours.yaml` — the set fieldset (`import: sections.location_hours`).

## Notes

- **Tabs reuse the button component:** each tab is a `.button` toggling `--variant-primary` (active) / `--variant-outline`. The object form of `:class` is used because the string form never removes the variant class rendered server-side on the first tab.
- **Accessibility:** `role="tablist"` / `tab` / `tabpanel` with `aria-controls`, `aria-labelledby` and `aria-selected`; only the active tab is in the tab order (roving `tabindex`) and Left/Right move between tabs. Panels other than the first start `display: none` until Alpine runs, so without JavaScript the first location shows.
- **Today** is marked in the browser by the opening hours component (`highlight_today`), not on the server, so static or full-page caching never freezes the wrong day.
- Presence-driven like the rest of the contact kit: no address, contact, hours or `cta:title` means that part is simply absent. Fill every weekday (type "Gesloten" for closed days) so the table shows the full week.
- On a Locations entry (`page:collection:handle == 'locations'`) the section filters to `page:id` and counts as one location, so the location pages can reuse it for their own details.
- The address links to `maps_url` when set (that is the route link). Tabs and panels follow the Locations collection order.
- On mobile the tabs sit in a two-column grid and the image is hidden; the card's button is full width.
- **Without the Locations module** (`has_locations` false) it renders one card from the Company global instead: `site:name`, `company:address`, `company:contact` and `company:opening_hours` (the *Address & opening hours* section of the Company global), with no tabs or button; the section's own `image` goes beside it. With the module installed but no entries, it still renders nothing.

## Uses

- `core/section`, `core/button`, `components/contact`, `components/opening_hours`
