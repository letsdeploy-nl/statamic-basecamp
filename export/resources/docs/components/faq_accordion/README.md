# FAQ accordion

A list of questions that expand to show their answer, plus FAQPage structured data. Shared by the FAQ page-builder section and the FAQ block in rich text (article bodies).

## Usage

```antlers
{{ partial src="components/faq_accordion/faq" /}}
```

Takes no params; it loops `questions` from the current context (the section or the Bard set). `sections/faq` wraps it in `core/section/section`; `core/bard/sets/_faq` renders it bare.

## Files

- `resources/views/components/faq_accordion/_faq.antlers.html` — pushes `{{ json_ld:faq }}` to the `json_ld` stack, then one `.faq__item` per question: a `<button>` toggle with the title and a chevron, and a collapsible `.faq__panel` with the answer.
- `resources/css/components/faq_accordion/faq-accordion.css` — BEM block `.faq` (`__item`, `__toggle`, `__title`, `__icon`, `__icon-svg`, `__panel`), modifier `__icon--open` (chevron rotated 180°). Items are divided by border lines.
- `resources/fieldsets/components/faq.yaml` — fieldset `components.faq`: a `questions` grid, each row a `title` (text) and `content` (Bard: bold, italic, lists, quote, anchor, table).

## Notes

- Each item is its own Alpine scope (`x-data="{ open: false }"`), so several can be open at once. The button carries `aria-expanded` and `aria-controls` pointing at the panel (id via `x-id`).
- The panel uses `x-collapse` from the Alpine Collapse plugin: `npm install @alpinejs/collapse` in the site; `resources/js/basecamp.js` registers it.
- The answer panel has the `prose` class. Inside article bodies the accordion renders as a classed Bard child, so it keeps the prose vertical rhythm but none of the prose text styling.
- The JSON-LD is built in PHP by the kit's `json_ld` tag (`faq` method, `src/Tags/JsonLd.php` in the package) from the same `questions`; it renders nothing when the grid is empty. The layout outputs `{{ stack:json_ld }}` in the `<head>`.
- The chevron is the `angle-down` icon from `resources/svg`.
