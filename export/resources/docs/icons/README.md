# Icons

The kit ships **no icon files**. There is no `resources/svg` folder and no icon set to register.

## Usage

Every icon a template needs is written inline, as plain svg markup with the component's BEM class:

```html
<svg class="card__cta-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path fill="currentColor" d="…"/></svg>
```

Icon fields in the control panel (button prefix/suffix icon, card icon, icon list, navigation item, floating action) use Statamic's built-in icon set — no `set:` key in the fieldset — so editors pick from the icons that ship with Statamic itself.

## Notes

- Inline icons are decorative: they carry `aria-hidden="true"`, and the control around them has the text or `aria-label`.
- They take their size from the class and their colour from the text colour (`fill="currentColor"` on the path, or a `fill-*` utility on the class).
- To change an icon, replace the markup in that template. To use your own set in the CP, register it in a service provider (`Icon::register('name', resource_path('svg'))`) and add `set: name` to the icon fields.
- **Licence.** The inline drawings are Font Awesome icons, the handful the templates need, written into the markup. The kit does not ship the Font Awesome icon set as files and must not: no `resources/svg` folder with their icons. A site that owns a licence adds more icons in its own repository.
- The Google "G" in the review cards is Google's own mark, shown as the source of the review.

