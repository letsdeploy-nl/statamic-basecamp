# Icons

The addon ships **no icon files**. Templates carry their icons inline; the icons an editor picks come from the site's own `resources/icons` folder.

## Usage

Every icon a template needs is written inline, as plain svg markup sized with a utility:

```html
<svg class="w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path fill="currentColor" d="…"/></svg>
```

Icon fields in the control panel (button prefix/suffix icon, card icon, icon list, navigation item, floating action) all have `set: icons`. The provider registers that set on the site's `resources/icons` folder: one `.svg` per icon, the file name is the icon's name. Our sites put Font Awesome Pro's `svgs-full/solid` folder there (`check.svg`, `scissors.svg`, …).

## Notes

- Inline icons are decorative: they carry `aria-hidden="true"`, and the control around them has the text or `aria-label`.
- They take their size from the class and their colour from the text colour (`fill="currentColor"` on the path, or a `fill-*` utility on the class).
- To change an inline icon, replace the markup in that template. To change what editors pick from, change the files in the site's `resources/icons`; no fieldset has to be overridden.
- Without a `resources/icons` folder the `icons` set points at Statamic's built-in icons, so the fields keep working. The names differ (`checkmark`, not `check`), and the icon list's default (`check`) then draws nothing.
- The files should paint with `fill="currentColor"` (Font Awesome's do), so an icon takes the colour of the text around it.
- **Licence.** The inline drawings are Font Awesome icons, the handful the templates need, written into the markup. The addon does not ship the Font Awesome icon set as files and must not: this repository is public and the Pro licence does not allow it. Each site holds the files in its own private repository.
- The Google "G" in the review cards is Google's own mark, shown as the source of the review.

