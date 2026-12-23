# Contact

Small contact building blocks — phone/WhatsApp/email links (in that order, email last), a postal address, social icons and the KVK/BTW numbers — read from the Company global. Rendered by the footer's contact and about columns and the location hours and asset-with-contact sections.

## Usage

```antlers
{{ partial src="components/contact/contact" :source="company:contact" /}}
{{ partial src="components/contact/address" :source="company:address" /}}
{{ partial src="components/contact/socials" /}}
{{ partial src="components/contact/business_ids" /}}
```

`contact` takes a group of `phone`, `email` and `whatsapp` as `source`; `address` takes an `address` group as `source`. Both render nothing without it. The kit always passes the Company global's groups; the parameter is there so a site can pass another group with the same fields (a location entry, a team member). `socials` and `business_ids` take no `source`: they always read the Company global.

## Files

- `resources/views/components/contact/_contact.antlers.html` — `<ul class="contact">` with `tel:`, `https://wa.me/` and `mailto:` links, each an outline button.
- `resources/views/components/contact/_address.antlers.html` — `<address class="address">` with street, postal code + city and country lines, wrapped in a link to `maps_url` when set.
- `resources/views/components/contact/_socials.antlers.html` — `<ul class="socials">` of icon links for facebook, instagram, tiktok, youtube, x, linkedin, snapchat, pinterest and reddit, each with an `aria-label`.
- `resources/views/components/contact/_business_ids.antlers.html` — `<ul class="business-ids">` with "KVK number" and "VAT number".
- `resources/css/components/contact/contact.css` — BEM blocks `.contact` (`__item`), `.address` (`__link`, `__line`), `.socials` (`__item`, `__link`, `__icon`), `.business-ids` (`__item`). No modifiers.
- `resources/fieldsets/components/contact_details.yaml` — fieldset `components.contact_details`: `phone`, `email`, `whatsapp`.
- `resources/fieldsets/components/address.yaml` — fieldset `components.address`: an `address` group (`street`, `postal_code`, `city`, `country`, `maps_url`).
- `resources/fieldsets/components/socials.yaml` — fieldset `components.socials`: a `socials` group, one URL per network above. Used by the Company global (brand accounts).
- `resources/blueprints/globals/company.yaml` — the Company global: `contact` (a group importing `components.contact_details`), `address` (`components.address`), brand `socials` (`components.socials`), `kvk` and `btw`.

## Notes

- Contact details, the address and the socials all live on the Company global.
- Presence-driven: a filled value renders, an empty one hides, and a block with nothing to show renders no wrapper at all.
- `business_ids` and `socials` ignore `source`.
- The hrefs are built by the button's `{{ href }}` tag (`app/Tags/Href.php`): the phone `tel:` href keeps only digits and `+`; the WhatsApp link keeps only digits, so editors can type any format.
- "KVK number" and "VAT number" are English source strings, translated through `lang/nl.json` ("KVK-nummer", "BTW-nummer").
- Social, WhatsApp and maps links open in a new tab. The social icons are inline svg in `_socials`.
- **Outline buttons:** each contact way renders through `core/button/button` with `variant="outline"` and the matching `link_type` (`tel`, `email`, `whatsapp`), its inline svg icon (`phone`, `envelope`, `whatsapp`) before the value in the slot. The list (`.contact`) stacks them; the location hours card lays them out in a row.
