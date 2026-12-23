# Opening hours

Opening hours for the site's locations, read from the Locations collection. Shown in the footer and available as an "Opening hours" block in rich text.

## Usage

```antlers
{{ partial src="components/opening_hours/opening_hours" /}}
{{ partial src="components/opening_hours/opening_hours" :variant="variant" /}}
{{ partial src="components/opening_hours/table" :hours="opening_hours" caption="Openingstijden" /}}
```

`variant` is `auto` (also when omitted), `single`, `multiple` or `by_day`; the Bard set passes its own `variant` field. `table` renders one hours group: `hours` is a location's `opening_hours`; optional params are `caption`, `list` (bordered rows, hours right-aligned, no colons) and `highlight_today` (highlights today's row).

## Files

- `resources/views/components/opening_hours/_opening_hours.antlers.html` — counts the locations (`{collection:count in="locations"}`, only when `has_locations`) and renders the active variant:
  - `single` — the first location's table, without a name.
  - `multiple` — one table per location, each under its `title` as a heading.
  - `by_day` — one row per weekday, listing every location's hours for that day ("Woerden: 09:00 – 18:00").
- `resources/views/components/opening_hours/_by_day.antlers.html` — the `by_day` table: seven `_day` rows.
- `resources/views/components/opening_hours/_day.antlers.html` — one weekday row; params `day` (the field key, e.g. `monday`) and `label` ("Maandag"). Loops the locations and reads `opening_hours[day]`.
- `resources/views/components/opening_hours/_table.antlers.html` — a `<table>` with one row per filled day (Maandag … Zondag), the day as `<th scope="row">`, each row carrying `data-day="monday"` … `"sunday"`, plus an optional `<caption>`. The colon after the day is added in CSS (`::after`), and left out for `list` tables.
- `resources/css/components/opening_hours/opening-hours.css` — BEM block `.opening-hours` (`__location`, `__location-name`, `__table`, `__table--by-day`, `__table--list`, `__row--today`, `__caption`, `__day`, `__hours`, `__entry`, `__entry-name`), modifiers `--variant-single|multiple|by_day`.
- `resources/js/components/opening_hours/opening-hours.js` — the `openingHoursToday` Alpine component (attached by `highlight_today`): finds the row whose `data-day` matches the visitor's weekday, adds `opening-hours__row--today` (muted background, bold). Done in the browser so cached pages never show a stale day.
- `resources/fieldsets/components/opening_hours.yaml` — fieldset `components.opening_hours`: an `opening_hours` group with `monday` … `sunday` text fields. Imported by the location blueprint.

## Notes

- `auto` picks `by_day` when there is more than one location, otherwise `single`. Nothing renders when there are no locations or no Locations collection (the `locations` module is optional).
- Opening hours live only on locations — there is no company-level fallback, because there is no default location.
- Presence-driven in `single`/`multiple`: a filled day renders, an empty one hides; no days filled means no table, and `multiple` skips locations without any hours (no dangling name, no empty flex child claiming a gap).
- `by_day` always renders all seven rows; a location only appears in a row when it has hours for that day. Fill every day and type "Gesloten" for a closed day, so the overview stays complete.
- The day is a row header, so screen readers announce each value with its day.
- `.opening-hours__location-name` is pinned to the page foreground, so the `multiple` variant only suits page bands, not the footer (which never renders it).
- Both footer columns (contact and opening hours) render `table` directly, and only for a single location; with several they list the locations instead. The Bard `opening_hours` set renders the full component.
- **Without the Locations module** (`has_locations` false) it renders the `single` variant from `company:opening_hours` (Company global → *Address & opening hours*).
