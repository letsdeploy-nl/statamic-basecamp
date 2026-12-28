export const usps = () => ({
    active: 0,
    timer: null,

    init() {
        const items = [...this.$el.children];

        if (items.length < 2 || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            return;
        }

        this.$el.dataset.rotating = "";
        items[0].dataset.active = "";
        requestAnimationFrame(() => (this.$el.dataset.fading = ""));

        this.timer = setInterval(() => {
            delete items[this.active].dataset.active;
            this.active = (this.active + 1) % items.length;
            items[this.active].dataset.active = "";
        }, 3500);
    },

    destroy() {
        clearInterval(this.timer);
    },
});
