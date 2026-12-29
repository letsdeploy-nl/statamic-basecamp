# Quote

A single statement or customer quote set large, italic and in the serif quote font, centred in a narrow column — a calm break between busier sections.

## Usage

It ships in the page builder as the `quote` set (group Content); to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

- `quote` — textarea (required); line breaks are kept.
- `cite` — optional author name, shown below the quote.
- Plus the shared section settings. There is no section header: the quote is the content.

## Files

- `resources/views/sections/quote/_quote.antlers.html` — wraps the body in `core/section/section` with `content_width="narrow"`; a `<figure>` holding a `<blockquote>` and, when `cite` is filled, a `<figcaption>`.
- No stylesheet: the view carries its Tailwind utilities.
- `resources/fieldsets/sections/quote.yaml` — the set fieldset (`import: basecamp::sections.quote`).

## Notes

- **Font:** the quote uses the `--font-quote` token (`font-quote` utility) set in `resources/css/theme.css`, which defaults to the system serif stack (Georgia, Cambria, Times). Point it at a webfont per site — load the font in the layout's `<head>` and set `--font-quote: 'Literata', serif;` (any family with an italic).
- **Size:** `text-h3` on mobile, `text-h2` from `md` (the size of a section title, not of the page title), with `leading-snug` (looser than the heading line height, since a quote often wraps over several lines), inside a `max-w-narrow` column so lines stay short.
- Both fields go through `sanitize` (HTML-escaped); `nl2br` turns the textarea's line breaks into `<br>`.
- The text inherits the section's foreground color and the author is that color at 70% opacity, so it reads on plain and colored bands alike.

## Uses

- `core/section` (wrapper + settings)
