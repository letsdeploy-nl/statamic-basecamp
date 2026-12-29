export const articleContents = () => {
    let observer = null;

    return {
        items: [],
        active: null,
        open: false,

        init() {
            const body = this.$root.closest("article")?.querySelector("[data-article-body]");
            const headings = body ? [...body.querySelectorAll("h2")] : [];
            const taken = new Set();

            this.items = headings.map((heading, index) => {
                const base =
                    heading.id ||
                    heading.textContent
                        .trim()
                        .toLowerCase()
                        .normalize("NFD")
                        .replace(/[\u0300-\u036f]/g, "")
                        .replace(/[^a-z0-9]+/g, "-")
                        .replace(/^-|-$/g, "") ||
                    `section-${index + 1}`;
                let id = base;

                for (let n = 2; taken.has(id) || (document.getElementById(id) && document.getElementById(id) !== heading); n++) {
                    id = `${base}-${n}`;
                }

                taken.add(id);
                heading.id = id;

                return { id, title: heading.textContent.trim() };
            });

            if (!headings.length) {
                return;
            }

            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            this.active = entry.target.id;
                        }
                    });
                },
                { rootMargin: "0px 0px -70% 0px" },
            );

            headings.forEach((heading) => observer.observe(heading));
        },

        destroy() {
            observer?.disconnect();
        },
    };
};
