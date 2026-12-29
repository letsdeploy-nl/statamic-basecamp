# Hero

A full-bleed intro section with an `<h1>` title, lead text, buttons and an image or a looping background video, either behind the text (overlay) or below it (stacked). Review summary and trust badges can be switched on per placement.

## Usage

It ships in the page builder as the `hero` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). Use it once, at the top of a page: it renders the page's `<h1>`.

## Fields

- `hero_variant` — `overlay` (default; image or video as background) or `stacked` (image or video below the text).
- `banner` — optional group: `text` (short announcement shown as a link above the title) and `link` (an entry from any routed collection, or a URL).
- `title` — text, Antlers enabled.
- `content` — markdown lead text, Antlers enabled.
- `buttons` — grid (stacked) of buttons (`basecamp::core.button`).
- `image` — one image (assets container `assets`); rendered through `core/image/image` with `loading="eager"`.
- `video` — optional video asset (assets container `assets`, one file, mp4 or webm). Replaces the image; the image becomes its poster.
- `show_reviews` — show the review summary of the Reviews addon, `letsdeploy/statamic-reviews` (default on; hidden without the addon or when there are no reviews).
- `show_badges` — show the trust badges from the Brand global (default on; hidden when there are no badges).
- `show_usps` — show the selling points from the Brand global after the reviews and badges (default off; hidden when there are none).

No section header or section settings: the hero renders its own `<section>`.

## Files

- `resources/views/sections/hero/_hero.antlers.html` — dispatches to `variants/{hero_variant}` (`hero_variant ?? variant ?? 'overlay'`).
- `resources/views/sections/hero/variants/_overlay.antlers.html` — image or video absolutely positioned behind a 50% `--color-overlay` layer (black by default), `--color-overlay-foreground` text on top; the buttons render through `core/button/buttons`, like the stacked variant. Its root carries `data-variant="overlay"`.
- `resources/views/sections/hero/variants/_stacked.antlers.html` — title, lead and buttons in a column, the image or video below. Its root carries `data-variant="stacked"`.
- `resources/views/sections/hero/_banner.antlers.html` — the announcement link (the text, then the `arrow-right` svg), rendered by both variants above the title.
- `resources/views/sections/hero/_video.antlers.html` — the muted, looping `<video>` and its pause/play button, driven by `x-data="heroVideo"`.
- `resources/js/sections/hero/hero.js` — the Alpine component `heroVideo`: tracks `playing`, toggles playback, and pauses on load when the visitor prefers reduced motion.
- No stylesheet: every element carries its Tailwind utilities in the views. Each variant's `<section>` is a named group (`group/hero`) with `data-variant`, so the two shared partials (`_banner`, `_video`) style themselves per variant with `group-data-[variant=overlay]/hero:…` / `group-data-[variant=stacked]/hero:…`. The root also carries `data-section="header"`, the hook for the section spacing rules.
- `resources/fieldsets/sections/hero.yaml` — the set fieldset (`import: basecamp::sections.hero`).

## Notes

- The field is `hero_variant`, in line with the other sections' prefixed variant fields (`cards_variant`, `logos_variant`, `reviews_variant`). Heroes saved under the former `variant` handle keep rendering: the view falls back to `variant`, then to `overlay`.
- The overlay variant is `data-surface="overlay"`, where `core/surface` points `--color-success` at `currentColor`, so on the image the selling-point check (`text-success`) and anything else in the `success` colour takes the text colour instead of green.
- The buttons sit in a wrapping flex row (`gap-3`) in both variants. The title uses `font-heading` (the `--font-weight-heading` token), the lead `text-lead`, and the inner column `px-gutter`.
- The banner only renders when both `banner:text` and `banner:link` are filled. The whole line is one link; the arrow is decoration (`aria-hidden`), so the text is the link's accessible name. It is deliberately not a button: no border, background or padding, just `text-lg font-medium` (the hero's lead size) in `--color-foreground` (the overlay text colour on the overlay variant), a faint `decoration-current/30` underline on the text that turns solid on hover, and a `size-4` arrow that nudges right on hover.
- `title` defaults to `{{ page.title }}`. `content` has no default: the page blueprint has no `content` field, so the intro is typed in the hero.
- The same surface points `--color-ring` at `--color-ring-on-surface`, so the focus ring follows the overlay text colour.
- The overlay variant honours the asset's focal point: `image:focus_css` is passed as `--hero-focus` and used as `object-position` (default `50% 50%`). The dark overlay only renders when an image is set, but the text stays white either way.
- When `video` is set it replaces the image in both variants: the image is not rendered, and the image (resized by Glide to 1920px wide) becomes the video's `poster` (WebP, quality 75), shown while it loads. The overlay variant positions the video with the image's focal point too.
- The video has `autoplay muted loop playsinline preload="metadata"` and `aria-hidden="true"`: it is decoration, so it carries no audio and no controls. Browsers only autoplay muted video.
- Moving content that plays for more than five seconds needs a way to stop it (WCAG 2.2.2), so a round pause/play button sits in the bottom-right corner. It stays hidden until Alpine starts, and its `aria-label` follows the state ("Pause video" / "Play video", English source strings translated through `lang/nl.json`).
- With `prefers-reduced-motion: reduce` the video is paused before it starts, so the visitor sees the poster and can still press play.
- Keep the file small: a few seconds, 1080p at most, no audio track. It loads on every visit to the page.
- In the stacked variant the image only rounds its corners (`bleed:rounded-4xl`) from 1600px wide, where it stops spanning the full viewport (`max-w-bleed`). Both numbers are tokens in `resources/css/theme.css`: `--container-bleed` and `--breakpoint-bleed`; keep them equal.
- Vertical spacing comes from `resources/css/core/section/section.css`: a colored band directly after the hero (`data-section="header"`) hugs it, and a default section before it keeps its gap.
- The stacked image is framed, not shown at its own proportions: square on mobile, 5:4 from `md` and 1920:1000 from `lg` (`object-cover`, positioned on the asset's focal point through `--hero-focus`). A portrait photo would otherwise push the rest of the page several screens down.

## Uses

- `image` — the `<img>` with its `srcset`.
- `button` — `core/button/buttons` for the buttons, in both variants.
- `social_proof` — the review summary, badges and selling points behind `show_reviews` / `show_badges` / `show_usps`.
