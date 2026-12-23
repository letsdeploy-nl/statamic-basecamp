# Not found

The 404 page: a large error code in the brand color, a heading, a short explanation and a button back to the homepage — centred on the plain background between the header and footer.

## Usage

`resources/views/errors/404.antlers.html` renders it inside the layout, so the header and footer stay in place. Edit the copy in the partial; there are no CP fields.

## Files

- `resources/views/errors/404.antlers.html` — the error view Statamic renders; only includes `shell/not_found/not_found`.
- `resources/views/shell/not_found/_not_found.antlers.html` — the code, heading, lead and the homepage button.
- `resources/css/shell/not_found/not-found.css` — BEM block `.not-found` with `__inner`, `__code`, `__title`, `__lead`, `__actions`; no modifiers.

## Notes

- There is one button, to the homepage (`/`). The kit no longer looks up a `contact` page; add a second button in the partial when the site has one.
- The copy is three English source strings in `{{ trans }}`, translated through `lang/nl.json`: "This page does not exist (anymore)", the lead ("The page you are looking for was moved, removed or never existed. The homepage will get you back on track.") and "To the homepage". Change the wording there, or in the partial.
- The code is set in `text-8xl` (`md:text-9xl`) and, like the heading, `font-heading`; the side padding is `px-gutter`.
- The code is `aria-hidden` — the heading carries the message for screen readers.
- Spacing uses the `--spacing-section` token, so the block sits like any default section.


## Uses

- `core/button` (the homepage button, `link_type="url"`)
