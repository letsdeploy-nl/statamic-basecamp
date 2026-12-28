import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import { openingHoursToday } from './components/opening_hours/opening-hours.js';
import { review } from './components/review_clamp/review-clamp.js';
import { usps } from './components/social_proof/social-proof.js';
import { heroVideo } from './sections/hero/hero.js';
import { logoSlots, marquee } from './sections/logos/logos.js';
import { map } from './sections/map/map.js';
import { reviewCarousel } from './sections/reviews/reviews.js';
import { stories } from './sections/stories/stories.js';
import { dropdown, mobileMenu } from './shell/header/header.js';

export const components = {
    dropdown,
    heroVideo,
    logoSlots,
    map,
    marquee,
    mobileMenu,
    openingHoursToday,
    review,
    reviewCarousel,
    stories,
    usps,
};

export default function basecamp(Alpine) {
    Alpine.plugin(collapse);
    Alpine.plugin(focus);

    Object.entries(components).forEach(([name, factory]) => Alpine.data(name, factory));
}
