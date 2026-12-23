# Not found

The 404 page: a large error code in the brand color, a heading, a short explanation and buttons back to the homepage and the contact page — centred on the plain background between the header and footer.

## Usage

`resources/views/errors/404.antlers.html` renders it inside the layout, so the header and footer stay in place. Edit the copy in the partial; there are no CP fields.

## Files

- `resources/views/errors/404.antlers.html` — the error view Statamic renders; only includes `shell/not_found/not_found`.
- `resources/views/shell/not_found/_not_found.antlers.html` — the code, heading, lead and buttons.
- `resources/css/shell/not_found/not-found.css` — BEM block `.not-found` with `__inner`, `__code`, `__title`, `__lead`, `__actions`; no modifiers.

## Notes

- The contact button looks up the `pages` entry with slug `contact`; without one it is simply left out.
- The code is `aria-hidden` — the heading carries the message for screen readers.
- Spacing uses the `--spacing-section` token, so the block sits like any default section.


## Uses

- `core/button` (both buttons, `link_type="url"`)
