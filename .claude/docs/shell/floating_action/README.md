# Floating action

A single button pinned to the bottom-right corner of every page (unless an entry hides it): either a round WhatsApp icon button or a labelled pill with your own icon and link.

## Usage

```antlers
{{ partial src="shell/floating_action/floating_action" /}}
```

You don't add this yourself: the footer (and the minimal footer) renders it once, right after the `<footer>`, so it shows on every page that uses the addon's layout. It has no stylesheet: its utilities are in the view.

Editors configure it in the Floating action global. `type` picks the variant (`whatsapp` by default, or `button`). Per entry, the "Hide floating button" toggle (`hide_floating_action`) in the sidebar turns it off for that page.

## Files

- `resources/views/shell/floating_action/_floating_action.antlers.html` renders one `<a>` and carries all its styling as Tailwind utilities. With `type` set to `button`, it renders the `floating_action:button` group as a pill. Otherwise it renders the WhatsApp button. Both links are fixed at `right-3 bottom-3` with a shadow and `z-20`, so they stay under the sticky header (`z-30`) and its mobile menu. The WhatsApp link is a 16×16 round button on the `--color-whatsapp` / `--color-whatsapp-foreground` tokens in `resources/css/theme.css`; the pill uses the `button` color tokens and `rounded-button` (the `--radius-button` token), with a 5×5 icon wrapper and a `whitespace-nowrap` label.
- Related files outside the folder:
  - `resources/blueprints/globals/floating_action.yaml` defines the Floating action global. Its `type` field is a button group (`whatsapp` | `button`). Its `button` group has the fields `import: basecamp::core.link` and `icon` (an icon field, Statamic's built-in icon set) and only shows when `type` is `button`.
  - `resources/fieldsets/entry/settings.yaml` (fieldset `basecamp::entry.settings`) holds the `hide_floating_action` toggle (default off). The page blueprint imports it in its "Entry settings" section; give any other collection's blueprint the same section to offer the toggle there.
  - `stubs/site/content/globals/floating_action.yaml` is the global set file. The CP needs it for the global to appear.

## Notes

- The variant is set by the global. With no Floating action global, or with `type` left at `whatsapp`, you get the WhatsApp branch. That branch reads `business_profile:contact:whatsapp` (the main business profile, or the one being viewed) and renders nothing when it is empty.
- WhatsApp link: `{{ href link_type="whatsapp" :url="business_profile:contact:whatsapp" }}` strips every non-digit from the number and links to `https://wa.me/{digits}`, in a new tab. The link is icon-only, so it carries `aria-label="WhatsApp"`. The icon is an inline `<svg aria-hidden="true">`.
- The custom button gets its `href` from the shared `{{ href }}` tag (`src/Tags/Href.php`, see `core/button`), which follows the link fieldset's `link_type`:
  - `tel` gives `tel:`, with everything except digits and `+` stripped.
  - `email` gives `mailto:`.
  - `whatsapp` gives `https://wa.me/{digits}`.
  - `entry` gives the linked entry's URL.
  - `url` uses `url` as-is.
- Its `target` is `{{ href:target }}`: `url` and `whatsapp` links open in a new tab (`_blank`). The others use `_self`.
- The pill shows the link's `label`, and `icon` when one is set.
- The custom button hides itself on the entry it links to (`link_type: entry` and `entry:id == page:id`), so an "Afspraak maken" button doesn't show on the booking page itself.

## Uses

- `theme` — the `--color-whatsapp`, `--color-button` and `--radius-button` tokens.
- The `{{ href }}` tag (`src/Tags/Href.php`) — both links.
- `business_profile` — the WhatsApp variant reads `business_profile:contact:whatsapp` (from `basecamp::components.contact_details`).
- `basecamp::core.link` (fieldset): the custom button's `link_type`, `label`, `url` and `entry` fields.
