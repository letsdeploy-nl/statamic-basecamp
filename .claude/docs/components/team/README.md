# Team

The people behind the business: one entry per person, with a name, a photo, a role and a short text. A team member is who an article is written by, who a form goes to and who works at a business profile. Every site has the collection; a one-person business has one member.

## Usage

`php artisan vendor:publish --tag=basecamp-site` publishes the `team` collection and its blueprint. Create an entry per person. Nothing has to be configured to use them:

- **Article author** — the `author` field of `basecamp::entry.article` picks one member; `articles/show` prints their photo and name in the meta line, their name and role in the card beside the article, and `json_ld:article` names them.
- **Form receiver** — the `receiver` field of the Form section picks one member; their photo and name sit above the form.
- **A business profile's team** — the profile's `team` field picks its members; the `profile` card lists their names.
- **A team overview** — a Cards section with Source → Collection → Team. The default card shows the photo, the name, the role and the short text.

A field hands the view the member as an entry, so a view reads it as any entry:

```antlers
{{ author }}
    {{ title }} {{ role }} {{ featured_image }}
{{ /author }}
```

## Fields

`basecamp::entry.team_member`, on top of the entry's `title` (the person's name, labelled "Name" in the blueprint):

- `role` — optional, such as a job title. Shown under the name.

The published blueprint adds the Listing card (`basecamp::entry.card`: `featured_image` is the person's photo, `excerpt` the short text about them), the page builder (only used when members have pages) and the entry settings.

## Files

- `resources/fieldsets/entry/team_member.yaml` — the fieldset above.
- `stubs/site/content/collections/team.yaml` — the collection: orderable (`structure`, `max_depth: 1`), no `route`.
- `stubs/site/resources/blueprints/collections/team/member.yaml` — the blueprint (`member`).
- `resources/fieldsets/entry/article.yaml` — `author`: an `entries` field on `team`, one member.
- `resources/fieldsets/sections/form.yaml` — `receiver`: an `entries` field on `team`, one member.
- `resources/fieldsets/entry/business_profile.yaml` — `team` (an `entries` field on `team`) and `team_label`.
- Rendered by `components/article/_meta`, `components/article/_author`, `sections/form/_fields`, `components/card/variants/_default` (the `role` line) and `components/card/variants/_profile` (the team line). `src/Tags/JsonLd.php` reads the author for `article()`.

## Notes

- **A team member is not a user.** Users are for logging in to the control panel and nothing else. A person shown on the site is a team entry, because Statamic needs Pro for more than one user, someone who never logs in should not have an account, and a user has one photo while a multisite brand may want its own.
- **The photo is `featured_image`**, the Listing card's image, not a separate avatar field: the same image is the card's picture in a team overview and the round photo beside an article or above a form. The views crop it to a square around the asset's focal point.
- **The role shows in three places**: under the name on a default card, under the name in the article's author card, and under the receiver's name above a form when the section has no `receiver_note`. The article's meta line shows the name only.
- **The default card prints `role` for any entry that has one**, not only for team members; the field name is the contract.
- **Pages are optional.** The collection ships without a `route`, so a member has no URL and a card in a team overview is not a link. A site whose team members have pages adds a `route` (`'team/{slug}'`) and builds them with the member's page builder.
- **Multisite.** Members are per site: list the sites on the collection like any other. The same person is then an entry per site, each with its own photo and role.
- **Order.** The collection is orderable; a Cards section lists the members in that order.
- A business profile lists its members' names as one line ("Team: Esther, Marit & Sophie"); `team_label` replaces the word "Team". The names are not links.
- Presence-driven: an article without an author has no name in its meta line, a form without a receiver has no person above it, a member without a photo or role simply shows less.

## Uses

- `card` — `basecamp::entry.card` and the default card.
- `page_builder`, `image`.
