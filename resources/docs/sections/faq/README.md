# FAQ

An accordion of frequently asked questions with rich-text answers, plus FAQPage structured data.

## Usage

It ships in the page builder as the `faq` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`).

## Fields

None of its own. It imports the shared questions grid from the `faq_accordion` component (`basecamp::components.faq`: `questions`, each with a `title` and a Bard `content`), plus the shared section header and section settings.

## Files

- `resources/views/sections/faq/_faq.antlers.html` — wraps `components/faq_accordion/faq` in `core/section/section` with `content_width="narrow"`, so the accordion always sits at reading width.
- `resources/fieldsets/sections/faq.yaml` — the set fieldset (`import: basecamp::sections.faq`).

## Notes

- All markup, CSS, Alpine toggling and the JSON-LD live in the `faq_accordion` component; this folder is only the page-builder wrapper.
- The accordion pushes `{{ json_ld:faq }}` onto the `json_ld` stack, so FAQPage JSON-LD is emitted in the layout's `<head>` (nothing when there are no questions).

## Uses

- `faq_accordion` — the accordion partial, its CSS and the questions fieldset.
