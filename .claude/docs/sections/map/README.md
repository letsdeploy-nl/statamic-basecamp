# Map

An interactive Mapbox map with one pin, inside the standard section wrapper: an office, a shop, a project location.

## Usage

It ships in the page builder as the `map` set (group *Actions*); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

The site needs three things:

- the npm package: `npm install mapbox-gl`;
- a Mapbox access token in `config/services.php`, read from `.env`:

  ```php
  'mapbox' => [
      'token' => env('MAPBOX_TOKEN'),
      'style' => env('MAPBOX_STYLE', 'mapbox://styles/mapbox/streets-v12'),
  ],
  ```

- `MAPBOX_TOKEN=pk.…` in `.env` (a public token, restricted to the site's URLs in the Mapbox account).

## Fields

- `latitude`, `longitude` — floats, required: the pin and the centre of the map.
- `marker_title` — optional text for the popup that opens when the pin is clicked.
- `zoom` — integer 1–20, default 13.

Plus the shared section header and section settings.

## Files

- `resources/views/sections/map/_map.antlers.html` — the map box (`h-100`, `md:h-125`, `rounded-media`, bordered, `bg-muted` until the map paints) with the coordinates, zoom, title, token and style as `data-*` attributes, an empty `x-ref="map"` container and a hidden `x-ref="marker"` span.
- `resources/js/sections/map/map.js` — the Alpine component `map` (registered in `resources/js/basecamp.js`): waits until the box is within 200px of the viewport, then imports Mapbox and draws the map, the zoom control and the pin.
- `resources/js/sections/map/mapbox.js` — imports `mapbox-gl` and its stylesheet. A module of its own, so both land in a chunk that is only downloaded on a page that shows a map.
- `resources/fieldsets/sections/map.yaml` — the set fieldset (`import: basecamp::sections.map`).

## Notes

- Without a token, or without both coordinates, the section renders its header but no map box.
- `mapbox-gl` must be installed in every site that uses the addon, also one without a map: `basecamp.js` references the module, so the build has to resolve it. Visitors only download it when a map scrolls into view.
- The pin takes the `primary` colour. Mapbox wants a colour value, not a utility, so the hidden span carries `text-primary` and the script reads its computed colour: the token stays the only place the value is set.
- `cooperativeGestures` is on: the page scrolls past the map, and zooming needs Ctrl/Cmd + scroll or two fingers. Mapbox shows its own hint.
- The map style is `config:services:mapbox:style`, falling back to Mapbox's streets style. A custom style from Mapbox Studio goes in `MAPBOX_STYLE`.
- Mapbox draws its own controls, popup and attribution with its own stylesheet; they do not follow the theme.

## Uses

- `core/section` (the wrapper and header).
- `mapbox-gl` (site bundle dependency).
