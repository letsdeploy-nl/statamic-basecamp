export const review = () => ({
    expanded: false,
    isClamped: false,

    init() {
        this.$nextTick(() => {
            const el = this.$refs.content;
            this.isClamped = el ? el.scrollHeight > el.clientHeight + 1 : false;
        });
    },
});
