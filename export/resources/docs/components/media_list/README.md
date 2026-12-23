# Media list

An image beside a list of linked rows: each row a bordered link with a label, an optional second line and an arrow. The image takes 3/5 and the list 2/5 of the width on `md+`; on mobile the list sits below the image. Rendered by the asset-with-links and asset-with-contact sections.

## Usage

```antlers
{{ partial src="components/media_list/media_list" }}
    {{ services }}
        {{ partial src="components/media_list/item" :meta="description | strip_tags" /}}
    {{ /services }}
{{ /partial }}
```

`media_list` is a pair: it renders the image and a `<ul>`, and the slot holds the rows. It takes no params and reads a responsive `image` field from the current context (the section's set).

`item` renders one row. It reads `label` and the link fields (`link_type`, `url`, `entry`) from the current context — a `core.link` row — or takes them as params:

```antlers
{{ partial src="components/media_list/item" link_type="tel" :url="phone" :label="'Call us' | trans" :meta="phone" /}}
```

`meta` is the optional second line under the label.

## Files

- `resources/views/components/media_list/_media_list.antlers.html` — `<div class="media-list">` with the image in `.media-list__media` (through `{{ responsive:image }}`) and `<ul class="media-list__list">` around the slot.
- `resources/views/components/media_list/_item.antlers.html` — one `<li class="media-list__item">`: an `<a class="media-list__link">` with the `label`, the `meta` line when given, and an inline arrow svg.
- `resources/css/components/media_list/media-list.css` — BEM block `.media-list` with `__media`, `__image`, `__list`, `__link`, `__text`, `__label`, `__meta`, `__icon`; `__item` is in the markup but has no styles; no modifiers.

## Notes

- A row's `href` and `target` come from the shared `{{ href }}` and `{{ href:target }}` tags (`app/Tags/Href.php`, see `core/button`), so every link type works: `entry`, `url`, `tel`, `email` and `whatsapp`. `url` and `whatsapp` rows open in a new tab, the others in the same one.
- Every row is a link, also when neither an entry nor a URL is filled, so give each row a destination.
- The image honours the asset's focal point: the template passes `image:src:focus_css` as the `--media-focus` custom property, used as `object-position` (default `50% 50%`). The image is absolutely positioned and covers `.media-list__media`, which sets the height (`min-h-60`, `md:min-h-90`, `lg:min-h-120`) and the `rounded-media` corners.
- The rows use `rounded-control` (the `--radius-control` token) and a `muted` hover. The `meta` line is small, `muted-foreground` and breaks long words, so an email address never overflows the row.
- The arrow is decorative (`aria-hidden`); the label is the link's name.
- A pair partial must be closed with `{{ /partial }}`; the `item` calls inside it are self-closing (`/}}`).

## Uses

- The `{{ href }}` tag (`app/Tags/Href.php`) — each row's link.
- `core.link` fieldset (`resources/fieldsets/core/link.yaml`) — the fields a content-driven row reads.
- `theme` — the `--radius-media` and `--radius-control` tokens.
