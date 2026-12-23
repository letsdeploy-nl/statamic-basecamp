# Floating action

A single button pinned to the bottom-right corner of every page (unless an entry hides it): either a round WhatsApp icon button or a labelled pill with your own icon and link.

## Usage

```antlers
{{ partial src="shell/floating_action/floating_action" /}}
```

You don't add this yourself: the footer renders it once, right after the `<footer>`, so it shows on every page that uses the starter layout. `floating-action.css` is in the `basecamp.css` entry.

Editors configure it in the Floating action global. `type` picks the variant (`whatsapp` by default, or `button`). Per entry, the "Hide floating button" toggle (`hide_floating_action`) in the sidebar turns it off for that page.

## Files

- `resources/views/shell/floating_action/_floating_action.antlers.html` renders one `<a class="floating-action">`. With `type` set to `button`, it renders the `floating_action:button` group as a pill. Otherwise it renders the WhatsApp button.
- `resources/css/shell/floating_action/floating-action.css` holds `.floating-action` (fixed `right-3 bottom-3`, `z-20` so it stays under the sticky header (`z-30`) and its mobile menu, shadow) and the modifiers `--variant-whatsapp` (a 16×16 round button on the `--color-whatsapp` / `--color-whatsapp-foreground` tokens in `resources/css/theme.css`) and `--variant-button` (a rounded pill on the `button` color tokens). It also has the elements `__icon` and `__label` (`whitespace-nowrap`).
- Related files outside the folder:
  - `resources/blueprints/globals/floating_action.yaml` defines the Floating action global. Its `type` field is a button group (`whatsapp` | `button`). Its `button` group has the fields `import: core.link` and `icon` (an icon field from the `site` set) and only shows when `type` is `button`.
  - `resources/fieldsets/shell/floating_action.yaml` holds the `hide_floating_action` toggle (default off), imported in the sidebar of the page and article blueprints. Import it into any other routed collection's blueprint to get the toggle there.
  - `content/globals/floating_action.yaml` is the global set file. The CP needs it for the global to appear.

## Notes

- The variant is set by the global. With no Floating action global, or with `type` left at `whatsapp`, you get the WhatsApp branch. That branch reads `company:contact:whatsapp` and renders nothing when it is empty.
- WhatsApp link: the template strips every non-digit from the number and links to `https://wa.me/{digits}` in a new tab. The link is icon-only, so it carries `aria-label="WhatsApp"`. The icon is `<svg aria-hidden="true" viewBox="0 0 16 16" fill="currentColor">…</svg>` from `resources/svg`.
- The custom button builds its `href` from the link fieldset's `link_type`:
  - `tel` gives `tel:`, with everything except digits and `+` stripped.
  - `mail` gives `mailto:`.
  - `entry` gives the linked entry's URL.
  - Any other value uses `url` as-is.
- Only `link_type: url` opens in a new tab (`_blank`). The others use `_self`.
- The pill shows the link's `label`, and `icon` when one is set.
- The custom button hides itself on the entry it links to (`link_type: entry` and `entry:id == page:id`), so an "Afspraak maken" button doesn't show on the booking page itself.

## Uses

- `theme` — the `--color-whatsapp` and `--color-button` tokens.
- The Company global: the WhatsApp variant reads `company:contact:whatsapp` (from `components.contact_details`).
- `core.link` (fieldset): the custom button's `link_type`, `label`, `url` and `entry` fields.
