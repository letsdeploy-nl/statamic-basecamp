# Review clamp

Alpine data for the "Read more / Read less" toggle on clamped review and testimonial text. JavaScript only: no view or CSS of its own.

## Usage

The site's `resources/js/site.js` imports it. Markup opts in with `x-data="review"`, an `x-ref="content"` on the text element and a toggle bound to `expanded` / `isClamped`:

```antlers
<article x-data="review" x-id="['testimonial-content']">
    <div x-ref="content" :id="$id('testimonial-content')" :class="!expanded && 'testimonial__content--clamped'">{{ content }}</div>
    <button type="button" x-show="isClamped" @click="expanded = !expanded" :aria-expanded="expanded" :aria-controls="$id('testimonial-content')">…</button>
</article>
```

## Files

- `resources/js/components/review_clamp/review-clamp.js` — one Alpine component: `review` (`expanded`, `isClamped`).

## Notes

- `isClamped` is measured on `$nextTick` while the text is still clamped (`scrollHeight > clientHeight + 1`), so an overflow means there is more to read; the toggle only shows then. Without an `x-ref="content"` it stays `false`.
- The clamp itself is CSS owned by the consumer (`.testimonial__content--clamped`, `.review__content--clamped`).
- Exports plain data factories and never imports `alpinejs`; the site's `resources/js/site.js` registers them with `Alpine.data` and starts Alpine.
- Used by the `testimonial` component (`x-data="review"`) and by `sections/reviews` (`x-data="review"` on each Google review). Check both before removing it.
