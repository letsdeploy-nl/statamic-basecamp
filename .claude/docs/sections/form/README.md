# Form

Renders a Statamic form in a card in a narrow column, with a header row above it: the optional receiver (a team member's photo and name, with a note or their role) on the left and a WhatsApp button on the right.

## Usage

It ships in the page builder as the `form` set; to hide it from editors, remove that stanza from the site's copy of the builder (`resources/fieldsets/vendor/basecamp/page_builder.yaml`). Create a form in the CP and pick it per placement.

## Fields

- `receiver` — one team member (an entry of the `team` collection); their photo (`featured_image`) and name (`title`) are shown in the form header.
- `receiver_note` — optional short line under the receiver's name (only with a receiver). Left empty, the member's `role` shows there.
- `form` — the Statamic form to render. Nothing renders without it.
- `container_id` — the anchor the page jumps back to after submitting, so the visitor lands on the success message. Use the section's ID (section settings) here, with or without a leading `#`; the template adds the `#` (Statamic only treats a redirect starting with `#` as an anchor on the current page; anything else falls back to the top of the page).

Plus the shared section header and section settings.

## Files

- `resources/views/sections/form/_form.antlers.html` — wraps the body in `core/section/section` with `content_width="narrow"` inside a bordered card (`bg-card`, `rounded-media`).
- `resources/views/sections/form/_fields.antlers.html` — the form itself: header (receiver + WhatsApp button), success/error alerts, field grid, submit button. The `form:create` pair sits in `{{ nocache }}`.
- `resources/fieldsets/sections/form.yaml` — the set fieldset (`import: basecamp::sections.form`).
- `resources/css/sections/form/form.css` — only the form controls: `{{ field }}` renders Statamic's own field views, whose `<input>` / `<textarea>` / `<select>` carry no classes, so they are styled from their wrapper's `[data-form-field]` attribute (control surface, focus ring, placeholder, checkbox/radio accent). Everything else is Tailwind utilities in the views.

## Notes

- Fields lay out on a 6-column grid on `md+`; each field's blueprint `width` lands in `data-width` on the field wrapper (default `100`) and picks its span through `md:data-[width=…]:col-span-…` utilities. Hidden fields render without a wrapper or label.
- On success the fields are replaced by a success message; on errors an alert appears above the fields and per-field errors below each input.
- Spam protection is Turnstile only, added per form as a `turnstile` field in the form blueprint (`letsdeploy/statamic-turnstile`). There is no honeypot input.
- The form is inside `{{ nocache }}`, so with static caching (`half` or `full`) each visitor gets a fresh CSRF token and sees their own success or error message. The receiver header stays cached.
- The WhatsApp button (outline, top right of the header) shows whenever the main business profile has a WhatsApp number (`business_profile:contact:whatsapp`); the button's `{{ href }}` tag strips the number to digits for the `wa.me` link. The header hides itself (`:has`) when it has neither a receiver nor a WhatsApp number, and wraps the button under the receiver on narrow screens.
- The `receiver` field only drives the display; mail delivery is configured on the form in the CP. It is a team member, not a user: the person above a form needs no control-panel account (see `components/team`).
- The UI strings are English source strings in `{{ trans }}`, translated through `lang/nl.json`: the success alert ("Thanks, we received your message and will get back to you!"), the error alert ("Something went wrong. Please try again later or give us a call.") and the submit button ("Send" → "Versturen"). "WhatsApp" is a plain string. Field labels come from the form's blueprint.
- Inputs and alerts use `rounded-control` (the `--radius-control` token), the card `rounded-media`. A focused field takes the `ring` token (`border-ring`, `ring-ring/30`), the same colour as the focus ring elsewhere.
- Statamic renders a checkboxes or radio field as `<label><input> text</label><br>` per option. `form.css` lays each option label out as a row (`flex items-center gap-2`), sizes the box `size-4` and hides the `<br>`: the field wrapper is a flex column, where each `<br>` became an empty line.
- The WhatsApp button in the receiver bar is a primary button (it is the quick alternative to filling the form in) and the submit button sits at the right end of the form from `md`.

## Uses

- `button` — the WhatsApp and submit buttons.
- `business_profile` — the WhatsApp button reads `business_profile:contact:whatsapp`.
