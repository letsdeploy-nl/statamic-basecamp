# Pagination

Numbered page links with previous/next arrows below a paginated collection listing, such as a paginated cards grid.

## Usage

Render it inside the paginated `collection` tag pair:

```antlers
{{ collection :from="cards_collection" :limit="cards_limit" paginate="true" }}
    {{ entries }}…{{ /entries }}
    {{ partial src="components/pagination/pagination" /}}
{{ /collection }}
```

Takes no params. This is the paginated branch of `sections/cards`.

## Files

- `resources/views/components/pagination/_pagination.antlers.html` — loops `{{ paginate }}` and `{{ links:segments }}` (`first`, `slider`, `last`) into a `<nav>` labelled "Pagination"; prev/next arrows are labelled "Previous page" / "Next page" and carry `rel="prev"`/`rel="next"`.
- `resources/css/components/pagination/pagination.css` — BEM block `.pagination` (`__link`, `__gap`, `__icon`), modifiers `__link--current` (primary fill), `__link--arrow` (bordered) and `__icon--prev` (the `arrow-right` icon rotated).

## Notes

- It reads the tag's `{{ paginate }}` data from the surrounding scope, which only exists inside the collection tag pair; outside it renders nothing.
- Renders nothing when there is only one page.
- The three labels are English source strings in `{{ trans }}`, translated through `lang/nl.json` ("Paginering", "Vorige pagina", "Volgende pagina").
- Links are query-string driven (`?page=n`): linkable, refreshable and back-button safe.
- The current page link gets `aria-current="page"`; an ellipsis (`__gap`) separates the `first`, `slider` and `last` segments.
