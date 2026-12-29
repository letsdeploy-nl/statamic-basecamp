---
paths:
  - "resources/views/**"
  - "resources/fieldsets/**"
  - "resources/blueprints/**"
  - "resources/css/**"
  - "resources/js/**"
  - ".claude/docs/**"
  - "stubs/**"
  - "lang/**"
---

# Working on a component

Before editing a component, read its README: `.claude/docs/{group}/{name}/README.md` (same group and
name as its folder under `resources/views`, `resources/css` or `resources/js`). After changing the code,
update that README. How the components relate is in `.claude/docs/README.md`.

## Styling

- **Templates carry Tailwind utilities directly — no BEM, no per-component stylesheet.** Don't add a
  stylesheet for something a template can carry.
- **Variants are data attributes.** A field-driven variant is `data-variant="{{ x ?? 'default' }}"` on
  the element (the value mirrors the fieldset YAML key 1:1, the default is always emitted) styled with
  `data-[variant=x]:…`; descendants use a named group (`group/card` on the root,
  `group-data-[variant=x]/card:…` on the child). A variant with its own partial file just carries its
  final classes. Booleans are `{{ if x }} full-class-names{{ /if }}` in the class attribute, or a bare
  data attribute (`data-grayscale`). **Never build a utility name by interpolation** (`bg-{{ x }}`):
  Tailwind only sees complete class names in the source.
- **State is data attributes too.** Alpine binds `:data-open="isOpen"` (styled `data-open:…`) or toggles
  whole utilities in `:class`; scripts set `dataset` values (`data-today`, `data-active`, `data-rotating`)
  and select on `data-*` hooks (`data-mobile-menu-item`, `data-slot-track`) — never on classes.
- **No conflicting utilities on one element.** Two utilities for the same property only resolve
  predictably when one is variant-prefixed and the other plain (the prefixed one wins); otherwise make
  the conditions mutually exclusive or emit only the winner. A parent never restyles a child component
  by class — it uses an element variant on itself (`[&_a]:justify-center`, `[&>ul]:flex-row`).
- **What stays a stylesheet, and only this** (the imports in `resources/css/basecamp.css`): `theme.css`;
  `core/focus/focus.css` (the global focus ring); `core/pattern/pattern.css` (the mask and the relative
  SVG url); `core/bard/bard.css` (`.rich-text` rules for editor HTML, which carries no classes — in
  `@layer components`, so a utility on a classed child wins); `core/section/section.css` (the
  sibling-spacing rules, unlayered); `sections/form/form.css` (the inputs Statamic's `{{ field }}`
  renders, keyed on `[data-form-field]`). Unlayered rules beat every utility — hence
  `focus-visible:outline-none!` on the card link. **Each stays order-independent.**
- **Motion is CSS, no animation library.** State changes are `transition-*` utilities on a data or aria
  variant (the mobile menu: `data-open`, `data-covered`, `data-active`, `group-aria-expanded`), each with
  `motion-reduce:transition-none`; the one scripted animation (the logo slots) uses the Web Animations
  API (`element.animate()`). Don't add an animation package. Style, media and container
  queries are arbitrary variants (`[@container_style(--header-scheme:dark)]:hidden`, `motion-safe:…`).
- The `layout.antlers.html` stub carries the sticky-footer column on `<body>` (`flex min-h-dvh flex-col`;
  the footer is `mt-auto`) and the skip link's `sr-only focus:not-sr-only`.

## Conventions and gotchas

- **No hardcoded copy in views.** Every visible string, `aria-label` and Alpine label is
  `{{ trans key="English source string" }}` (params as extra attributes: `{{ trans key=":count out of 5
  stars" :count="stars" }}`), with the Dutch in `lang/nl.json`. English is the addon's default; a site
  with locale `nl` gets Dutch. Dates are `{{ date | iso_format('LL') }}` (locale-aware, the long form: "11 december 2026"), never a fixed
  `d-m-Y`. The names of global sets, navigations, collections and their blueprints (Brand, Legal, Header, Footer, Articles, Main nav, Slices, Business profiles, Team, Page) are **not** translated: they stay English in a Dutch control panel, so don't add them to `lang/nl.json`. CP labels and instructions in fieldsets are English too and translated in the same file —
  add the Dutch line when you add a field, and keep Dutch examples out of English instructions.
- **Variants, one rule.** A section's variant field is `{handle}_variant` (`hero_variant`,
  `cards_variant`, `logos_variant`, `reviews_variant`, `notice_variant`), its partials live in
  `variants/`, and the view always applies a default (`{x_variant ?? 'default'}`). Fields inside a group
  (the section header's `variant`, `settings:variant`) are already namespaced and stay plain.
- **Fieldsets and blueprints are one YAML style** (2-space indent, `- handle:` lists, as PyYAML's block
  style writes them). Keep it when hand-editing so site diffs against upstream stay quiet.
- **Re-pointing a token for a surface** (the button on the primary band, the focus ring on the footer) goes in
  `resources/css/core/surface/surface.css`, keyed on `data-surface`; never a `[--color-…]` class in a view.
- **No icon files in the addon.** The addon ships no `resources/svg`. Every icon a template renders is
  inline `<svg … aria-hidden="true" viewBox="0 0 640 640">` markup sized with
  a utility; the drawings are the few Font Awesome icons the templates need (see
  `.claude/docs/icons/README.md`). Every icon *field* has `set: icons`: the set the provider registers
  on the site's `resources/icons` folder. Never add an icon folder or ship an icon set as files
  (licence terms: this repository is public) — each site holds its own copy in its own repo.
- **No inline comments in component files** (Antlers `{{# #}}`, CSS `/* */`, JS `//`). Everything
  worth explaining — params, presence rules, gotchas, accessibility reasons — goes in the
  component's `.claude/docs/{group}/{name}/README.md` (Usage / Files / Notes / Uses). Change the code → update its README.
- Reference views by **plain slash paths** (`{{ partial src="components/card/card" }}`, `components/card/variants/{variant}`)
  and fieldsets by their namespaced handle (`import: basecamp::core.section_settings`) — an un-namespaced
  import would look in the site's `resources/fieldsets`. The builder is
  `import: basecamp::page_builder` (`resources/fieldsets/page_builder.yaml`).
- Published files are real files in `stubs/`, at the path they get in the site — never heredocs, never
  generated at publish time.
- **Every non-pair partial call is self-closing** (`{{ partial src="components/contact/address" :source="address" /}}`).
  A bare `{{ partial … }}` gets paired with a later `{{ /partial }}` in the same template (the section
  wrapper, a button) — it silently swallows the markup in between, or throws "Unclosed if" / "Unpaired
  else" when the pairing crosses a control structure. Only `core/section/section`, `core/button/button`,
  `core/{type}/{type}`, `components/media_list/media_list` and `components/page_band/page_band` are used as pairs.
- Don't capture a tag's result into a variable (`{{ x = {nav:breadcrumbs} }}` rendered nothing,
  silently). Loop the tag pair directly and gate inside it with loop meta variables
  (`total_results`, `first`, `last`); unbalanced *HTML* across iterations is fine, only Antlers
  pairs must nest (see `components/breadcrumbs/_breadcrumbs`).
- In tests, `Antlers::parse($str, $data)` runs **untrusted** by default and silently skips tags —
  pass `trusted: true` to exercise a tag (see `tests/JsonLdTagTest.php`). Rendering through `view()`
  is unaffected.
- `composer.json` sets `minimum-stability: dev` to track Statamic 6 — expect upstream churn.
