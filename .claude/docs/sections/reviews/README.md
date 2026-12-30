# Reviews

Google-style review cards (avatar, name, date, Google link, star rating with a verified mark, clamped text with a "Read more" toggle and an optional photo) in one of two variants:

- `masonry` (default) — three columns (1 / 2 / 3 at mobile / `md` / `lg`).
- `carousel` — one looping, full-bleed Embla row (1 / 2 / 3 / 4 / 5 cards at mobile / `sm` / `lg` / `xl` / `2xl`) that moves on to the next review every 6 seconds via `embla-carousel-autoplay`, with previous / pause-play / next buttons centred below it.

## Usage

It ships in the page builder as the `reviews` set, in the Addons group (sets that need another addon installed); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). It reads a `reviews` collection, which the addon does not ship: the `letsdeploy/statamic-reviews` addon publishes and fills it from Google (`composer require letsdeploy/statamic-reviews`), or create it yourself with entries carrying `name`, `content`, `stars`, `created_at`, `reviewer_photo_url`, `review_url` and optionally `review_image_urls` (a list of `review_image_url`). The JS lives in the `review_clamp` component and, for the carousel, `resources/js/sections/reviews/reviews.js`, both registered by `resources/js/basecamp.js` (Alpine.js, `embla-carousel` and `embla-carousel-autoplay` required).

## Fields

- `reviews_variant` — `masonry` or `carousel` (default `masonry`).
- `reviews_limit` — number of reviews, newest first (default 12, min 1).

Plus the shared section header and section settings.

## Files

- `resources/views/sections/reviews/_reviews.antlers.html` — renders nothing without a `reviews` collection (`has_reviews`); otherwise wraps the body in `core/section/section` and dispatches to `variants/{reviews_variant}` (`masonry` when empty).
- `resources/views/sections/reviews/variants/_masonry.antlers.html` — loads the `reviews_limit` newest reviews (12 when empty) (`created_at:desc`, only those with `content`) and distributes them over three columns by `index % 3`.
- `resources/views/sections/reviews/variants/_carousel.antlers.html` — the same query as masonry, rendered as Embla slides plus the control buttons. The root bleeds to the screen edges (`mx-[calc(50%-50vw)]`) and carries `data-bleed`, the hook the section wrapper uses to clip horizontal overflow from the scrollbar. Each slide's `pl-6` is the gap and its width `(100% - 1.5rem) / --per-view` makes the visible cards fit with 1.5rem inside both screen edges at rest; `--per-view` is set per breakpoint on the slide, which also stretches its card to full height (`[&>article]:h-full`).
- `resources/views/sections/reviews/_review.antlers.html` — one review card. Its Tailwind utilities are inline; the clamp is an Alpine `:class` that adds `line-clamp-5` while collapsed.
- `resources/js/sections/reviews/reviews.js` — the Alpine `reviewCarousel` component (Embla + Autoplay).
- `resources/fieldsets/sections/reviews.yaml` — the set fieldset (`import: basecamp::sections.reviews`).

## Notes

- **Without the `reviews` collection the section renders nothing**, header included. `has_reviews` is a cascade variable set in `src/ServiceProvider.php` (`Collection::handleExists('reviews')`), because the collection tag throws on a missing collection. A site that never wants reviews removes the stanza from its copy of the builder.
- Styling is Tailwind utilities written in the views; there is no stylesheet. Cards use the `--radius-review` token (`rounded-review`) and the `rating` / `verified` colours (`fill-rating`, `fill-verified`).
- Masonry columns are filled round-robin, so reading order runs across columns, not down them.
- Text is clamped to 5 lines; the toggle only appears when the text overflows (measured while still clamped).
- Deliberately no "load more": only `reviews_limit` reviews are rendered, which keeps the page light. For masonry, keep it a multiple of 3 so the columns stay even.
- Avatars and review photos go through Glide as AVIF (avatar 60x60).
- The date is a `<time>` printed with `iso_format('L')`, the site locale's short date (`datetime` in `Y-m-d`); the toggle reads "Read more" / "Read less".
- Every visible string and label is an English source string in `{{ trans }}`, translated through `lang/nl.json` ("Read more" → "Lees verder").
- Accessibility: the star row is one `role="img"` labelled ":count out of 5 stars, verified" (with `stars`) (the verified mark is part of that label, its children are presentational); the Google link is icon-only, so it carries the `aria-label` "View the review by :name on Google" with the svg hidden; the toggle is a `type="button"` with `aria-expanded` and `aria-controls` pointing at the text (id via `x-id`).
- Carousel autoplay pauses while the pointer is over it or focus is inside it, and resumes afterwards. Dragging/swiping or clicking inside the slides (e.g. "Read more") stops it for good, as does the pause button; the play button restarts it. Prev/next restart the 6-second timer.
- Carousel and reduced motion: with `prefers-reduced-motion: reduce` it starts paused, and slides jump instead of animating.
- Carousel slides stretch to the tallest card, so expanding one review makes the visible row taller.
- Carousel accessibility: the root is a `region` labelled "Reviews" with `aria-roledescription="carousel"`; each slide is a `group` labelled ":current of :total"; the buttons are labelled "Previous review", "Next review" and "Pause reviews" / "Play reviews"; the viewport is `aria-live="off"` while playing and `polite` when paused; the pause/play button's label follows its state.
- This is a different shape from the `testimonials` section (which uses `components/testimonial`); they are deliberately separate.
- The carousel's loop wraps its slide in `{{ unless no_results }}`: with no reviews the `collection` tag renders its body once with no entry.
- The avatar is `reviewer_photo` (the asset the Reviews addon downloads into its `reviews` container), resized with Glide. The Google URL older syncs stored (`reviewer_photo_url`) is not read; without a `reviewer_photo` (a review added by hand, an anonymous one, a review not synced since the addon stored photos), the card shows the reviewer's initials in a circle of the same size (`h-10 w-10`, `bg-accent`), as the testimonial card does.
- The photo is the first of `review_images`, the assets the Reviews addon downloads. The Google URLs older syncs stored (`review_image_urls`) expire and are not read.
- The Google link in the card's corner only renders when the review has a `review_url`; a review added by hand has none and would otherwise get an empty link.

## Uses

- `review_clamp` — the Alpine `review` (clamp toggle) component.
