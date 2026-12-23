# Notice

A highlighted message in a narrow column: a tinted, bordered box with an icon, an optional bold title and short rich text. For page notes, success messages, warnings or errors.

## Usage

It ships in the page builder as the `notice` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors.

## Fields

- `notice_variant` — `info` (default), `success`, `warning` or `error`; picks the colors and the icon.
- `title` — optional bold first line.
- `text` — short rich text: bold, italic and links only.

Plus the shared section settings. There is no section header: the notice is the content.

## Files

- `resources/views/sections/notice/_notice.antlers.html` — wraps the box in `core/section/section` with `content_width="narrow"` and dispatches the icon by variant.
- `resources/views/sections/notice/icons/_{info|success|warning|error}.antlers.html` — one per variant: the icon (`circle-info`, `circle-check`, `triangle-exclamation`, `circle-exclamation`) plus a visually hidden label ("Informatie:", "Gelukt:", "Let op:", "Fout:").
- `resources/fieldsets/sections/notice.yaml` — the set fieldset (`import: sections.notice`).
- `resources/css/sections/notice/notice.css` — BEM block `.notice` with `__icon`, `__label`, `__body`, `__title`, `__text`, and `--variant-info|success|warning|error`.

## Notes

- Colors come from the `info`, `success`, `warning` and `destructive` tokens in `resources/css/theme.css` (border at 40%, background at 10%, icon at full strength), so the notice follows dark mode and rebranding with no rules of its own. `info` was added for this component.
- The visually hidden label means the message's meaning is not carried by color alone; the icon itself is `aria-hidden`.
- The box is static content, so it is not a live region (`role="alert"`/`status`); use it for page notes, not for messages that appear after an action.
- The variant UI strings are hard-coded Dutch.

## Uses

- `core/section`.
- The `circle-info`, `circle-check`, `triangle-exclamation` and `circle-exclamation` icons in `resources/svg`.
