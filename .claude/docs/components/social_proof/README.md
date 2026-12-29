# Social proof

A Google review summary (stars, review count, Google logo) a row of trust badges (keurmerken) and a list of selling points (USPs). Opt-in per hero or page header, and the badges also as a block in rich text.

## Usage

```antlers
{{ partial src="components/social_proof/social_proof" /}}
{{ partial src="components/social_proof/badges" /}}
{{ partial src="components/social_proof/review_summary" /}}
{{ partial src="components/social_proof/usps" /}}
```

`social_proof` reads `show_reviews`, `show_badges` and `show_usps` from the current context (the hero and page header sets) and renders each part when its toggle is on, all in one row that wraps on narrow screens: review summary, badges, then the selling points, with a thin divider between each part. `core/bard/sets/_badges` renders `badges` directly.

## Files

- `resources/views/components/social_proof/_social_proof.antlers.html` — an `overflow-x-clip` box around a row (`flex-wrap`, `items-center`) of `review_summary`, `badges`, `usps`. The wrapper only renders when at least one enabled part has data. Every part gets a divider in the 48px space on its left through `*:` child utilities on the row: a `::before` line, `w-px h-5` in `current/20`, vertically centred, so all dividers match the review stars' height whatever the badge size.
- `resources/views/components/social_proof/_review_summary.antlers.html` — one star per point of `review:total_score`, the count (":count reviews") and the Google "G" logo.
- `resources/views/components/social_proof/_badges.antlers.html` — loops `brand:badges` (images sized `h-badge`, `md:h-badge-md`: the `--spacing-badge` tokens): a linked image when the badge has an entry or URL (href and target from the `{{ href }}` tag), otherwise a plain image; `alt` and `title` are the badge `label`.
- `resources/views/components/social_proof/_usps.antlers.html` — loops `brand:usps` into a `<ul>` (a `group/usps`), each point an `<li>` with the `check` svg; nothing when the list is empty. The points style themselves from the list's `data-rotating` / `data-fading` attributes and their own `data-active` (`group-data-rotating/usps:not-data-active:opacity-0`).
- `resources/js/components/social_proof/social-proof.js` — the Alpine component `usps`: sets `data-rotating` on the list, then `data-fading` one frame later (so the switch from the row to a single point doesn't animate on load), and moves `data-active` from point to point every 3.5 seconds.
- No stylesheet: the four views carry their Tailwind utilities inline.
- The Review global (`total_score`, `reviews_count`) is not part of this addon: `letsdeploy/statamic-reviews` provides and fills it. Without it the review summary renders nothing.
- `resources/blueprints/globals/brand.yaml` — the Brand global's `badges` grid: `image` (required asset) plus the `basecamp::core.link` fields (`link_type`, `label`, `url`, `entry`); and its `usps` list (Selling points section, under Badges).
- The `show_reviews` / `show_badges` / `show_usps` toggles live in `resources/fieldsets/sections/hero.yaml` and `resources/fieldsets/sections/page_header.yaml` (reviews and badges default on, selling points default off).

## Notes

- Badge hrefs come from the shared `{{ href }}` tag (`src/Tags/Href.php`, see `core/button`), which follows the link fieldset's `link_type` (`entry`, `url`, `tel`, `email`, `whatsapp`). `{{ href:target }}` opens `url` and `whatsapp` links in a new tab, the others in the same one.
- Dividers never start a line, also when the row wraps: each part has `ml-12` with its divider at `-left-6`, and the row is pulled back with `-ml-12`, so the first part on every line has its margin and divider outside the box, where `overflow-x-clip` cuts them off. `clip` (not `hidden`) keeps vertical overflow, such as focus rings, visible.
- Both render nothing without data: badges when `brand:badges` is empty, the review summary when `review:reviews_count` is empty or `0` (no sync yet, or no reviews). So the default-on toggles are safe on a site without reviews or badges.
- In the review summary the star row is one `role="img"` labelled ":count out of 5 stars" (with `total_score`), and the Google logo is a `role="img"` labelled "Google", so the summary reads as rating, count and source. Both strings are English source strings translated through `lang/nl.json`.
- Selling points show one at a time with JavaScript, fading to the next; without JavaScript, with reduced motion or with a single point they all show in a wrapping row. All points stay in the DOM (only opacity changes), so screen readers read the full list. The check uses the `success` token (`text-success`); on the overlay hero, which re-points `--color-success` to `currentColor`, it takes the text colour.
- Star colour is the `rating` token (`fill-rating`). Badges are sized smaller than the `labels` section's logos.

## Uses

- `basecamp::core.link` fieldset (`resources/fieldsets/core/link.yaml`) — the badge link fields, imported by the Brand global.
- The `{{ href }}` tag (`src/Tags/Href.php`) — the badge links.
- `theme` — the `rating` and `success` tokens.
