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

    init() {
        this.$refs.mainMenu
            .querySelectorAll("[data-mobile-menu-item]")
            .forEach((item, index) => item.style.setProperty("--i", index));
    },

    toggleMenu() {
        this.isActive = !this.isActive;

        if (!this.isActive) {
            this.closeSubmenu();
        }
    },

    openSubmenu(id) {
        this.activeSubmenu = id;
        this.$nextTick(() => document.getElementById(`sidenav-submenu-${id}`)?.querySelector("a")?.focus());
    },

    closeSubmenu() {
        if (!this.activeSubmenu) return;
        const id = this.activeSubmenu;
        this.activeSubmenu = null;
        this.$nextTick(() => this.$refs.sidenav.querySelector(`[aria-controls="sidenav-submenu-${id}"]`)?.focus());
    },
});
