# Article

Articles: the article page, the fields an article has, and the optional install that creates the collection. One template for every site; what differs per site is content in the Articles global.

## Usage

```bash
php artisan vendor:publish --tag=basecamp-articles
```

publishes the `articles` collection (`/blog/{slug}`, dated, `template: articles/show`), its blueprint and the Articles global set. Existing files are skipped. The index is a normal page with a **Cards** section listing the collection; set the collection's mount to that page in the control panel so breadcrumbs read Home / Blog / Title.

A site with its own collection uses the same template by setting `template: articles/show` on it and importing `basecamp::entry.article` and `basecamp::entry.card` in its blueprint.

## Fields

- `basecamp::entry.article` — `content` (the `basecamp::core.content` rich text: the whole article) and `author` (one team member, an entry of the `team` collection; optional).
- `basecamp::entry.card` — `featured_image` (also the image in the article's header band), `excerpt` (the intro under the article's title, the card text and, through the collection's `inject`, the meta description) and `card_meta`.
- The date comes from the dated collection.
- Articles global (`resources/blueprints/globals/articles.yaml`, a fallback blueprint): `sidebar_variant` (`default` | `primary` | `secondary`: the card's colour, as a section's), `sidebar_text`, `sidebar_button` (a `basecamp::core.button` group), `contents` (the table of contents, for the whole site), `after_article` (one slice) and `share`.

## Files

- `resources/views/articles/show.antlers.html` — the page: the header band (breadcrumbs, `<h1>`, excerpt, meta line, featured image), the body with its side column, then more articles. Pushes `{{ json_ld:article }}`.
- `resources/views/components/article/_meta.antlers.html` — author (the team member's photo and name), date, reading time from the `{{ reading_time }}` tag (hidden for an article under two minutes).
- `resources/views/components/article/_contents.antlers.html` — the table of contents box (`x-data="articleContents"`).
- `resources/js/components/article/article.js` — the `articleContents` factory, registered in `resources/js/basecamp.js`.
- `resources/views/components/article/_author.antlers.html` — the card in the side column: the author's photo, name and role, the global's text and button. Renders nothing when both are empty.
- `resources/views/components/article/_share.antlers.html` — WhatsApp, LinkedIn, Facebook and X links, when the global's `share` is on.
- `resources/views/components/article/_more.antlers.html` — the fallback under the article when the global picks no slice: the three latest other entries of the same collection as cards, under "More articles", as a `data-section="default"` block.
- `resources/fieldsets/entry/article.yaml`, `resources/blueprints/globals/articles.yaml`.
- `stubs/articles/` — what the publish tag copies.
- `src/Tags/JsonLd.php` — `article()`: headline, dates, author (a `Person` with the member's name and, when filled, `jobTitle` from their `role`), image, publisher (the main business profile's name, else the site's). Renders nothing without a title.
- `src/Tags/ReadingTime.php` — `{{ reading_time }}`: the minutes to read `content`, at 200 words a minute, rounded up. It walks the raw rich text, so text inside sets (a FAQ, a tip, a quote) counts too.

## Notes

- The band is `components/page_band` (with `width="wide"`), the same partial the page header section uses.
- **The article opens like every other page**: a band in the `page-header` colour (`data-surface="page-header"`), with breadcrumbs, title, the excerpt (when filled, in `text-lead`) and meta on the left and the featured image on the right, whole and at its own proportions (capped at `max-h-120`, and at `max-h-56` centred under the title below `lg`), the same as a page header. The image lives in the band, so the text below starts at once, and a banner, a cover and a flyer all fit.
- **Below the band the same split continues** (`data-layout="split"`, 3fr / 2fr): the text on the left under the title, a side column on the right under the image holding the table of contents, the author card and the share links. From `lg` the column is sticky (`top-28`, clear of the sticky header).
- **The side column exists only when it has something to hold** (the table of contents, a filled author card, or share links). Otherwise the body is one centred reading column (`data-layout="single"`, `max-w-content`). The text is the page's body size, no larger.
- **Below `lg`** the aside is `display: contents`, so its parts are ordered around the text: the table of contents first, as a collapsed "In this article" box, then the text, then the card and the share links.
- **Table of contents.** One toggle for the site, `contents` on the Articles global (off by default); it shows on articles with three or more headings, counted in the template from the raw rich text, so a short article keeps its single column. `articleContents` (Alpine) reads the `h2`s inside `[data-article-body]`, gives each an id from its text, lists them and marks the one in view. No headings or no JavaScript: the box stays hidden. Headings get `scroll-mt-28` so a jump lands below the header.
- Without a featured image the band holds only the title block.
- The meta line sets no colour of its own (name at full strength, date and reading time at `opacity-70`), so it reads on any `page-header` colour.
- The body is one rich-text field, not the page builder: reading time and the card's fallback text derive from it. It has every content block, including `tip` and `quote`.
- **What comes under the article is a slice.** `articles:after_article` picks one entry of the `slices` collection and the template loops its page builder exactly as `sections/slice` does, so the site decides the background (the section's variant), the card style (`cards_variant`), the title, the limit, and may add a call to action or a form. The Cards section skips the current entry, so the list never shows the article itself. No setting on the global duplicates what a section already has.
- The article's body has top padding only; the gap under it is the next section's own `mt-section`, so a coloured band follows it like any band follows a plain section. With nothing after it, the `<article>` is the last child and takes `pb-section`.
- "More articles" (the fallback) reads the collection of the current entry (`collection:handle`), so the template works for any collection that uses it.
- The author card's `primary` variant is `data-surface="primary"`, so its button takes the `--color-button-on-primary` tokens like one on a primary band.
- The author card shows only when the Articles global has a text or a button; the author's name, photo and role come from the team member (`title`, `featured_image`, `role`). The meta line shows the photo and name only.
- A site that needs a different article puts its own `resources/views/articles/show.antlers.html` in place and can keep using the four parts.
- Strings: "In this article", ":count min read", "Share this article", "Share on :network", "More articles".

## Uses

- `breadcrumbs`, `image`, `bard`, `button`, `card`, `theme`.
- `team` — the author.
