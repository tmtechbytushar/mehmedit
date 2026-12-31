/* A search is typed. Every fix on the site lifts it one place, until it stands first. */
import { C } from '../pen.js';
import { clamp, go, inOut, press, spring } from '../motion.js';

const LIFTS = [2.95, 3.95, 4.95, 5.9];
const place = (rank) => 3.36 - rank * 0.8;

export default function* (kit, words) {
    const letters = [...new Intl.Segmenter('bn', { granularity: 'grapheme' }).segment(words.query)].map(({ segment }) => segment);
    const bar = kit.card(6, 0.72, { r: 0.36, d: 0.14 });
    const type = (t) => {
        const count = Math.round(letters.length * go(t, 0.65, 1.05, (x) => x));
        const caret = t < 2 && (count < letters.length || Math.floor(t * 3) % 2 === 0);
        const push = press(t, 1.95);
        bar.draw(`${count}${caret}${push.toFixed(2)}`, (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.icon('search', 34, H / 2 - 25, 50, null, C.accent);
            const text = letters.slice(0, count).join('');
            pen.text(text, 108, H / 2 + 16, 48, { weight: 600, max: W - 320 });
            if (caret) pen.box(114 + pen.width(text, 48, 600), H / 2 - 27, 4, 54, 2, C.accent);
            pen.dot(W - 72, H / 2, 50 - push * 6, C.accent);
            pen.icon('search', W - 96, H / 2 - 24, 48, null, C.white);
        });
    };
    bar.position.set(0.1, 4.38, 0.35);

    yield;
    const others = words.others.slice(0, 4).map((title, i) => {
        const card = kit.card(6, 0.68, { r: 0.1, glow: 0.3 });
        card.draw('o', (pen, W, H) => {
            pen.box(0, 0, W, H, 0, '#e3ece7');
            pen.box(26, 28, 80, 80, 16, '#c9d8d0');
            pen.dot(66, 60, 15, '#a9bdb3');
            pen.box(44, 82, 44, 12, 6, '#a9bdb3');
            pen.text(title, 134, 62, 34, { fill: C.muted, max: 700 });
            pen.box(134, 84, [620, 540, 690, 470][i], 13, 7, '#c9d8d0');
        });
        return card;
    });
    const ranks = [...words.digits].reverse().map((digit, i) => {
        const label = kit.label(digit, i ? 0.42 : 0.62, { color: i ? '#8fb8a6' : '#ffd08a', weight: 800 });
        label.position.set(-3.42, place(i), 0.2);
        return label;
    });

    yield;
    const site = kit.card(6.15, 0.8, { r: 0.12, d: 0.14 });
    const strip = kit.mesh(site.children[0].geometry.clone().scale(0.013, 0.9, 1.06), 'warm', -3.03, 0, 0.004);
    const tile = kit.card(0.58, 0.58, { r: 0.1, d: 0.07, body: 'bottle', glow: 0.2 });
    tile.draw('t', (pen, W, H) => pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#17805d', '#07301f'])));
    tile.position.set(-2.55, 0, 0.12);
    yield;
    const chair = kit.chair(0.62);
    chair.position.set(-2.55, 0.05, 0.36);
    const chips = words.fixes.map((fix, i) => {
        const chip = kit.card(0.95, 0.36, { r: 0.18, d: 0.07 });
        chip.position.set(0.5 + i * 1.0, -0.02, 0.14);
        chip.at = (k) => chip.draw(Math.round(k * 14), (pen, W, H) => {
            pen.box(0, 0, W, H, 0, k > 0.5 ? '#d9f3e6' : C.panel);
            pen.dot(36, H / 2, 20, k > 0 ? C.accent : C.white, k > 0 ? null : '#b4c6bc');
            pen.tick(36, H / 2, 18, C.white, k);
            pen.text(fix, 68, H / 2 + 11, 31, { weight: 700, max: W - 84 });
        });
        return chip;
    });
    site.draw('s', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, C.white);
        pen.text(words.result, 168, 74, 46, { fill: C.accent, weight: 800, max: 430 });
        pen.text('yourshop.com', 168, 118, 28, { fill: C.muted, weight: 500 });
    });
    site.add(strip, tile, chair, ...chips);
    yield;
    const halo = kit.glow(8.6, '#ffc978', 0);
    halo.scale.y = 0.3;
    halo.position.z = -0.25;
    site.add(halo);
    const sparks = kit.burst(40, 23);

    const group = kit.group(bar, ...others, ...ranks, site, sparks);
    return {
        group,
        mood: ['#2aa79a', '#e6ad55'],
        shots: [
            [0, -2.2, 4.3, 8.4, -0.3, 3.9, 0], [1.7, -1.5, 4.0, 8.3, -0.1, 3.7, 0], [2.8, 1.9, 2.1, 8.6, 0.1, 1.55, 0], [3.8, 2.4, 2.2, 8.7, 0.1, 1.95, 0],
            [5, 1.5, 2.6, 9.1, 0, 2.45, 0], [6.3, -1.8, 3, 9.9, -0.2, 2.5, 0], [8, -2.4, 3.1, 11, -0.25, 2.35, 0],
        ],
        update(t, life = 0) {
            type(t);
            const drop = spring(t, 0.15, 7, 0.75);
            bar.position.y = 4.38 + (1 - drop) * 1.6;
            bar.rotation.x = (1 - drop) * -0.8;
            const climb = LIFTS.map((at) => go(t, at, 0.68, inOut));
            const rank = 4 - climb.reduce((sum, k) => sum + k, 0);
            const air = climb.reduce((most, k) => Math.max(most, Math.sin(Math.PI * k)), 0);
            const won = go(t, 6.45, 0.7);
            others.forEach((card, i) => {
                const enter = spring(t, 1.75 + i * 0.08, 7, 0.75);
                const down = spring(t, LIFTS[3 - i] + 0.2, 11, 0.7);
                card.position.set(0.1, place(i + down), (1 - enter) * -5);
                card.rotation.x = (1 - enter) * 0.9 - Math.sin(Math.PI * clamp(down)) * 0.16;
                card.visible = enter > 0;
            });
            ranks.forEach((label, i) => {
                const enter = spring(t, 1.9 + i * 0.08, 8, 0.6);
                label.visible = enter > 0;
                label.scale.setScalar(Math.max(0.001, enter * (i ? 1 : 1 + 0.35 * press(t / 2, 6.5 / 2))));
            });
            const enter = spring(t, 2.1, 7, 0.7);
            site.visible = enter > 0;
            site.position.set(0.1, place(rank), (1 - enter) * -5 + 0.12 + go(t, 2.5, 0.5) * 0.22 + air * 0.62);
            site.rotation.set(-air * 0.13 + (1 - enter) * 0.9, air * 0.05, Math.sin(life * 1.1) * 0.003);
            chair.rotation.set(0.14, -0.5 + t * 0.24 + won * 1.4, 0);
            chips.forEach((chip, i) => {
                chip.at(go(t, LIFTS[i] - 0.3, 0.3));
                const hit = spring(t, LIFTS[i] - 0.3, 14, 0.35);
                chip.position.z = 0.14 + (hit ? (1 - Math.abs(1 - hit)) * 0.07 : 0);
                chip.scale.setScalar(1 + press(t, LIFTS[i] - 0.3) * 0.16);
            });
            halo.material.opacity = 0.18 * air + won * (0.5 + Math.sin(life * 2.2) * 0.06);
            sparks.position.set(0.1, place(0), -0.1);
            sparks.at(t - 6.5);
        },
    };
}
