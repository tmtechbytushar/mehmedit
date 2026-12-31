/* A post gathers questions; each one is answered the moment it lands. */
import { C } from '../pen.js';
import { clamp, dice, go, inOut, mix, spring } from '../motion.js';

const PEOPLE = [['#e2a354', '#7a4b16'], ['#8fdcb9', '#0b4a36'], ['#f0b9a6', '#8d3f2c']];

export default function* (kit, words) {
    const phone = kit.phone(2.15);
    phone.position.set(-2.1, 2.28, 0.4);
    const [love, foot] = [[18, 568, 54, 54], [14, 686, 362, 84]].map((area) => phone.front.window(...area));
    const post = (t) => {
        const done = go(t, 5.55, 0.35);
        const liked = go(t, 1.2, 0.2);
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.dot(48, 98, 25, C.accent);
            pen.icon('bolt', 34, 83, 30, C.mint);
            pen.text(words.page, 86, 96, 27, { weight: 700, max: W - 110 });
            pen.dot(92, 117, 5, C.accent);
            pen.text(words.assistant, 104, 124, 20, { fill: C.accent, weight: 500 });
            pen.box(0, 146, W, 408, 0, pen.fade(0, 146, W, 408, ['#17805d', '#052317'], 0.6));
            for (let i = 0; i < 5; i += 1) pen.dot(W / 2, 350, 90 + i * 46, null, 'rgb(143 220 185 / .13)', 2);
            pen.icon('heart', 24, 574, 42, liked ? C.red : null, liked ? C.red : C.muted);
            pen.box(84, 580, 38, 30, 9, null, { stroke: C.muted, width: 4 });
            pen.icon('send', 144, 575, 38, null, C.muted);
            pen.text(words.tee, 24, 664, 32, { weight: 800, max: W - 190 });
            pen.text(words.prices[0], W - 24, 664, 32, { weight: 800, fill: C.accent, align: 'right' });
            pen.box(20, 692, W - 40, 72, 18, done ? '#d9f3e6' : C.panel);
            if (done) { pen.dot(60, 728, 21, C.accent); pen.tick(60, 728, 20, C.white, done); pen.c.globalAlpha = done; pen.text(words.answered, 94, 738, 28, { fill: C.accent, weight: 700, max: W - 130 }); pen.c.globalAlpha = 1; }
            else { pen.box(44, 722, 180, 12, 6, '#c8d6ce'); pen.dot(W - 60, 728, 17, '#c8d6ce'); }
            pen.box(W / 2 - 64, H - 16, 128, 6, 3, C.ink);
        };
        phone.draw('page', picture);
        love.draw(liked > 0, picture);
        foot.draw(done.toFixed(2), picture);
    };
    yield;
    const shirt = kit.tee(1.62);
    shirt.position.set(0, 0.42, 0.55);
    phone.add(shirt);

    yield;
    const pen = kit.canvas(1, 1).pen;
    const threads = words.comments.map(([question, answer], i) => {
        const y = 3.92 - i * 1.32;
        const w = Math.min(3.2, (pen.width(question, 40, 600) + 150) / 180);
        const ask = kit.card(w, 0.6, { r: 0.3, d: 0.09, px: 180 });
        ask.draw('a', (p, W, H) => {
            p.box(0, 0, W, H, 0, C.white);
            p.dot(56, H / 2, 38, PEOPLE[i][0]);
            p.icon('person', 30, H / 2 - 27, 52, PEOPLE[i][1]);
            p.text(question, 110, H / 2 + 14, 40, { max: W - 135 });
        });
        ask.home = [0.1 + w / 2, y, 0.55 - i * 0.12];
        const v = Math.min(3.4, (pen.width(answer, 40, 700) + 130) / 180);
        const say = kit.card(v, 0.6, { r: 0.3, d: 0.11, body: 'mint', glow: 0.6, px: 180 });
        say.draw('b', (p, W, H) => {
            p.box(0, 0, W, H, 0, p.fade(0, 0, W, H, ['#a8ebcb', '#7fd3ad']));
            p.dot(54, H / 2, 33, C.bottle);
            p.icon('bolt', 34, H / 2 - 21, 41, C.mint);
            p.text(answer, 102, H / 2 + 14, 40, { weight: 700, fill: C.deep, max: W - 126 });
        });
        say.home = [0.58 + v / 2, y - 0.65, 0.85 - i * 0.12];
        const flash = kit.glow(2.6, '#8fdcb9', 0);
        flash.scale.y = 0.6;
        return { ask, say, flash, asked: 0.95 + i * 0.5, said: 2.85 + i * 0.85 };
    });

    yield;
    const roll = dice(17);
    const hearts = Array.from({ length: 11 }, (_, i) => {
        const heart = kit.puff('M12 21C5 15.800 2 12.300 2 8.300 2 5.200 4.400 3 7.200 3 9.200 3 11 4 12 5.800 13 4 14.800 3 16.800 3 19.600 3 22 5.200 22 8.300c0 4-3 7.500-10 12.700z', i % 3 === 1 ? 'warm' : 'red', { size: 0.2 + roll() * 0.13, depth: 0.05, bevel: 0.035 });
        return Object.assign(heart, { at: 1.1 + i * 0.52, x: -3.05 + (roll() - 0.5) * 0.5, wide: 0.2 + roll() * 0.3, turn: roll() * 6 });
    });

    yield;
    const group = kit.group(phone, ...threads.flatMap(({ ask, say, flash }) => [ask, say, flash]), ...hearts);
    return {
        group,
        mood: ['#2fae80', '#cf6f5c'],
        shots: [
            [0, -3.9, 2.7, 7.6, -1.9, 2.3, 0.3], [1.3, -2.6, 2.7, 8.0, -0.9, 2.5, 0.3], [2.6, 0.2, 3.1, 8.3, 0.5, 2.6, 0.3], [4.0, 1.7, 2.6, 8.2, 0.7, 2.45, 0.3],
            [5.3, 1.9, 2.3, 8.5, 0.5, 2.2, 0.3], [6.6, 0.2, 2.7, 9.8, 0, 2.3, 0], [8, -0.5, 2.9, 10.5, 0, 2.3, 0],
        ],
        update(t, life = 0) {
            post(t);
            phone.rotation.set(-0.02, 0.3 - go(t, 4.6, 2, inOut) * 0.1, 0);
            phone.position.y = 2.28 + Math.sin(life * 1.2) * 0.02;
            const born = spring(t, 0.55, 7, 0.6);
            shirt.scale.setScalar(Math.max(0.001, born));
            shirt.rotation.set(0.06, -0.55 + t * 0.14 + (1 - clamp(born)) * -2.4, Math.sin(life * 0.9) * 0.02);
            threads.forEach(({ ask, say, flash, asked, said }, i) => {
                const a = spring(t, asked, 8, 0.66);
                ask.visible = a > 0;
                ask.position.set(mix(4.4, ask.home[0], a), ask.home[1] + Math.sin(life * 1.1 + i) * 0.014, mix(2.4, ask.home[2], clamp(a)));
                ask.rotation.set(0, -0.1 - (1 - clamp(a)) * 0.9, 0);
                const s = spring(t, said, 10, 0.55);
                say.visible = s > 0;
                say.scale.setScalar(Math.max(0.001, s));
                say.position.set(mix(ask.home[0] - 0.4, say.home[0], s), mix(ask.home[1], say.home[1], s) + Math.sin(life * 1.1 + i + 0.7) * 0.014, mix(ask.home[2], say.home[2], s));
                say.rotation.set((1 - clamp(s)) * -0.9, -0.1, 0);
                flash.position.set(say.home[0], say.home[1], say.home[2] - 0.2);
                flash.material.opacity = t > said ? Math.exp(-(t - said) * 4) * 0.95 : 0;
            });
            hearts.forEach((heart) => {
                const x = (t - heart.at) / 2.4;
                heart.visible = x > 0 && x < 1;
                if (!heart.visible) return;
                heart.position.set(heart.x + Math.sin(x * 7 + heart.turn) * heart.wide * x, 1.1 + x * 3.3, 0.95 + Math.cos(heart.turn) * 0.2);
                heart.rotation.set(0, Math.sin(x * 5 + heart.turn) * 0.7, Math.sin(x * 6 + heart.turn) * 0.25);
                heart.scale.setScalar(Math.min(1, x * 7) * Math.min(1, (1 - x) * 4));
            });
        },
    };
}
