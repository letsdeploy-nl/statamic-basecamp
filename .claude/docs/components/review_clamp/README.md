# Review clamp

Alpine data for the "Read more / Read less" toggle on clamped review and testimonial text. JavaScript only: no view of its own.

## Usage

The addon's `resources/js/basecamp.js` registers it. Markup opts in with `x-data="review"`, an `x-ref="content"` on the text element and a toggle bound to `expanded` / `isClamped`:

```antlers
<article x-data="review" x-id="['testimonial-content']">
    <div x-ref="content" :id="$id('testimonial-content')" :class="!expanded && 'line-clamp-5'">{{ content }}</div>
    <button type="button" x-show="isClamped" @click="expanded = !expanded" :aria-expanded="expanded" :aria-controls="$id('testimonial-content')">…</button>
</article>
```

## Files

- `resources/js/components/review_clamp/review-clamp.js` — one Alpine component: `review` (`expanded`, `isClamped`).

## Notes

- `isClamped` is measured on `$nextTick` while the text is still clamped (`scrollHeight > clientHeight + 1`), so an overflow means there is more to read; the toggle only shows then. Without an `x-ref="content"` it stays `false`.
- The clamp itself is a line-clamp utility owned by the consumer: its `:class` binding adds it while `expanded` is false (`line-clamp-5` on the testimonial).
- Exports plain data factories and never imports `alpinejs`; `resources/js/basecamp.js` registers them with `Alpine.data`, and the site's `site.js` starts Alpine.
- Used by the `testimonial` component (`x-data="review"`) and by `sections/reviews` (`x-data="review"` on each Google review). Check both before removing it.
