export const locationHours = () => ({
    active: 0,

    move(step) {
        const tabs = [...this.$refs.tabs.querySelectorAll('[role="tab"]')];

        this.active = (this.active + step + tabs.length) % tabs.length;
        tabs[this.active].focus();
    },
});
