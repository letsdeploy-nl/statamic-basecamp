# Buy box

The price of a product and the button that puts it in the cart. Used by the Product section; a site's own product template can render it too.

## Usage

```antlers
{{ partial src="components/buy_box/buy_box" :product="page" label="Bestel de gids" /}}
```

- `product` — the product entry (its `price` and `id` are read).
- `label` — optional button text; the default is "Buy now".

## Files

- `resources/views/components/buy_box/_buy_box.antlers.html`.

## Notes

- **Needs Cargo.** It calls Cargo's `cart:add` and `cart:added` tags; render it only where `has_shop` is true (the Product section does).
- The price is Cargo's formatted `price`; without one it reads "Free". The tax note follows Cargo's `price_includes_tax` setting, passed in as `shop:prices_include_tax` so the view reads no config.
- After adding, the visitor goes to `shop:cart_url`: the site's route named `cart` when it has one, else Cargo's checkout route. A product already in the cart shows a "To the cart" button instead of the form.
- The form and its state sit in `{{ nocache }}`, so with static caching every visitor sees their own cart state and gets a fresh token.
- Validation errors come from Statamic's `get_errors:all`.
- Strings: "incl. VAT", "excl. VAT", "Free", "Buy now", "To the cart", "This product is already in your cart.".

## Uses

- `button`, `theme`.
