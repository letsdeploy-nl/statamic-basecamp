# Button

A pill-shaped link button in three variants, and the loop that renders a row of them. It shows up in section headers, the hero and page header, Bard `buttons` sets and the header actions.

## Usage

```antlers
{{ partial src="core/button/buttons" /}}
```

renders every row of a `buttons` grid in scope. A single link button, with the `core.button` fields in scope:

```antlers
{{ partial src="core/button/button" }}
```

## Files

- `resources/views/core/button/_button.antlers.html` — one `<a class="button button--variant-{variant}">` (or a `<button type="submit">` with `submit="true"`, no href/target) around the slot: whatever the caller puts inside — text, an inline `<svg>` icon before or after it — is the button's content. No `title` param.
- `resources/views/core/button/_buttons.antlers.html` — loops `{{ buttons }}` and renders `core/button/button` for each row, passing the row's `prefix_icon`, `title` and `suffix_icon` as the slot.
- `resources/css/core/button/button.css` — uses the button's own tokens from `resources/css/theme.css`, `--color-button` / `--color-button-foreground` (`bg-button` / `text-button-foreground`: the primary fill, ships green, deliberately separate from `--color-primary`; `--color-button` is a `light-dark()` pair, slightly lighter in dark mode). Block `.button` (icons sized `h-4 w-4`, `gap-3` between icon and text) with `--variant-primary` (the `button` token fill), `--variant-outline` (bordered) and `--variant-ghost` (no padding, underlined text; the underline sits on the button and never draws under the icon). Outline and ghost set no text color of their own: they inherit the surrounding foreground, and outline draws its border and hover tint from `currentColor` (`border-current/20`, `hover:bg-current/10`), so both stay legible on dark bands, the header and the footer without per-variant rules.
- `resources/fieldsets/core/button.yaml` — fieldset `core.button`: `title`, a `show_controls` revealer, and behind it `variant` (`primary` default, `outline`, `ghost`), `link_type` (`entry` default, `url`, `tel`, `email`, `whatsapp`), `url`, `entry`, `target` (`_self` | `_blank`), `prefix_icon` and `suffix_icon` (Font Awesome icon pickers).
- `resources/fieldsets/core/buttons.yaml` — fieldset `core.buttons`: a `buttons` grid importing `core.button`.
- `resources/fieldsets/core/link.yaml` — fieldset `core.link`, a plain link (no button styling): `link_type` (`entry` default, `url`, `mail`, `tel`), `label`, `url`, `entry`. Imported by the labels and asset-with-links sections and the Company and Floating action globals.

## Notes

- The href is built from `link_type`: `tel` strips everything but digits and `+` from `url` and prefixes `tel:`; `email` prefixes `mailto:`; `whatsapp` strips everything but digits and links to `https://wa.me/{digits}`; otherwise it uses `url`, falling back to the picked entry's URL.
- The link type keys differ between the two fieldsets: `email` in `core.button`, `mail` in `core.link`.
- `variant` falls back to `primary` and `target` to `_self` when empty.
- `title` and `url` allow Antlers.
- Templates render a one-off button as a pair: the slot is the content (text, plus an icon before or after it wherever you put it), the other fields are partial parameters:

  ```antlers
  {{ partial src="core/button/button" variant="outline" link_type="whatsapp" :url="contact:whatsapp" }}
      <svg aria-hidden="true" viewBox="0 0 640 640">…</svg>
      WhatsApp
  {{ /partial }}
  ```

  `{{ partial src="core/button/button" submit="true" }}Versturen{{ /partial }}` is the form's submit.
- The `core.button` fieldset still has a `title` field — it is where editors type the label — but the partial never reads it. Every place that renders a button from content passes it, with the icons around it, as the slot: `{{ partial src="core/button/button" }}{{ prefix_icon }}{{ title }}{{ suffix_icon }}{{ /partial }}` (`_buttons`, the hero overlay, `cta` groups in `location_hours` and the location card, the header actions).

- Close non-pair partial calls (e.g. `{{ partial src="core/button/buttons" /}}`) with `/}}`: otherwise Antlers pairs them with a later `{{ /partial }}` in the same template and swallows everything in between.

## Uses

- None. Other components render it: `section_header`, `bard`, `hero`, `page_header`, the header actions (dispatched as `core/{type}/{type}`), the `form` section (WhatsApp and submit buttons) and the `testimonial` component ("Verder lezen").
- `floating_action` uses the `--color-button` tokens for its `--variant-button` pill; they live in `theme.css`, so deleting `button` doesn't affect it.
