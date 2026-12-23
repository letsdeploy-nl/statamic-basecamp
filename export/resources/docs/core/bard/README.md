# Bard

The renderer for rich-text (Bard) fields: a loop that sends each Bard set to its own partial, plus the `.prose` typography and the figure/video styling. It shows up wherever editors write long-form text: the content and panels sections, section header intros and articles.

## Usage

Inside a `.prose` wrapper, with a Bard field called `content` in scope:

```antlers
<div class="prose">
    {{ partial src="core/bard/bard" /}}
</div>
```

For a Bard field with another handle, loop it yourself and dispatch to the same sets (this is what the section header does with `intro`):

```antlers
{{ intro }}
    {{ partial src="core/bard/sets/{type}" /}}
{{ /intro }}
```

## Files

- `resources/views/core/bard/_bard.antlers.html` — loops `{{ content }}` and renders `core/bard/sets/{type}` for each set.
- `resources/views/core/bard/sets/_text.antlers.html` — plain text nodes (`{{ text }}`).
- `resources/views/core/bard/sets/_buttons.antlers.html` — a row of buttons via `core/button/buttons`.
- `resources/views/core/bard/sets/_icon_list.antlers.html` — BEM block `.icon-list` (`__item`, `__icon`): icon + title rows. A chosen `icon_variant` adds `.icon-list__icon--variant-{success|error|warning}`, tinted with the `success`, `destructive` and `warning` tokens; no variant keeps the text colour.
- `resources/views/core/bard/sets/_image.antlers.html` — `<figure class="figure">` with a responsive image and an optional `<figcaption>`; renders nothing without an `image`.
- `resources/views/core/bard/sets/_video.antlers.html` — `.video`: an uploaded `asset` becomes a native `<video controls preload="metadata">` (optional `poster`), otherwise `url` becomes a lazy-loaded `<iframe>` through the `embed_url` modifier. Renders nothing when both are empty.
- `resources/views/core/bard/sets/_opening_hours.antlers.html` — `components/opening_hours/opening_hours` with the set's `variant`.
- `resources/views/core/bard/sets/_faq.antlers.html` — `components/faq_accordion/faq`.
- `resources/views/core/bard/sets/_badges.antlers.html` — `components/social_proof/badges`.
- `resources/css/core/bard/bard.css` — holds `.prose` (links use `text-link`, the `--color-link` token in `resources/css/theme.css`, default `currentColor`) with its `.prose` rhythm and element styles (headings, paragraphs, lists, links, blockquote, bold), `.figure` (`__image`, `__caption`), `.video` (`__player`, `__embed`, `__iframe`) and `.icon-list`.
- `resources/fieldsets/core/content.yaml` — fieldset `core.content`: the `content` Bard with the sets `buttons`, `icon_list`, `opening_hours` (`variant`: `auto` default, `single`, `multiple`, `by_day`), `video` (`asset`, `url`, `poster`) and `badges` (no fields; reads the Company global).
- `resources/fieldsets/core/icon_list.yaml` — fieldset `core.icon_list`: an `icon_list` grid of `icon` (fontawesome, default `check`), `icon_variant` (`success` | `error` | `warning`, optional) and `title`.

## Notes

- `core.content` has no `image` or `faq` set; those come from the articles feature's `features.article_content` Bard, which renders through the same set partials.
- Prose element styles only apply to elements without a `class` (`h2:not([class])` and so on), so classed children like `.figure` keep the vertical rhythm (`> * + *` spacing) but skip the text styling.
- An uploaded video file takes priority over the URL. The iframe gets the generic title "Embedded video".
- Figure, video player and embed frame use `rounded-media`, the shared `--radius-media` token.

## Uses

- `button` — the `buttons` set.
- `opening_hours` — the `opening_hours` set.
- `faq_accordion` — the `faq` set.
- `social_proof` — the `badges` set.
