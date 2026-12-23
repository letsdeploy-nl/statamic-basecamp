# Contact

Small contact building blocks — phone/WhatsApp/email links (in that order, email last), a postal address, social icons and the KVK/BTW numbers — read from the Company global, optionally overridden per location. Rendered by the footer's contact, locations and about columns.

## Usage

```antlers
{{ partial src="components/contact/contact" /}}
{{ partial src="components/contact/contact" :source="contact" /}}
{{ partial src="components/contact/address" :source="address" /}}
{{ partial src="components/contact/socials" /}}
{{ partial src="components/contact/business_ids" /}}
```

`contact` takes a `contact` group as `source` (phone, email, WhatsApp) and an optional `fallback` group, read per field (`source:phone ?? fallback:phone`): business-wide spots pass `:source="company:contact"`, location-bound spots pass `:source="contact" :fallback="company:contact"`. `address` takes a location's `address` group as `source` and renders nothing without it. `socials` takes no `source`: it always shows the brand socials from the Company global.

## Files

- `resources/views/components/contact/_contact.antlers.html` — `<ul class="contact">` with `tel:`, `mailto:` and `https://wa.me/` links.
- `resources/views/components/contact/_address.antlers.html` — `<address class="address">` with street, postal code + city and country lines, wrapped in a link to `maps_url` when set.
- `resources/views/components/contact/_socials.antlers.html` — `<ul class="socials">` of icon links for facebook, instagram, tiktok, youtube, x, linkedin, snapchat, pinterest and reddit, each with an `aria-label`.
- `resources/views/components/contact/_business_ids.antlers.html` — `<ul class="business-ids">` with "KVK-nummer" and "BTW-nummer".
- `resources/css/components/contact/contact.css` — BEM blocks `.contact` (`__link`, `__location-name`), `.address` (`__link`, `__line`), `.socials` (`__item`, `__link`, `__icon`), `.business-ids` (`__item`). No modifiers.
- `resources/fieldsets/components/contact_details.yaml` — fieldset `components.contact_details`: `phone`, `email`, `whatsapp`.
- `resources/fieldsets/components/address.yaml` — fieldset `components.address`: an `address` group (`street`, `postal_code`, `city`, `country`, `maps_url`).
- `resources/fieldsets/components/socials.yaml` — fieldset `components.socials`: a `socials` group, one URL per network above. Used by the Company global (brand accounts).
- `resources/blueprints/globals/company.yaml` — the Company global: `contact` (a group importing `components.contact_details`), brand `socials` (`components.socials`), `kvk` and `btw`.
- `resources/blueprints/collections/locations/location.yaml` — each location has two sections: Contact (an optional `contact` group importing `components.contact_details`, overriding the Company details per field) and Address (`components.address`).

## Notes

- Contact details belong to the Company global; a location's `contact` only overrides them where the template passes the fallback. Addresses exist only on locations, socials only on the Company global.
- Presence-driven: a filled value renders, an empty one hides, and a block with nothing to show renders no wrapper at all.
- `business_ids` is company-level only and ignores `source`; KVK/BTW are never per location.
- The phone `tel:` href keeps only digits and `+`; the WhatsApp link keeps only digits (`regex_replace('[^0-9]', '')`, POSIX, no delimiters), so editors can type any format.
- Social, WhatsApp and maps links open in a new tab. The social icons are the `facebook`, `instagram`, … svgs in `resources/svg`.
- **Outline buttons:** each contact way renders through `core/button/button` with `variant="outline"` and the matching `link_type` (`tel`, `email`, `whatsapp`), its icon from `resources/svg` (`phone`, `envelope`, `whatsapp`) before the value in the slot. The list (`.contact`) stacks them; the location hours card lays them out in a row.
