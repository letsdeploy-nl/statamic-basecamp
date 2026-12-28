export const map = () => {
    let instance = null;
    let observer = null;

    return {
        init() {
            observer = new IntersectionObserver(
                (entries) => {
                    if (!entries.some((entry) => entry.isIntersecting)) {
                        return;
                    }

                    observer.disconnect();
                    this.render();
                },
                { rootMargin: "200px" },
            );

            observer.observe(this.$el);
        },

        async render() {
            const { token, mapStyle, latitude, longitude, zoom, markerTitle } = this.$el.dataset;
            const { default: mapboxgl } = await import("./mapbox.js");
            const center = [Number(longitude), Number(latitude)];

            mapboxgl.accessToken = token;

            instance = new mapboxgl.Map({
                container: this.$refs.map,
                style: mapStyle,
                center,
                zoom: Number(zoom),
                cooperativeGestures: true,
            });

            instance.addControl(new mapboxgl.NavigationControl({ showCompass: false }), "top-right");

            const marker = new mapboxgl.Marker({ color: getComputedStyle(this.$refs.marker).color }).setLngLat(center);

            if (markerTitle) {
                marker.setPopup(new mapboxgl.Popup({ offset: 32 }).setText(markerTitle));
            }

            marker.addTo(instance);
        },

        destroy() {
            observer?.disconnect();
            instance?.remove();
        },
    };
};
