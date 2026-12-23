# FAQ accordion

A list of questions that expand to show their answer, plus FAQPage structured data. Shared by the FAQ page-builder section and the FAQ block in rich text.

## Usage

```antlers
{{ partial src="components/faq_accordion/faq" /}}
```

Takes no params; it loops `questions` from the current context (the section or the Bard set). `sections/faq` wraps it in `core/section/section`; `core/bard/sets/_faq` renders it bare.

## Files

- `resources/views/components/faq_accordion/_faq.antlers.html` — pushes `{{ json_ld:faq }}` to the `json_ld` stack, then one item per question: a `<button>` toggle with the title and a chevron, and a collapsible panel with the answer. Styled with utilities in the view: items are divided by border lines (`divide-y divide-border`), and the chevron's Alpine `:class` adds `rotate-180` while the item is open.
- `resources/fieldsets/components/faq.yaml` — fieldset `components.faq`: a `questions` grid, each row a `title` (text) and `content` (Bard: bold, italic, lists, quote, anchor, table).

## Notes

- Each item is its own Alpine scope (`x-data="{ open: false }"`), so several can be open at once. The button carries `aria-expanded` and `aria-controls` pointing at the panel (id via `x-id`).
- The panel uses `x-collapse` from the Alpine Collapse plugin: `npm install @alpinejs/collapse` in the site; the site's `resources/js/site.js` registers it with `Alpine.plugin(collapse)`.
- The answer panel has the `rich-text` class. Inside rich text the accordion's root carries classes, so it renders as a classed Bard child and keeps the rich-text vertical rhythm but none of its text styling.
- The JSON-LD is built in PHP by the kit's `json_ld` tag (`faq` method, `app/Tags/JsonLd.php`) from the same `questions`; it renders nothing when the grid is empty. The layout outputs `{{ stack:json_ld }}` in the `<head>`.
- The chevron is an inline svg.
