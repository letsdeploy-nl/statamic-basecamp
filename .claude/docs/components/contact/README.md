# Contact

Small contact building blocks — phone/WhatsApp/email links (in that order, email last), a postal address, social icons and the KVK/BTW numbers — for a business profile, the Brand global (socials) and the Legal global (KVK/BTW). Rendered by the footer's contact and about columns and the location hours and asset-with-contact sections.

## Usage

```antlers
{{ partial src="components/contact/contact" :source="business_profile:contact" /}}
{{ partial src="components/contact/address" :source="business_profile:address" /}}
{{ partial src="components/contact/socials" /}}
{{ partial src="components/contact/business_ids" /}}
```

`contact` takes a group of `phone`, `email` and `whatsapp` as `source`; `address` takes an `address` group as `source`. Both render nothing without it. The addon passes a business profile's groups: the main profile's (`business_profile:contact`) or, inside a loop over the `business_profiles` collection, the entry's own `contact` and `address`. A site can pass any group with the same fields (a team member). `socials` and `business_ids` take no `source`: `socials` always reads the Brand global, `business_ids` the Legal global.

## Files

- `resources/views/components/contact/_contact.antlers.html` — a `<ul>` with `tel:`, `https://wa.me/` and `mailto:` links, each an outline button.
- `resources/views/components/contact/_address.antlers.html` — an `<address>` with street, postal code + city and country lines, wrapped in a link to `maps_url` when set.
- `resources/views/components/contact/_socials.antlers.html` — a `<ul>` of icon links for facebook, instagram, tiktok, youtube, x, linkedin, snapchat, pinterest and reddit, each with an `aria-label`.
- `resources/views/components/contact/_business_ids.antlers.html` — a `<ul>` with "KVK number" and "VAT number".
- No stylesheet: the four views carry their Tailwind utilities inline.
- `resources/fieldsets/components/contact_details.yaml` — fieldset `basecamp::components.contact_details`: `phone`, `email`, `whatsapp`.
- `resources/fieldsets/components/address.yaml` — fieldset `basecamp::components.address`: an `address` group (`street`, `postal_code`, `city`, `country`, `maps_url`).
- `resources/fieldsets/components/socials.yaml` — fieldset `basecamp::components.socials`: a `socials` group, one URL per network above. Imported by the Brand global (brand accounts).
- `resources/fieldsets/entry/business_profile.yaml` — imports `basecamp::components.address` and, in its `contact` group, `basecamp::components.contact_details`.
- `resources/blueprints/globals/brand.yaml` — the Brand global imports `basecamp::components.socials`.
- `resources/blueprints/globals/legal.yaml` — the Legal global: `kvk`, `btw`, `iban`, `registration_date` and a registered `address`. `_business_ids` prints the first two; `iban` and the address are for a site's own documents.

## Notes

- Contact details and the address live on a business profile, the socials on the Brand global, the KVK and VAT numbers on the Legal global.
- `address` has no knowledge of `address_visible`: the view that renders a profile decides whether to call it.
- Presence-driven: a filled value renders, an empty one hides, and a block with nothing to show renders no wrapper at all.
- `business_ids` and `socials` ignore `source`.
- The hrefs are built by the button's `{{ href }}` tag (`src/Tags/Href.php`): the phone `tel:` href keeps only digits and `+`; the WhatsApp link keeps only digits, so editors can type any format.
- "KVK number" and "VAT number" are English source strings, translated through `lang/nl.json` ("KVK-nummer", "BTW-nummer").
- Social, WhatsApp and maps links open in a new tab. The social icons are inline svg in `_socials`.
- **Outline buttons:** each contact way renders through `core/button/button` with `variant="outline"` and the matching `link_type` (`tel`, `email`, `whatsapp`), its inline svg icon (`phone`, `envelope`, `whatsapp`) before the value in the slot. The list stacks them (`flex flex-col items-start`); the location hours card lays them out in a row.
- The WhatsApp button is labelled "WhatsApp", not the number: a `wa.me` number has no spaces or plus sign and reads as noise. Phone and email show their value.
