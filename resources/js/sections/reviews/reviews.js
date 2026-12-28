import EmblaCarousel from "embla-carousel";
import Autoplay from "embla-carousel-autoplay";

export const reviewCarousel = () => {
    let embla = null;
    let autoplay = null;
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    return {
        playing: !reduceMotion.matches,
        hovering: false,
        focused: false,

        init() {
            autoplay = Autoplay({
                delay: 6000,
                playOnInit: this.playing,
                stopOnFocusIn: false,
                jump: reduceMotion.matches,
            });

            embla = EmblaCarousel(
                this.$refs.viewport,
                { align: "start", loop: true },
                [autoplay],
            );

            embla.on("pointerDown", () => {
                this.playing = false;
            });
        },

        destroy() {
            embla?.destroy();
        },

        resume() {
            if (this.playing && !this.hovering && !this.focused) autoplay.play();
        },

        pause() {
            autoplay.stop();
        },

        enter() {
            this.hovering = true;
            this.pause();
        },

        leave() {
            this.hovering = false;
            this.resume();
        },

        focusIn() {
            this.focused = true;
            this.pause();
        },

        focusOut(event) {
            if (this.$root.contains(event.relatedTarget)) return;
            this.focused = false;
            this.resume();
        },

        toggle() {
            this.playing = !this.playing;
            this.playing ? autoplay.play() : this.pause();
        },

        prev() {
            embla.scrollPrev(reduceMotion.matches);
            autoplay.reset();
        },

        next() {
            embla.scrollNext(reduceMotion.matches);
            autoplay.reset();
        },
    };
};
