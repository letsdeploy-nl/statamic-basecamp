export const marquee = () => ({
    init() {
        this.$nextTick(() => {
            const copy = this.$refs.list.cloneNode(true);
            copy.setAttribute("aria-hidden", "true");
            copy.querySelectorAll("a").forEach((link) => link.setAttribute("tabindex", "-1"));
            this.$refs.track.appendChild(copy);
        });
    },
});

export const logoSlots = () => ({
    stagger: 150,
    pause: 3000,
    timers: [],

    init() {
        this.tracks = [...this.$el.querySelectorAll("[data-slot-track]")];
        this.pool = [...this.$refs.pool.content.children];

        if (!this.pool.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            return;
        }

        this.onVisibility = () => {
            this.stop();

            if (!document.hidden) {
                this.later(() => this.round(), this.pause);
            }
        };
        document.addEventListener("visibilitychange", this.onVisibility);

        this.later(() => this.round(), this.pause);
    },

    destroy() {
        document.removeEventListener("visibilitychange", this.onVisibility);
        this.stop();
        this.tracks?.forEach((track) => track.getAnimations({ subtree: true }).forEach((animation) => animation.cancel()));
    },

    stop() {
        this.timers.forEach(clearTimeout);
        this.timers = [];
    },

    later(callback, delay) {
        this.timers.push(setTimeout(callback, delay));
    },

    round() {
        this.timers = [];

        this.tracks.forEach((track, index) => this.later(() => this.roll(track), index * this.stagger));
        this.later(() => this.round(), this.tracks.length * this.stagger + this.pause);
    },

    roll(track) {
        if (track.childElementCount > 1) {
            return;
        }

        const next = this.pool.shift();

        if (!next) {
            return;
        }

        const current = track.firstElementChild;

        track.appendChild(next);

        const timing = { duration: 300, easing: "ease-out", fill: "forwards" };
        const leave = current.animate({ opacity: [1, 0], transform: ["translateY(0)", "translateY(-8px)"] }, timing);
        const enter = next.animate({ opacity: [0, 1] }, timing);

        leave.finished
            .then(() => {
                current.remove();
                leave.cancel();
                enter.cancel();
                this.pool.push(current);
            })
            .catch(() => {});
    },
});
