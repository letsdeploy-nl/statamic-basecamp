# Header

Sticky site header with the logo, the main navigation (with dropdown menus), call-to-action buttons and a full-screen mobile menu (sidenav). The starter layout renders it at the top of every page.

## Usage

```antlers
{{ partial src="shell/header/header" /}}
```

The layout already does this, and `header.css` / `header.js` are imported in the site's `site.css` /
`site.js`. Alpine.js, GSAP and `@alpinejs/focus` must be in the site bundle (`npm install @alpinejs/focus`; `site.js` registers the plugin with `Alpine.plugin(focus)`).

## Files

- `resources/views/shell/header/_header.antlers.html` — the header bar: logo, the `<nav>` (labelled "Main menu") with `{{ nav:main_nav }}` top-level items (link plus dropdown toggle when an item has children), the `header:actions` buttons and the mobile menu toggle; includes the sidenav.
- `resources/views/shell/header/_sidenav.antlers.html` — mobile menu (a `<nav>` labelled "Mobile menu"): top-level items, the actions as the last list item, and one sliding submenu panel per item with children.
- `resources/views/shell/header/nav/_item.antlers.html` — one dropdown entry: an item with children renders as `nav/group`, otherwise as `nav/leaf`.
- `resources/views/shell/header/nav/_group.antlers.html` — labelled group: the item title is the label, its children render as leaves below it.
- `resources/views/shell/header/nav/_leaf.antlers.html` — dispatches to `nav/{variant}` (`simple` | `description` | `icon`); no variant falls back to `simple`.
- `resources/views/shell/header/nav/_simple.antlers.html` — title-only link, styled like a top-level item.
- `resources/views/shell/header/nav/_description.antlers.html` — link with a supporting description below the title.
- `resources/views/shell/header/nav/_icon.antlers.html` — icon tile with title and description (the mega-menu card).
- `resources/fieldsets/shell/nav_item.yaml` — fieldset `shell.nav_item`, imported by the main nav blueprint: `variant` (`simple` default, `description`, `icon`), `description` (shown for `description`/`icon`), `icon` (shown for `icon`).
- `resources/css/shell/header/header.css` — built on its tokens in `resources/css/theme.css`: `--color-header` / `--color-header-foreground` (`bg-header` / `text-header-foreground`, default `--color-background` / `--color-foreground`), `--header-scheme` (`light`, `dark` in a `prefers-color-scheme: dark` media rule), `--header-logo-height` (`2rem`) and the bar height `--spacing-header` / `--spacing-header-md` (`4rem` / `5rem` from `md`; the utilities `h-header`, `md:h-header-md` and, for the dropdown's offset, `top-header-md`). The side padding is `px-gutter`; top-level items are `rounded-button` pills, dropdown items `rounded-control`. It holds all the header's BEM blocks: `.header` (`__bar`, `__logo--light/--dark`, `__site-name`, `__nav`, `__nav-list`, `__nav-trigger--open`, `__nav-toggle`, `__nav-chevron--open`, `__dropdown--open`, `__dropdown-grid`, `__actions`, `__toggle`), `.sidenav`, and the nav variants `.nav-simple`, `.nav-description`, `.nav-icon`, `.nav-group`.
- `resources/js/shell/header/header.js` — two Alpine components: `x-data="dropdown"` (`toggle`, `open`, `close`, `clickOutside`) and `x-data="mobileMenu"` with GSAP timelines (`toggleMenu`, `openSubmenu`, `closeSubmenu`).
- Also published: `resources/blueprints/globals/header.yaml` (Header global: `actions` replicator of `button` sets), `resources/blueprints/navigation/main_nav.yaml` (imports `nav_item`), `content/globals/header.yaml` and `content/navigation/main_nav.yaml` (pages collection, `max_depth: 3`). The global and nav need these content files to appear in the CP.

## Notes

- A parent item's link and chevron toggle are separate elements (the link navigates, the button opens the dropdown) wrapped in `.header__nav-trigger`, which carries the hover/open pill so both read as one control.
- `.header__bar` is not positioned, so the dropdowns (`absolute w-full`) and the mobile logo resolve against the sticky `.header` and span the full viewport width rather than the `max-w-wide` bar.
- On mobile (below `md`) the logo link (`.header__home`) is centred in the bar, absolutely positioned, with the menu toggle on the right; from `md` it sits back in the flow on the left.
- Editors fill the Header global's `actions` (shown right of the nav on desktop, and at the bottom of the mobile menu) and the Main navigation tree. Each action dispatches to `core/{type}/{type}`, i.e. `core/button/button`.
- Nav item `variant` only applies to links inside a dropdown; top-level items and groups ignore it.
- The logos come from the Brand global (`brand:logo_on_light`, `brand:logo_on_dark`). Which one shows is picked in CSS by a style query on `--header-scheme` (`light` | `dark`). Set it to match when you recolor `--color-header`. With both logos set, both images render and the style query switches between them; with only one of the two set (either one), that one shows in both schemes; with neither, the link shows `site:name` as text (`.header__site-name`, `font-heading`) so it is never left without an accessible name. The footer follows the same rule. Their height is `--header-logo-height` (default `2rem`); raise it for a square or stacked logo, staying under about `3rem` / `3.5rem` for the default `4rem` / `5rem` bar (or raise `--spacing-header` / `--spacing-header-md` with it), and set a larger value for desktop in a `@media (width >= 48rem) { :root { … } }` rule in `theme.css`.
- Desktop dropdowns follow the disclosure pattern: an item with children renders its title as a normal link (so its own page stays reachable) followed by a chevron `<button>` (`.header__nav-toggle`, labelled "Submenu :title") carrying `aria-expanded` and `aria-controls` (ids via `x-id`). No `aria-haspopup`: that would announce a `role="menu"`. The dropdown opens on hovering the item and on clicking the toggle, and closes on mouse leave, outside click and Escape (focus returns to the toggle).
- A closed dropdown is `visibility: hidden` (`invisible`, transitioned together with the opacity), not just transparent, so its links leave the tab order and the accessibility tree.
- `nav/_item` takes an optional `on_click` param, passed down through group and leaf, that attaches an Alpine `@click` to every link it produces. The sidenav passes `on_click="toggleMenu()"` so the mobile menu closes after navigation.
- While the mobile menu is open the whole `<header>` is a focus trap (`x-trap.inert.noscroll.noautofocus="isActive"`, from `@alpinejs/focus`): Tab cycles through the logo, the toggle and the menu and never reaches the page behind the overlay; `.inert` sets `aria-hidden` on everything outside the header (skip link, `main`, footer) so screen readers skip it too; `.noscroll` locks the page scroll; `.noautofocus` leaves focus on the toggle. The trap sits on the header, not the sidenav, because the toggle lives in the header bar and must stay usable to close the menu. Closing the menu releases the trap, which returns focus to the toggle.
- Escape on the window closes the mobile menu when open. The toggle is labelled "Menu" and has `aria-expanded` and `aria-controls="sidenav"`; submenu buttons carry `aria-expanded`/`aria-controls`, the back button is labelled "Back".
- Every label ("Main menu", "Mobile menu", "Submenu :title", "Menu", "Back") is an English source string in `{{ trans }}`, translated through `lang/nl.json` ("Hoofdmenu", "Mobiel menu", "Terug").
- Whatever is off-screen in the mobile menu is `inert`, so it is neither focusable nor announced: the whole sidenav while closed (`:inert="!isActive"`), the main list while a submenu is open, every submenu but the active one, and the back button without a submenu. Each starts with a static `inert` until Alpine binds it. Because `inert` drops focus from an element that becomes hidden, opening a submenu moves focus to its first link and the back button returns it to the submenu's button.
- The mobile menu fills the screen below its own `h-header` header row (the `--spacing-header` token, as tall as the bar): `.sidenav` is a flex column and `.sidenav__body` takes the rest (`flex-1 min-h-0`). The main list and each submenu scroll on their own (`overflow-y-auto overscroll-contain`), so a long menu stays reachable; the page underneath is locked by the focus trap's `.noscroll`. The actions item is pushed to the bottom with `mt-auto` when the list is short and simply comes last when it scrolls.
- Items with class `mobile-menu-item` join the GSAP stagger when the menu opens. Closing the menu also closes any open submenu.
- Reduced motion: with `prefers-reduced-motion: reduce`, the timelines jump straight to their end/start state instead of tweening. The menu still opens and closes, just without movement.
- Breakpoints: the nav shows from `md`, the toggle and sidenav are `md:hidden`, and `.header__actions` only shows from `lg`.
