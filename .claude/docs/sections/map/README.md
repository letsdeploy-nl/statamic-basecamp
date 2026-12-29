# Map

A map picture with one pin, such as an office or a project location. A click opens the place in Google Maps.

## Usage

It ships in the page builder as the `map` set. It needs one thing from the site: `MAPBOX_TOKEN` in `.env`. Without a token, or without coordinates, the section renders nothing.

```env
MAPBOX_TOKEN=pk.…
MAPBOX_STYLE=mapbox/streets-v12
```

`MAPBOX_STYLE` is optional; it takes `user/style-id` or the `mapbox://styles/user/style-id` address Mapbox Studio shows.

## Fields

- `latitude`, `longitude` — the place. Find it on Google Maps, right-click and copy the coordinates.
- `zoom` — 1 (the world) to 20 (street level); default 13.
- `marker_title` — optional label above the pin; it also names the link for screen readers.
- The section header and settings every section has.

## Files

- `resources/views/sections/map/_map.antlers.html` — a link around a `<picture>` (square below `md`, 12:5 from `md`) with the pin laid over its centre.
- `src/Tags/StaticMap.php` — `{{ static_map }}` builds the picture's address for Mapbox's Static Images API; `{{ static_map:directions }}` the Google Maps address.
- `config/basecamp.php` — reads `MAPBOX_TOKEN` and `MAPBOX_STYLE`; merged under `basecamp` by the provider.
- `resources/fieldsets/sections/map.yaml`.

## Notes

- **It is a picture, not an interactive map.** There is no script, no npm package and nothing in the site's build. The visitor's browser fetches the picture from Mapbox; for panning, zooming and directions they click through to Google Maps.
- **The pin is ours, not Mapbox's.** The picture is centred on the coordinates, so the pin (an inline svg in `text-primary`) sits on the centre with its tip on the spot. It follows the theme, which a pin drawn by Mapbox (a fixed colour code) could not.
- **Two pictures, one per shape.** The frame is square on phones and 12:5 from `md`; each `<source>` asks Mapbox for that exact shape (600x600 and 1200x500, both `@2x`), so the picture is never cropped and Mapbox's logo and credits in its corners stay visible, as its terms require.
- **The token never passes through Antlers config.** The tag reads it in PHP, and the view only checks the `has_map` cascade flag, so a site needs no `config/services.php` entry and no `view_config_allowlist` line. The token does appear in the picture's address in the page, as any public Mapbox token does: restrict it to the site's domains in the Mapbox account.
- The link's address is built by `{{ static_map:directions }}`, not `{{ href }}`: it is derived from the coordinates, not from a link field.
- Strings: "Open in Google Maps", "Open :place in Google Maps".

## Uses

- `section`, `theme`.
