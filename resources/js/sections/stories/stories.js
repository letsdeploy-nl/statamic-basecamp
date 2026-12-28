import EmblaCarousel from "embla-carousel";

export const stories = () => {
    let embla = null;
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

    return {
        canPrev: false,
        canNext: false,

        init() {
            embla = EmblaCarousel(this.$refs.viewport, {
                align: "start",
                containScroll: "trimSnaps",
                slidesToScroll: "auto",
            });

            const update = () => {
                this.canPrev = embla.canScrollPrev();
                this.canNext = embla.canScrollNext();
            };

            embla.on("select", update).on("reInit", update);
            update();
        },

        destroy() {
            embla?.destroy();
        },

        prev() {
            embla.scrollPrev(reduceMotion.matches);
        },

        next() {
            embla.scrollNext(reduceMotion.matches);
        },
    };
};
