# Business profile

How customers reach the business: a name, an address that can be hidden, contact details, opening hours, a note and a button. One entry per place the business can be reached; every site has at least one. It replaces the contact, address and opening-hours part of the former Company global.

## Usage

`php artisan vendor:publish --tag=basecamp-site` publishes the `business_profiles` collection and its blueprint. Create one entry for a business with one address (or none), one per location for a business with several. Nothing renders contact details, an address or opening hours until a profile exists.

Views read a profile in one of two ways:

```antlers
{{ business_profile:contact:whatsapp }}

{{ if has_business_profiles }}
    {{ collection:business_profiles as="profiles" }}
        {{ profiles }}
            {{ partial src="components/contact/address" :source="address" /}}
            {{ partial src="components/opening_hours/table" :hours="opening_hours" /}}
        {{ /profiles }}
    {{ /collection:business_profiles }}
{{ /if }}
```

- `business_profile` is for a place that needs exactly one: the floating WhatsApp button, the form's WhatsApp button, the minimal footer's address, the rich-text opening-hours block.
- The collection loop is for a place that shows them all: the location-hours and asset-with-contact sections, the footer's contact and opening-hours columns, a Cards section with the `profile` variant.

## Fields

`basecamp::entry.business_profile`, on top of the entry's `title` (the name of the business, or of the location when there are several):

- `address_visible` — toggle, default on, labelled "Show address to customers". Off for a business customers cannot visit.
- `address` — `basecamp::components.address` (`street`, `postal_code`, `city`, `country`, `maps_url`).
- `contact` — a group of `basecamp::components.contact_details` (`phone`, `email`, `whatsapp`).
- `opening_hours` — `basecamp::components.opening_hours` (`monday` … `sunday`).
- `note` — one practical line, such as where to park.
- `team` — the team members who work here (entries of the `team` collection), and `team_label`, the word before their names (default the translated "Team"). Listed on the `profile` card.
- `cta` — a `basecamp::core.button` group, such as a booking link.

The published blueprint adds the Listing card (`featured_image` is the image shown with the profile), the page builder (only used when profiles have pages) and the entry settings.

## Files

- `resources/fieldsets/entry/business_profile.yaml` — the fieldset above.
- `stubs/site/content/collections/business_profiles.yaml` — the collection: orderable (`structure`, `max_depth: 1`), no `route`.
- `stubs/site/resources/blueprints/collections/business_profiles/business_profile.yaml` — the blueprint.
- `src/ServiceProvider.php` — `bootBusinessProfiles()` sets `has_business_profiles` and `business_profile` on the cascade.
- `resources/views/components/card/variants/_profile.antlers.html` — the `profile` card: image, name, address, note, `card_meta`, the team line, the profile's button and a link to its page.
- Rendered by `sections/location_hours`, `sections/asset_with_contact`, `shell/footer/columns/_contact`, `shell/footer/columns/_opening_hours`, `shell/footer/_minimal`, `shell/floating_action`, `sections/form/_fields` and `components/opening_hours/_opening_hours`.

## Notes

- **The Company global no longer exists.** Its fields went three ways:

  | Was on Company | Is now | Read as |
  | --- | --- | --- |
  | `contact`, `address`, `opening_hours` | a business profile entry | `business_profile:contact`, or the entry's own `contact` inside the collection loop |
  | `info`, `socials`, `badges`, `usps` | the Brand global | `brand:info`, `brand:socials`, `brand:badges`, `brand:usps` |
  | `kvk`, `btw`, `registration_date` | the Legal global | `legal:kvk`, `legal:btw`, `legal:registration_date` |

  Legal also has `iban` (`legal:iban`) and a registered `address` (`legal:address`, the same fields as a profile's address): no view prints either; they are there for a site's own documents, such as invoices. A business that hides its address on the site (`address_visible` off, or no address on the profile) still has an address to put on an invoice.

- **The name.** The unit is Google's Business Profile (Bedrijfsprofiel): one per place a business can be reached, whether or not customers can come there. The toggle is Google's "Show business address to customers". "Location" would be wrong for a business with opening hours and no premises.
- **The main profile** is the first in the collection's order for the current site (drag to reorder in the control panel; the order is the collection's tree). `business_profile` is that entry, except on a profile's own page, where it is the profile being viewed.
- **One or several, same code.** Every view loops the collection. With one profile a section renders as a single card, list or column; with several the location-hours section gets a tab per profile, asset-with-contact a row per profile and the footer columns a block per profile. There is no setting that switches modes.
- **`address_visible`.** Off hides the address (and with it the route link) wherever a profile is shown, and the opening-hours heading reads "Reachable" instead of "Opening hours" in the footer. The value is read plainly, so an entry must store it: `true` or `false`, never absent (a missing value counts as off). The blueprint default covers entries made in the control panel; a migration writes it.
- **Pages are optional.** The collection ships without a `route`, so a profile has no URL. A site whose locations have pages adds a `route` (`'kapsalon-{slug}'`) and builds them with the profile's page builder. Views link to a profile only when it has a `url`.
- **Multisite.** Profiles are per site: list the sites on the collection like any other, and each site has its own entries and its own main profile. The collection tag and the cascade variable both follow the current site.
- **Emails and PDFs** render outside the page cascade, so `business_profile` may be missing there. Use the collection tag: `{{ collection:business_profiles limit="1" }}{{ contact:phone }}{{ /collection:business_profiles }}`.
- **`has_business_profiles`** is false until the collection exists. `{{ collection:business_profiles }}` throws for a missing collection, so every loop is wrapped in it.
- **The team** is a line of names on the `profile` card only ("Team: Esther, Marit & Sophie"); the location-hours card and the footer don't print it. See `components/team`.
- **With several profiles** the footer's contact column prints the Legal global's KVK/BTW numbers once, after the list; with one profile they sit directly under its address. The asset-with-contact rows are labelled "Call {name}", "WhatsApp {name}" and "Email {name}".
- A site adds its own fields to a profile (a price range, a booking system id) in its copy of the blueprint; the addon's views ignore them. For one extra line on the card, fill `card_meta` (the Listing card's detail field, or a computed value).
- Presence-driven like the contact components: an empty address, contact group, hours table, note or button is simply absent.

## Uses

- `contact` — `address` and `contact`.
- `opening_hours` — `table`.
- `button`, `image`, `card`.
- `team` — the profile's members.
