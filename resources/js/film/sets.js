import trust from './sets/trust.js';
import website from './sets/website.js';
import seo from './sets/seo.js';
import sms from './sets/bulk-sms.js';
import payment from './sets/auto-payment.js';
import reply from './sets/auto-reply.js';
import comments from './sets/comment-reply.js';
import ads from './sets/ads.js';
import subscriptions from './sets/subscriptions.js';
import courses from './sets/courses.js';
import partners from './sets/partners.js';

/* Each set is a generator: it pauses with `yield` between parts so building one never holds up the film.
   It returns { group, update(t, life), shots, mood?, night? }, with t on an eight-second clock.
   `shots` are [time, camera x y z, looking at x y z]. */
export const sets = {
    trust, website, seo, 'bulk-sms': sms, 'auto-payment': payment, 'auto-reply': reply, 'comment-reply': comments, ads, subscriptions, courses, partners,
};
