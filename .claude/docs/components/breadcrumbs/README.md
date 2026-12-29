# Breadcrumbs

A URL-ancestry trail (a house icon, then "Diensten / Current page") shown above the page title in the page header.

## Usage

```antlers
{{ partial src="components/breadcrumbs/breadcrumbs" /}}
```

Takes no params. `sections/page_header` renders it above the `<h1>`.

## Files

- `resources/views/components/breadcrumbs/_breadcrumbs.antlers.html` — one `{{ nav:breadcrumbs }}` pair rendering a `<nav>` (labelled "Breadcrumb") with an `<ol>` of crumbs; ancestors are links, the current page is a `<span aria-current="page">`. Styled with utilities in the view; a `/` separator is drawn with `::before` on every item but the first (`not-first:before:content-['/']`).

## Notes

- Renders nothing on the home page or any page without ancestors: crumbs only show when `total_results > 1`.
- The first crumb is a house icon (inline svg), whatever the home entry's title is; its link is labelled "Home" for screen readers. "Home" and the nav label "Breadcrumb" are English source strings in `{{ trans }}`, translated through `lang/nl.json`.
- The `<nav>`/`<ol>` open on the `first` iteration and close on the `last` one, inside the loop. Capturing the tag into a variable (`{{ x = {nav:breadcrumbs} }}`) silently renders nothing, so the tag pair is looped directly and gated with loop flags; only the Antlers pairs need to nest, the HTML may span iterations.
- Colours ride on `currentColor` (opacity only, no explicit colours), so it sits on any band surface.
- Deliberately no `BreadcrumbList` JSON-LD; that is left to the site or SEO Pro.
- Renders nothing in the `minimal` layout (`current_layout == 'minimal'`): a trail back to Home would be the one way off a landing page.
