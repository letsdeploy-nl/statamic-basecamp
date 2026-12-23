import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import { review } from './components/review_clamp/review-clamp.js';
import { dropdown, mobileMenu } from './shell/header/header.js';
import { marquee, logoSlots } from './sections/logos/logos.js';
import { stories } from './sections/stories/stories.js';
import { reviewCarousel } from './sections/reviews/reviews.js';
import { heroVideo } from './sections/hero/hero.js';
import { usps } from './components/social_proof/social-proof.js';
import { openingHoursToday } from './components/opening_hours/opening-hours.js';
import { locationHours } from './sections/location_hours/location-hours.js';

export default function basecamp(Alpine) {
    Alpine.plugin(collapse);
    Alpine.plugin(focus);
    Alpine.data('review', review);
    Alpine.data('dropdown', dropdown);
    Alpine.data('mobileMenu', mobileMenu);
    Alpine.data('marquee', marquee);
    Alpine.data('logoSlots', logoSlots);
    Alpine.data('stories', stories);
    Alpine.data('reviewCarousel', reviewCarousel);
    Alpine.data('heroVideo', heroVideo);
    Alpine.data('usps', usps);
    Alpine.data('openingHoursToday', openingHoursToday);
    Alpine.data('locationHours', locationHours);
}
