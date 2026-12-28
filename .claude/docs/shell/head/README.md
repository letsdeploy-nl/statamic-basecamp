# Head

Everything inside `<head>`, shared by both layouts, plus the site's own tags.

## Usage

Each layout renders it as the whole content of its `<head>`:

```antlers
<head>
    {{ partial src="shell/head/head" /}}
</head>
```

A site adds its own tags (favicons, analytics, a webfont `<link>`, another addon's loader such as `{{ turnstile:scripts }}` or `{{ seo_pro:meta }}`) by creating `resources/views/shell/head/_site.antlers.html`. Nothing else has to be overridden.

## Files

- `resources/views/shell/head/_head.antlers.html` — charset, viewport, title, canonical link, the Open Graph tags, the Vite tags for `site.css` and `site.js`, the `json_ld` stack, then `shell/head/site`.
- `resources/views/shell/head/_site.antlers.html` — empty on purpose: the site's file replaces it.

## Notes

- The head is a partial so a layout stays a dozen lines (`layout.antlers.html`, `minimal.antlers.html`) and a site's own layout gets the same head with one line.
- `_site` exists so a site never has to copy a layout or `_head` just to add a tag: an overridden file stops following updates, this one has nothing to follow.
- Both render inside the layout, so the page's cascade (`title`, `permalink`, the globals) is available.
- The site's tags come last, after the stylesheet, the script and the JSON-LD stack.

## Uses

- None.
