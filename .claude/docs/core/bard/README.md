# Bard

The renderer for rich-text (Bard) fields: a loop that sends each Bard set to its own partial, plus the `.rich-text` typography. The figure, video and icon-list sets carry their Tailwind utilities in their own views. It shows up wherever editors write long-form text: the content and panels sections, and section header intros.

## Usage

Inside a `.rich-text` wrapper, with a Bard field called `content` in scope:

```antlers
<div class="rich-text">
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
- `resources/views/core/bard/sets/_icon_list.antlers.html` — icon + title rows. A chosen `icon_variant` is printed as `data-variant="{success|error|warning}"` on the icon's `<span>`, whose `data-[variant=…]:` utilities tint it with the `success`, `destructive` and `warning` tokens; no variant keeps the text colour.
- `resources/views/core/bard/sets/_image.antlers.html` — a full-width `<figure>` with the image (through `core/image/image`) and an optional `<figcaption>`; renders nothing without an `image`.
- `resources/views/core/bard/sets/_video.antlers.html` — an uploaded `asset` becomes a native `<video controls preload="metadata">` (optional `poster`), otherwise `url` becomes a lazy-loaded `<iframe>` through the `embed_url` modifier. Renders nothing when both are empty.
- `resources/views/core/bard/sets/_opening_hours.antlers.html` — `components/opening_hours/opening_hours` with the set's `variant`.
- `resources/views/core/bard/sets/_faq.antlers.html` — `components/faq_accordion/faq`.
- `resources/views/core/bard/sets/_badges.antlers.html` — `components/social_proof/badges`.
- `resources/views/core/bard/sets/_tip.antlers.html` — a box on the `accent` surface (the brand's soft tint, not the blue `info` colour of a notice) with an optional title in the heading font.
- `resources/views/core/bard/sets/_quote.antlers.html` — a `<figure>` as a card (`bg-card`, bordered, `rounded-media`) with the quote in italics and, under it, the person's photo and name: from the picked team member, else from `name` and `avatar`. Renders nothing without a quote. The field is `person`, not `member`: `{{ member }}` is Statamic's alias for its `user` tag, so a field of that name never reaches a tag pair.
- `resources/css/core/bard/bard.css` — holds `.rich-text` (links use `text-link`, the `--color-link` token in `resources/css/theme.css`, default `currentColor`; headings use `font-heading`, the `--font-weight-heading` token) with its rhythm and element styles (headings, paragraphs, lists, links, blockquote, bold), and nothing else: Bard's own HTML carries no classes, so this is the one part that cannot be written inline. The rules sit in `@layer components`, so a utility on a classed child wins over them.
- `resources/fieldsets/core/content.yaml` — fieldset `basecamp::core.content`: the `content` Bard with the sets `buttons`, `icon_list`, `opening_hours` (no fields; the hours of the main business profile), `video` (`asset`, `url`, `poster`), `image` (`image`, `caption`), `tip` (`title`, `text` as markdown so it can hold links: a highlighted box), `quote` (`quote`, then `person`, a team member, or a `name` and `avatar` for someone else: a quote with the person who said it), `faq` (`import: basecamp::components.faq`) and `badges` (no fields; reads the Brand global).
- `resources/fieldsets/core/icon_list.yaml` — fieldset `basecamp::core.icon_list`: an `icon_list` grid of `icon` (the site's `icons` set, default `check`), `icon_variant` (`success` | `error` | `warning`, optional) and `title`.

## Notes

- Headings in rich text sit one step below the page's own: an `h2` uses `text-h3`, an `h3` `text-h4`, an `h4` the body size in the heading font. A section title is `text-h2`, and a heading inside running text must not compete with it.
- The element styles only apply to elements without a `class` (`h2:not([class])` and so on), so classed children like the figure keep the vertical rhythm (`> * + *` spacing) but skip the text styling. A set's root element therefore needs a `class` attribute, or the element styles land on it.
- An uploaded video file takes priority over the URL. The iframe gets the generic title "Embedded video", translated through `lang/nl.json`.
- Figure, video player and embed frame use `rounded-media`, the shared `--radius-media` token.
- Tables from the editor span the full width with equal columns (`w-full table-fixed`), cells top-aligned; header cells and every row after the first get a `border-border` line. A one-row table therefore shows no lines, which is how editors lay lists out in columns.
- The `buttons` set wraps its buttons in a `flex flex-wrap gap-3` row, so they sit side by side wherever the rich text is placed: in a panel's text column (a flex column) bare links would each take a line of their own.

## Uses

- `image` — the `<img>` with its `srcset`.
- `button` — the `buttons` set.
- `opening_hours` — the `opening_hours` set.
- `faq_accordion` — the `faq` set.
- `social_proof` — the `badges` set.
