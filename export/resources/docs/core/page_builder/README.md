# Page builder

The loop that renders a page's sections: it walks the `page_builder` replicator and renders each set with the section partial of the same name. Every page built with the page builder goes through it.

## Usage

```antlers
{{ partial src="core/page_builder/page_builder" /}}
```

`resources/views/default.antlers.html` is exactly this line, rendered inside the layout's `<main>`.

## Files

- `resources/views/core/page_builder/_page_builder.antlers.html` — loops `{{ page_builder }}` and renders `sections/{type}/{type}` for each set.
- `resources/fieldsets/page_builder.yaml` — fieldset `page_builder`: the `page_builder` replicator with one set per section, organised in set groups (Intro, Content, Lists, Social proof, Actions, Advanced), each importing its fieldset (`import: sections.hero`, …). Remove a set's stanza to hide that section from editors.
- `resources/blueprints/collections/pages/page.yaml` — the page blueprint; imports the builder with `import: page_builder`. The slice blueprint does the same.
- `resources/views/default.antlers.html` — the default template that renders this loop.

## Notes

- A set's handle must match its section folder: set `cards` renders `sections/cards/cards`. Adding a section means adding both the folder and a stanza in `page_builder.yaml`.
- The section spacing rules in `resources/css/core/section/section.css` rely on the sections being flat siblings, which this loop guarantees.
- The `slice` section runs the same loop over the picked slice entry's own `page_builder`.

## Uses

- Every section in `sections/` — one per set type.
