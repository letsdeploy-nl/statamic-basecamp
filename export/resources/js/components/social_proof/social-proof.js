export const usps = () => ({
    active: 0,
    timer: null,

    init() {
        const items = [...this.$el.children];

        if (items.length < 2 || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            return;
        }

        this.$el.classList.add("usps--rotating");
        items[0].classList.add("usps__item--active");
        requestAnimationFrame(() => this.$el.classList.add("usps--fading"));

        this.timer = setInterval(() => {
            items[this.active].classList.remove("usps__item--active");
            this.active = (this.active + 1) % items.length;
            items[this.active].classList.add("usps__item--active");
        }, 3500);
    },

    destroy() {
        clearInterval(this.timer);
    },
});
