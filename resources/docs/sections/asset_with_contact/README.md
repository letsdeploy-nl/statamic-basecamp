# Asset with contact

An image beside a list of contact links (call, WhatsApp, mail — email last) pulled from the Company global. Image takes 3/5 and the list 2/5 of the width on `md+`.

## Usage

It ships in the page builder as the `asset_with_contact` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). Fill in the phone, email and/or WhatsApp number in the Company global.

## Fields

- `image` — one image (assets container `assets`).

Plus the shared section header and section settings. The links themselves have no fields here; they come from the Company global.

## Files

- `resources/views/sections/asset_with_contact/_asset_with_contact.antlers.html` — wraps the body in `core/section/section` and renders `components/media_list/media_list` (the image and the list) with the Company links as its slot.
- `resources/views/sections/asset_with_contact/_links.antlers.html` — renders each filled contact channel as a `components/media_list/item` row: the action label ("Call us") with the number or address itself underneath as `meta`, so visitors who can't call or mail from their device can still read and copy it. Param: `:source`, a `contact` group (the addon passes `company:contact`).
- `resources/fieldsets/sections/asset_with_contact.yaml` — the set fieldset (`import: basecamp::sections.asset_with_contact`).
- No CSS of its own: the markup and styling are the `media_list` component's (its utilities are inline in the `media_list` views).

## Notes

- The rows read "Call us", "WhatsApp" and "Email us" (in that order); a channel that is not filled in gets no row.
- The links are built by the shared `{{ href }}` tag from the `link_type` each row passes (`tel`, `whatsapp`, `email`): `tel:` links strip everything except digits and `+`; `wa.me` links strip everything except digits. WhatsApp opens in a new tab.
- The image honours the asset's focal point: the template passes `image:src:focus_css` as the `--media-focus` custom property, used as `object-position` (default `50% 50%`).
- "Call us" and "Email us" are English source strings, translated through `lang/nl.json` ("Bel ons", "Mail ons").

## Uses

- `media_list` — the image, the list and each row.
- The Company global's `contact` group (`basecamp::components.contact_details`).
