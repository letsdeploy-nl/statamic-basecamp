# Button

A pill-shaped link button in three variants, and the loop that renders a row of them. It shows up in section headers, the hero and page header, Bard `buttons` sets and the header actions.

## Usage

```antlers
{{ partial src="core/button/buttons" /}}
```

renders every row of a `buttons` grid in scope. A single link button, with the `basecamp::core.button` fields in scope:

```antlers
{{ partial src="core/button/button" }}
```

## Files

- `resources/views/core/button/_button.antlers.html` — one `<a data-variant="{variant}">` with its `href` from the `{{ href }}` tag (or a `<button type="submit">` with `submit="true"`, no href/target) around the slot: whatever the caller puts inside — text, an inline `<svg>` icon before or after it — is the button's content. No `title` param.
- `resources/views/core/button/_buttons.antlers.html` — loops `{{ buttons }}` and renders `core/button/button` for each row, passing the row's `prefix_icon`, `title` and `suffix_icon` as the slot.
- Styling — there is no stylesheet: the Tailwind utilities sit on the `<a>` / `<button>` in `_button.antlers.html` (the same list on both). They use the button's own tokens from `resources/css/theme.css`, `--color-button` / `--color-button-foreground` (`bg-button` / `text-button-foreground`: the primary fill, ships green, deliberately separate from `--color-primary`; `--color-button` is a `light-dark()` pair, slightly lighter in dark mode). The base is `rounded-button` (the `--radius-button` token: a pill by default), icons sized `h-4 w-4` (`[&_svg]:`), `gap-3` between icon and text. The variant is picked by `data-[variant=…]:` utilities: `primary` (the `button` token fill; hover is `bg-button-hover`, the `--color-button-hover` token: the fill mixed 15% towards its foreground, so it stays opaque on a hero image where a transparent hover would let the photo through), `outline` (bordered) and `ghost` (no padding, underlined text; the underline sits on the button and never draws under the icon). Outline and ghost set no text color of their own: they inherit the surrounding foreground, and outline draws its border and hover tint from `currentColor` (`border-current/20`, `hover:bg-current/10`), so both stay legible on dark bands, the header and the footer without per-variant rules.
- `resources/fieldsets/core/button.yaml` — fieldset `basecamp::core.button`: `title`, a `show_controls` revealer, and behind it `variant` (`primary` default, `outline`, `ghost`), `link_type` (`entry` default, `url`, `tel`, `email`, `whatsapp`), `url`, `entry`, `target` (`_self` | `_blank`), `prefix_icon` and `suffix_icon` (Font Awesome icon pickers).
- `resources/fieldsets/core/buttons.yaml` — fieldset `basecamp::core.buttons`: a `buttons` grid importing `basecamp::core.button`.
- `src/Tags/Href.php` — the `{{ href }}` tag, shared by everything that renders a `basecamp::core.button` or `basecamp::core.link`.
- `resources/fieldsets/core/link.yaml` — fieldset `basecamp::core.link`, a plain link (no button styling): `link_type` (`entry` default, `url`, `tel`, `email`, `whatsapp` — the same keys as `basecamp::core.button`), `label`, `url`, `entry`. Imported by the labels and asset-with-links sections and the Brand (badges) and Floating action globals.

## Notes

- `{{ href }}` builds the href from `link_type`, `url` and `entry` — read from the scope, or passed as params (`{{ href link_type="tel" :url="phone" }}`): `tel` strips everything but digits and `+` from `url` and prefixes `tel:`; `email` prefixes `mailto:`; `whatsapp` strips everything but digits and links to `https://wa.me/{digits}`; `url` uses `url` as is; `entry` (or no type) uses the picked entry's URL, falling back to `url`. Editors can type a phone number in any format.
- `{{ href:target }}` gives the `target` field when it is set; otherwise `_blank` for `url` and `whatsapp` links and `_self` for the rest. The places that render a `basecamp::core.link` (which has no `target` field) use it: badges, labels, the floating action and the media list item. The button itself does not: it prints its own `target` field or param, `_self` when empty.
- Both fieldsets use the same link type keys. Content saved with the link fieldset's former `mail` key still works: the tag reads it as `email`.
- `variant` falls back to `primary` and `target` to `_self` when empty.
- `title` and `url` allow Antlers.
- Templates render a one-off button as a pair: the slot is the content (text, plus an icon before or after it wherever you put it), the other fields are partial parameters:

  ```antlers
  {{ partial src="core/button/button" variant="outline" link_type="whatsapp" :url="contact:whatsapp" }}
      <svg aria-hidden="true" viewBox="0 0 640 640">…</svg>
      WhatsApp
  {{ /partial }}
  ```

  `{{ partial src="core/button/button" submit="true" }}{{ trans key="Send" }}{{ /partial }}` is the form's submit.
- The `basecamp::core.button` fieldset still has a `title` field — it is where editors type the label — but the partial never reads it. Every place that renders a button from content passes it, with the icons around it, as the slot: `{{ partial src="core/button/button" }}{{ prefix_icon }}{{ title }}{{ suffix_icon }}{{ /partial }}` (`_buttons`, the hero overlay, `cta` groups in `location_hours` and the location card, the header actions).

- Close non-pair partial calls (e.g. `{{ partial src="core/button/buttons" /}}`) with `/}}`: otherwise Antlers pairs them with a later `{{ /partial }}` in the same template and swallows everything in between.
- `{{ href }}` parses Antlers in a field that allows it (`url` has `antlers: true` in `basecamp::core.button` and `basecamp::core.link`) before building the link, so a URL of `{{ business_profile:contact:phone }}` with link type Tel gives `tel:` plus the number. A value passed as a param is used as given.

## Uses

- None. Other components render it: `section_header`, `bard`, `hero`, `page_header`, the header actions (dispatched as `core/{type}/{type}`), the `form` section (WhatsApp and submit buttons) and the `testimonial` component ("Continue reading").
- On the primary band and the page header the button takes `--color-button-on-primary` / `--color-button-on-page-header` (see `core/surface`); the view is the same everywhere.
- The label stays on one line from `sm` up (`sm:whitespace-nowrap`) and the icon never shrinks (`[&_svg]:shrink-0`): an icon file without `width`/`height` attributes otherwise let some browsers size the button too narrow, wrapping a two-word label. Below `sm` a long label may wrap so it can't overflow the screen.
- `floating_action` uses the `--color-button` tokens for its labelled pill; they live in `theme.css`, so deleting `button` doesn't affect it.
