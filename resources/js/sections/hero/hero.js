export const heroVideo = () => ({
    playing: false,
    ready: false,

    init() {
        const player = this.$refs.player;

        player.addEventListener("play", () => (this.playing = true));
        player.addEventListener("pause", () => (this.playing = false));

        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            player.pause();
        }

        this.playing = !player.paused;
        this.ready = true;
    },

    toggle() {
        const player = this.$refs.player;

        if (player.paused) {
            player.play();
        } else {
            player.pause();
        }
    },
});
