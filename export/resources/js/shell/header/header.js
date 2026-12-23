import { gsap } from "gsap";

export const dropdown = () => ({
    isOpen: false,

    toggle() {
        this.isOpen = !this.isOpen;
    },

    open() {
        this.isOpen = true;
    },

    close() {
        this.isOpen = false;
    },

    clickOutside() {
        this.isOpen = false;
    },
});

export const mobileMenu = () => ({
    isActive: false,
    activeSubmenu: null,
    menuTimeline: null,
    iconTimeline: null,
    submenuTimelines: {},
    prefersReducedMotion: window.matchMedia("(prefers-reduced-motion: reduce)").matches,

    play(timeline) {
        this.prefersReducedMotion ? timeline.progress(1) : timeline.play();
    },

    rewind(timeline) {
        this.prefersReducedMotion ? timeline.progress(0) : timeline.reverse();
    },

    init() {
        this.createMenuTimeline();
        this.createIconTimeline();
        this.createSubmenuTimelines();
    },

    createSubmenuTimelines() {
        this.$refs.sidenav.querySelectorAll("[data-submenu]").forEach((ref) => {
            this.submenuTimelines[ref.dataset.submenu] = gsap
                .timeline({ paused: true })
                .to(this.$refs.mainMenu, {
                    x: -40,
                    opacity: 0,
                    duration: 0.3,
                    ease: "power2.inOut",
                })
                .fromTo(
                    ref,
                    { x: 40, opacity: 0, pointerEvents: "none" },
                    {
                        x: 0,
                        opacity: 1,
                        duration: 0.3,
                        ease: "power2.inOut",
                        pointerEvents: "auto",
                    },
                    "-=0.15",
                )
                .fromTo(
                    this.$refs.backButton,
                    { x: 10, opacity: 0 },
                    { x: 0, opacity: 1, duration: 0.2, ease: "power2.out" },
                    "-=0.25",
                );
        });
    },

    createMenuTimeline() {
        const nav = this.$refs.sidenav;
        const items = this.$refs.mainMenu.querySelectorAll(".mobile-menu-item");

        this.menuTimeline = gsap
            .timeline({
                paused: true,
            })
            .from(nav, {
                yPercent: -100,
                opacity: 0,
                duration: 0.4,
                ease: "power3.out",
            })
            .from(
                items,
                {
                    opacity: 0,
                    y: 20,
                    stagger: 0.05,
                    duration: 0.3,
                    ease: "power2.out",
                },
                "-=0.2",
            );
    },

    createIconTimeline() {
        const line1 = this.$refs.line1;
        const line2 = this.$refs.line2;

        if (!line1 || !line2) return;

        this.iconTimeline = gsap
            .timeline({ paused: true })
            .to([line1, line2], {
                duration: 0.3,
                ease: "power2.inOut",
            })
            .to(
                line1,
                {
                    attr: { x1: 5, y1: 5, x2: 19, y2: 19 },
                    duration: 0.3,
                    ease: "power2.inOut",
                },
                0,
            )
            .to(
                line2,
                {
                    attr: { x1: 5, y1: 19, x2: 19, y2: 5 },
                    duration: 0.3,
                    ease: "power2.inOut",
                },
                0,
            );
    },

    toggleMenu() {
        this.isActive = !this.isActive;

        if (this.isActive) {
            this.play(this.menuTimeline);
            this.play(this.iconTimeline);
        } else {
            this.rewind(this.menuTimeline);
            this.rewind(this.iconTimeline);
            this.closeSubmenu();
        }
    },

    openSubmenu(id) {
        this.activeSubmenu = id;
        this.play(this.submenuTimelines[id]);
        this.$nextTick(() => document.getElementById(`sidenav-submenu-${id}`)?.querySelector("a")?.focus());
    },

    closeSubmenu() {
        if (!this.activeSubmenu) return;
        const id = this.activeSubmenu;
        this.rewind(this.submenuTimelines[id]);
        this.activeSubmenu = null;
        this.$nextTick(() => this.$refs.sidenav.querySelector(`[aria-controls="sidenav-submenu-${id}"]`)?.focus());
    },
});
