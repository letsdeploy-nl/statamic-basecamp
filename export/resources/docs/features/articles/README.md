# Articles

The article detail page for the dated articles collection. It shows the title, byline, date, read time, featured image, Bard body, share links and a "More articles" grid. Articles have no page builder: each article is an entry with this view as its template.

## Usage

The optional `articles` starter-kit module adds the `articles` collection (`content/collections/articles.yaml`: dated, route `/artikelen/{slug}`, sorted by date descending) with `template: features/articles/show`, plus the Article blueprint. The views and fieldsets are always installed. To reuse the view for any other dated collection, set that collection's `template` to `features/articles/show`. The entry must carry the article fieldset (`featured_image`, `author`, `content`).

Article listings are not part of this component. Use the `cards` page-builder section.

`articles.css` is in the `basecamp.css` entry.

## Files

- `resources/views/features/articles/show.antlers.html` is the collection template. It pushes `{{ json_ld:article }}` onto the `json_ld` stack and renders `<article class="article">` with:
  - a header: title, author (avatar + name), date, read time;
  - the featured image;
  - the body, rendered through `core/bard/bard` inside `.article__body.prose`;
  - a share footer;
  - after the article, `features/articles/related`.
- `resources/views/features/articles/_related.antlers.html` renders the "More articles" block: the latest 3 entries from the same collection (excluding the current one, `date:desc`) as cover-variant cards. They sit inside a plain `core/section/section`, under the heading "Meer artikelen". When there are no other entries it renders nothing.
- `resources/css/features/articles/articles.css` holds two blocks:
  - `.article`: a narrow reading column (`max-w-content`). Its elements are `__header`, `__title`, `__meta`, `__author`, `__avatar`, `__author-name`, `__media` (uses the `rounded-media` radius token), `__image`, `__footer`, `__share`, `__share-label`, `__share-list`, `__share-link` and `__share-icon`.
  - `.article-related`: the heading (`__title`) above the shared `.cards` grid.
- `resources/fieldsets/features/article.yaml` is fieldset `features.article`:
  - `featured_image`: responsive, shown on the card and above the article;
  - `author`: users, max 1;
  - `import: features.article_content`.
- `resources/fieldsets/features/article_content.yaml` is fieldset `features.article_content`: a Bard field that keeps the default `content` handle. Besides text, it has the sets `image` (responsive image + caption), `video` (file, or a YouTube/Vimeo URL, + poster), `buttons` (`import: core.buttons`) and `faq` (`import: components.faq`).
- Related files outside the folder, from the `articles` module:
  - `content/collections/articles.yaml`;
  - `resources/blueprints/collections/articles/article.yaml`, the Article blueprint: `title` (required) + `import: features.article`, with `slug` in the sidebar.

## Notes

- The article reading column mirrors the content section: narrow width, with prose typography on the body.
- Read time is `content | bard_text | strip_tags | word_count | divide:200 | ceil`, followed by "min leestijd". `bard_text` receives the augmented Bard array, so `strip_tags` comes after it. A bare `strip_tags` on Bard with sets throws a TypeError.
- The date's `datetime` attribute is `Y-m-d` and the visible date is `d-m-Y`. The avatar only renders when the user has an `avatar`.
- Share links go to WhatsApp, LinkedIn, Facebook and X with the URL-encoded `permalink` (X also gets the title). They open in a new tab. They are icon-only with Dutch `aria-label`s ("Deel via …"), and the icons come from `resources/svg`.
- JSON-LD is built in PHP, not inlined in Antlers. The `json_ld:article` tag (`app/Tags/JsonLd.php`) reads title, content, date, last modified, permalink, featured image and author from the entry. The layout prints the result in `<head>` via `{{ stack:json_ld }}`.
- The related block takes the collection from the current entry (`collection:handle`), so it works for any collection that uses this template.
- The user-facing strings are hard-coded in Dutch: "min leestijd", "Deel dit artikel", "Meer artikelen".

## Uses

- `core/bard`: renders the `content` field and its sets.
- `core/section`: the plain section wrapper around the related articles.
- `components/card`: the related articles, with `variant="cover"`.
- `sections/cards`: its `.cards` grid styles lay out the related cards.
- `core.buttons` and `components.faq` (fieldsets): imported by the `buttons` and `faq` Bard sets.
