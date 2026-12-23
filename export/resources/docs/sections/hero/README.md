# Hero

A full-bleed intro section with an `<h1>` title, lead text, buttons and a responsive image or a looping background video, either behind the text (overlay) or below it (stacked). Review summary and trust badges can be switched on per placement.

## Usage

It ships in the page builder as the `hero` set; remove that stanza from `resources/fieldsets/page_builder.yaml` to hide it from editors. Use it once, at the top of a page: it renders the page's `<h1>`.

## Fields

- `variant` — `overlay` (default; image or video as background) or `stacked` (image or video below the text).
- `banner` — optional group: `text` (short announcement shown as a link above the title) and `link` (an entry from any routed collection, or a URL).
- `title` — text, Antlers enabled.
- `content` — markdown lead text, Antlers enabled.
- `buttons` — grid (stacked) of buttons (`core.button`).
- `image` — responsive image (assets container `assets`, no breakpoints).
- `video` — optional video asset (assets container `assets`, one file, mp4 or webm). Replaces the image; the image becomes its poster.
- `show_reviews` — show the review summary from the Review global (default on; hidden when there are no reviews).
- `show_badges` — show the trust badges from the Company global (default on; hidden when there are no badges).
- `show_usps` — show the selling points from the Company global after the reviews and badges (default off; hidden when there are none).

No section header or section settings: the hero renders its own `<section>`.

## Files

- `resources/views/sections/hero/_hero.antlers.html` — dispatches to `variants/{variant}`.
- `resources/views/sections/hero/variants/_overlay.antlers.html` — image or video absolutely positioned behind a 50% `--color-overlay` layer (black by default), `--color-overlay-foreground` text on top.
- `resources/views/sections/hero/variants/_stacked.antlers.html` — title, lead and buttons in a column, the image or video in `.hero__media` below.
- `resources/views/sections/hero/_banner.antlers.html` — `.hero__banner`: the announcement link (`__banner-text`, `__banner-icon` with the `arrow-right` svg after the text), rendered by both variants above the title.
- `resources/views/sections/hero/_video.antlers.html` — `.hero__video`: the muted, looping `<video>` (`__player`) and its pause/play button (`__toggle`, `__toggle-icon`), driven by `x-data="heroVideo"`.
- `resources/js/sections/hero/hero.js` — the Alpine component `heroVideo`: tracks `playing`, toggles playback, and pauses on load when the visitor prefers reduced motion.
- `resources/css/sections/hero/hero.css` — BEM block `.hero` with `__banner`, `__banner-text`, `__banner-icon`, `__title`, `__lead`, `__image`, `__video`, `__player`, `__toggle`, `__toggle-icon`, `__overlay`, `__inner`, `__header`, `__actions`, `__media`; modifiers `--variant-overlay` and `--variant-stacked`.
- `resources/fieldsets/sections/hero.yaml` — the set fieldset (`import: sections.hero`).

## Notes

- On the overlay image the selling-point check (`.usps__icon`) takes the text colour instead of `--color-button`.

- The banner only renders when both `banner:text` and `banner:link` are filled. The whole line is one link; the arrow is decoration (`aria-hidden`), so the text is the link's accessible name. It is deliberately not a button: no border, background or padding, just `text-lg font-medium` (the hero's lead size) in `--color-foreground` (the overlay text colour on the overlay variant), a faint `decoration-current/30` underline on the text that turns solid on hover, and a `size-4` arrow that nudges right on hover.
- Both `title` and `content` default to `{{ page.content }}`.
- The overlay variant sets `--color-ring: var(--color-ring-on-surface)`, so the focus ring follows the overlay text colour.
- The overlay variant honours the asset's focal point: `image:src:focus_css` is passed as `--hero-focus` and used as `object-position` (default `50% 50%`). The dark overlay only renders when an image is set, but the text stays white either way.
- When `video` is set it replaces the image in both variants: the responsive image is not rendered, and the image (resized by Glide to 1920px wide) becomes the video's `poster` (WebP, quality 75), shown while it loads. The overlay variant positions the video with the image's focal point too.
- The video has `autoplay muted loop playsinline preload="metadata"` and `aria-hidden="true"`: it is decoration, so it carries no audio and no controls. Browsers only autoplay muted video.
- Moving content that plays for more than five seconds needs a way to stop it (WCAG 2.2.2), so a round pause/play button sits in the bottom-right corner. It stays hidden until Alpine starts, and its Dutch `aria-label` follows the state ("Video pauzeren" / "Video afspelen").
- With `prefers-reduced-motion: reduce` the video is paused before it starts, so the visitor sees the poster and can still press play.
- Keep the file small: a few seconds, 1080p at most, no audio track. It loads on every visit to the page.
- In the stacked variant the image only rounds its corners (`rounded-4xl`) from 1600px wide, where it stops spanning the full viewport (`max-w-[1600px]`).
- Vertical spacing comes from `resources/css/core/section/section.css`: a colored band directly after `.hero` hugs it, and a default section before it keeps its gap.

## Uses

- `social_proof` — the review summary, badges and selling points behind `show_reviews` / `show_badges` / `show_usps`.
