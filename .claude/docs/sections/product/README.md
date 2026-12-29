# Product

A product with its image, title, a short text, its price and a button that puts it in the cart. It sells through the optional `duncanmcclean/statamic-cargo` addon and renders nothing without it.

## Usage

It ships in the page builder as the `product` set, in the Addons group beside Reviews (sets that need another addon installed). A product's own page can also render it directly:

```antlers
{{ partial src="sections/product/product" heading="h1" /}}
```

## Fields

- `product` — one entry. Leave it empty on a product's own page: the section then sells the page itself.
- `heading` — `h2` (default) or `h1`, for when it is the first block on the page.
- `button_label` — optional; the default is "Buy now".
- `intro` — the short text, with the icon list available.
- The section settings every section has (variant, pattern, id, width).

## Files

- `resources/views/sections/product/_product.antlers.html` — wrapped in `{{ if has_shop }}`; image left (uncropped), title, intro and the buy box right, from `md`.
- `resources/views/components/buy_box/_buy_box.antlers.html` — the price and the add-to-cart form (see `components/buy_box`).
- `resources/fieldsets/sections/product.yaml`.
- `src/ServiceProvider.php` — `bootShop()` sets `has_shop` and `shop` on the cascade.

## Notes

- **Only the product block lives here.** The cart page, the checkout, order mails and invoices are Cargo's screens and stay in the site, as do the collection of products and its blueprint.
- **The product field takes any entry**, not only products: an entries field restricted to a `products` collection throws in the control panel on a site that has no such collection, which would break the page builder for every site without a shop.
- **`has_shop`** is true when Cargo's classes exist. Cargo's tags (`cart:add`, `cart:added`) only exist then, so nothing inside the guard runs on other sites.
- The image is the product's `featured_image`, shown whole; covers and packshots are never cropped.
- Give the section an id (`settings:section_id`) and point a page header button at `#that-id` for a "Buy now" button higher up the page.

## Uses

- `section`, `image`, `bard`, `buy_box`, `theme`.
