# Breadcrumbs

A URL-ancestry trail ("Home / Diensten / Current page") shown above the page title in the page header.

## Usage

```antlers
{{ partial src="components/breadcrumbs/breadcrumbs" /}}
```

Takes no params. `sections/page_header` renders it above the `<h1>`.

## Files

- `resources/views/components/breadcrumbs/_breadcrumbs.antlers.html` — one `{{ nav:breadcrumbs }}` pair rendering a `<nav>` (labelled "Breadcrumb") with an `<ol>` of crumbs; ancestors are links, the current page is a `<span aria-current="page">`.
- `resources/css/components/breadcrumbs/breadcrumbs.css` — BEM block `.breadcrumbs` (`__list`, `__item`, `__link`, `__current`); a `/` separator is drawn with `::before` between items. No modifiers.

## Notes

- Renders nothing on the home page or any page without ancestors: crumbs only show when `total_results > 1`.
- The first crumb is always labelled "Home", whatever the home entry's title is. "Home" and the nav label "Breadcrumb" are English source strings in `{{ trans }}`, translated through `lang/nl.json`.
- The `<nav>`/`<ol>` open on the `first` iteration and close on the `last` one, inside the loop. Capturing the tag into a variable (`{{ x = {nav:breadcrumbs} }}`) silently renders nothing, so the tag pair is looped directly and gated with loop flags; only the Antlers pairs need to nest, the HTML may span iterations.
- Colours ride on `currentColor` (opacity only, no explicit colours), so it sits on any band surface.
- Deliberately no `BreadcrumbList` JSON-LD; that is left to the site or SEO Pro.
