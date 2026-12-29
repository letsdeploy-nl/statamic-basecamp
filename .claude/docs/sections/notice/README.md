# Notice

A highlighted message in a narrow column: a tinted, bordered box with an icon, an optional bold title and short rich text. For page notes, success messages, warnings or errors.

## Usage

It ships in the page builder as the `notice` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `notice_variant` — `primary`, `secondary`, `info` (default), `success`, `warning` or `error`; picks the colors and the icon. `primary` and `secondary` are a solid box in the brand's surface colours, for a note that should belong to the site and not read as a status.
- `title` — optional bold first line.
- `text` — short rich text: bold, italic and links only.

Plus the shared section settings. There is no section header: the notice is the content.

## Files

- `resources/views/sections/notice/_notice.antlers.html` — wraps the box in `core/section/section` with `content_width="narrow"` and dispatches the icon by variant. The box carries `data-variant` and one `data-[variant=…]:` border/background pair per variant.
- `resources/views/sections/notice/icons/_{primary|secondary|info|success|warning|error}.antlers.html` — one per variant (`primary` and `secondary` are copies of `info`): the icon (`circle-info`, `circle-check`, `triangle-exclamation`, `circle-exclamation`) in its variant's colour, plus a visually hidden label ("Information:", "Success:", "Please note:", "Error:").
- `resources/fieldsets/sections/notice.yaml` — the set fieldset (`import: basecamp::sections.notice`).
- No stylesheet: the views carry their Tailwind utilities.

## Notes

- The `primary` box is `data-surface="primary"`, so a link inside it takes the on-primary colours (see `core/surface`).

- Colors come from the `info`, `success`, `warning` and `destructive` tokens in `resources/css/theme.css` (border at 40%, background at 10%, icon at full strength), so the notice follows dark mode and rebranding with no colours of its own. `info` was added for this component.
- The visually hidden label means the message's meaning is not carried by color alone; the icon itself is `aria-hidden`.
- The box is static content, so it is not a live region (`role="alert"`/`status`); use it for page notes, not for messages that appear after an action.
- The four labels are English source strings in `{{ trans }}`, translated through `lang/nl.json` ("Informatie", "Succes", "Let op", "Fout"); the colon is in the template.

## Uses

- `core/section`.
- Nothing outside its folder: the four icons are inline svg in `icons/_{variant}`.
