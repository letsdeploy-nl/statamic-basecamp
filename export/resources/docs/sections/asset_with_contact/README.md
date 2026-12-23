# Asset with contact

An image beside a list of contact links (call, WhatsApp, mail — email last) pulled from the Company global. Image takes 3/5 and the list 2/5 of the width on `md+`.

## Usage

It ships in the page builder as the `asset_with_contact` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors. Fill in the phone, email and/or WhatsApp number in the Company global, and per location only where a location has its own.

## Fields

- `image` — responsive image (assets container `assets`, no breakpoints or ratio picker).

Plus the shared section header and section settings. The links themselves have no fields here; they come from the Company global.

## Files

- `resources/views/sections/asset_with_contact/_asset_with_contact.antlers.html` — wraps the body in `core/section/section`; renders the image, then the Company links and — when the Locations collection exists (`has_locations`) — each location's own links.
- `resources/views/sections/asset_with_contact/_links.antlers.html` — renders the resolved contact channels as list rows: the action label ("Bel ons") with the number or address itself underneath, so visitors who can't call or mail from their device can still read and copy it. Params: `:source` (a `contact` group: `company:contact` or a location's) and `:prefix` (optional label prefix, e.g. a location name).
- `resources/fieldsets/sections/asset_with_contact.yaml` — the set fieldset (`import: sections.asset_with_contact`).
- `resources/css/sections/asset_with_contact/asset-with-contact.css` — BEM block `.asset-with-contact` with `__media`, `__image`, `__list`, `__item`, `__link`, `__text`, `__label`, `__value`, `__icon`; no modifiers.

## Notes

- The Company links come first, unlabelled ("Bel ons", "WhatsApp", "Mail ons"). Then every location with contact details of its own adds those, labelled with its name ("Bel {name}", "WhatsApp {name}", "Mail {name}"). No fallback here: a location row only shows the fields that location fills, so the Company number is never repeated.
- A channel is only rendered when its source has it.
- `tel:` links strip everything except digits and `+`; `wa.me` links strip everything except digits (`regex_replace('[^0-9]', '')`). WhatsApp opens in a new tab.
- The image honours the asset's focal point: the template passes `image:src:focus_css` as the `--media-focus` custom property, used as `object-position` (default `50% 50%`).
- Link labels are hard-coded Dutch.

## Uses

- The Company global's `contact` group, and (optional) each location's `contact` group — both `components.contact_details`.
