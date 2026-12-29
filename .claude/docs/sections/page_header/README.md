# Page header

A compact page intro on the `page-header` surface color: breadcrumbs, an `<h1>` title, short intro text, optional buttons, optional review summary / trust badges / selling points and an optional background pattern, in a centered 800px column.

## Usage

It ships in the page builder as the `page_header` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). Use it once, at the top of a page: it renders the page's `<h1>`.

## Fields

- `title` — text, Antlers enabled, defaults to `{{ page.title }}`.
- `intro` — the shared intro Bard (`basecamp::core.intro`): basic formatting plus an `icon_list` set.
- `buttons` — the shared buttons grid (`basecamp::core.buttons`).
- `show_reviews` — show the review summary of the Reviews addon, `letsdeploy/statamic-reviews` (default on; hidden without the addon or when there are no reviews).
- `show_badges` — show the trust badges from the Brand global (default on; hidden when there are no badges).
- `show_usps` — show the selling points from the Brand global after the reviews and badges (default off; hidden when there are none).
- `pattern` — background motif (`basecamp::core.pattern`); `none` or empty = none.

No section header or section settings: the page header renders its own `<section>`. That's why `pattern` is a top-level field here, not under `settings`.

- `hide_breadcrumbs` — off by default; turn on for a page that should not show the trail (a home page built with a page header, a landing page).

## Files

- `resources/views/sections/page_header/_page_header.antlers.html` — breadcrumbs, title, intro (each Bard set dispatched to `core/bard/sets/{type}`), buttons, social proof.
- **An optional `image`** (the `image` field): shown beside the title, whole and at its own proportions. With it the header is the two-column band the article page has; without it, the centred 800px column. For a page whose opening needs a picture, use this and not an image-beside-text section as the first block: the page keeps its `<h1>` and breadcrumbs.
- The view renders through `components/page_band`, which owns the band and the image; this view supplies the text column. The intro is `.rich-text`, so lists and links in it are styled.
- No stylesheet: the view carries its Tailwind utilities. Its root is `data-surface="page-header"`, which gives buttons the `--color-button-on-page-header` tokens (see `core/surface`). A chosen pattern mixes in `pattern pattern--{name}`. Its surface is `bg-page-header` / `text-page-header-foreground`, the `--color-page-header` / `--color-page-header-foreground` tokens in `resources/css/theme.css` (default `--color-accent` / `--color-accent-foreground`). The root carries `data-section="header"`, the hook for the section spacing rules.
- `resources/fieldsets/sections/page_header.yaml` — the set fieldset (`import: basecamp::sections.page_header`).

## Notes

- Breadcrumbs only render when the page has a parent (more than one crumb); the first crumb always reads "Home" (translated through `lang/nl.json`).
- The buttons sit in a plain `<div>` with no styles of its own.
- Vertical spacing comes from `resources/css/core/section/section.css`: a colored band directly after the page header (`data-section="header"`) hugs it, and a default section before it keeps its gap.

## Uses

- `breadcrumbs` — the trail above the title.
- `pattern` — the background motif behind `pattern`.
- `social_proof` — the review summary, badges and selling points behind `show_reviews` / `show_badges` / `show_usps`.
