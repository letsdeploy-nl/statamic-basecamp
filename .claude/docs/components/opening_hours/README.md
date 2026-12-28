# Opening hours

The business's opening hours, read from the Company global. Shown in the footer, in the location hours section and available as an "Opening hours" block in rich text.

## Usage

```antlers
{{ partial src="components/opening_hours/opening_hours" /}}
{{ partial src="components/opening_hours/table" :hours="company:opening_hours" caption="true" /}}
```

`opening_hours` renders the Company hours and takes no params. `table` renders one hours group: `hours` is an `opening_hours` group; optional params are `caption` (any value shows the translated "Opening hours" caption; it is a switch, not the caption text), `list` (bordered rows, hours right-aligned, no colons) and `highlight_today` (highlights today's row).

## Files

- `resources/views/components/opening_hours/_opening_hours.antlers.html` — a plain `<div>` around `table` with `company:opening_hours`.
- `resources/views/components/opening_hours/_table.antlers.html` — a `<table>` with one row per filled day, the day as `<th scope="row">`, each row carrying `data-day="monday"` … `"sunday"`, plus an optional `<caption>`. It loops a list of the seven day keys and reads `hours[day]` for each. Styled with utilities in the view: the colon after the day is an `after:content-[':']` utility, left out for `list` tables, whose extra classes (row border, cell padding, right-aligned tabular hours) are added in `{{ if list }}` blocks. Each row is a `group/row` that styles itself and its day cell from a `data-today` attribute (`data-today:bg-muted`, `group-data-today/row:font-semibold`).
- `resources/js/components/opening_hours/opening-hours.js` — the `openingHoursToday` Alpine component (attached by `highlight_today`): finds the row whose `data-day` matches the visitor's weekday, sets `data-today` on it (muted background, bold). Done in the browser so cached pages never show a stale day.
- `resources/fieldsets/components/opening_hours.yaml` — fieldset `basecamp::components.opening_hours`: an `opening_hours` group with `monday` … `sunday` text fields. Imported by the Company global.

## Notes

- Presence-driven: a filled day renders, an empty one hides; no days filled means no table. Type "Gesloten" for a closed day so the week stays complete.
- The day is a row header, so screen readers announce each value with its day.
- The day names and the caption are translated: the day key is capitalised into the English source string (`monday` → "Monday") and passed to `{{ trans }}`, and the caption is "Opening hours"; the Dutch ("Maandag", "Openingstijden") lives in `lang/nl.json`. The hours themselves are shown as typed.
- `table` takes its hours as a param, so a site with its own locations collection can pass each entry's `opening_hours` group to the same partial.
