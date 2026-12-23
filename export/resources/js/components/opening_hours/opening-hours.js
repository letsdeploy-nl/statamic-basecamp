const days = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];

export const openingHoursToday = () => ({
    init() {
        const row = this.$el.querySelector(`[data-day="${days[new Date().getDay()]}"]`);

        if (!row) {
            return;
        }

        row.classList.add("opening-hours__row--today");
    },
});
