/* An ad is put together from its layers, runs on two networks, and the better version gets the budget. */
import { CylinderGeometry, MeshStandardMaterial, Vector3 } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, press, spring } from '../motion.js';
import { slab } from '../kit.js';

export default function* (kit, words) {
    /* The ad, in layers */
    const base = kit.card(2.3, 3.5, { r: 0.16, d: 0.1 });
    base.draw('b', (pen, W, H) => pen.box(0, 0, W, H, 0, C.white));
    const scene = kit.card(2.06, 2.06, { r: 0.12, d: 0.06, body: 'bottle', glow: 0.35 });
    scene.draw('s', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#1a8a65', '#052317'], 0.6)); for (let i = 0; i < 5; i += 1) pen.dot(W / 2, H / 2, 70 + i * 44, null, 'rgb(143 220 185 / .16)', 3); });
    yield;
    const shirt = kit.tee(1.62);
    yield;
    const name = kit.screen(2.0, 0.36, 0, { clear: true });
    name.draw('n', (pen, W, H) => pen.text(words.tee, 4, H * 0.72, 45, { weight: 800, max: W - 8 }));
    const price = kit.card(0.98, 0.38, { r: 0.19, d: 0.07, body: 'gold', glow: 0.5 });
    price.draw('p', (pen, W, H) => { pen.box(0, 0, W, H, 0, '#ffc874'); pen.text(words.prices[0], W / 2, H / 2 + 14, 40, { align: 'center', weight: 800, fill: '#4a2c08', max: W - 24 }); });
    const buy = kit.card(2.06, 0.46, { r: 0.1, d: 0.08, body: 'bottle' });
    buy.draw('y', (pen, W, H) => { pen.box(0, 0, W, H, 0, C.accent); pen.text(words.buy, W / 2, H / 2 + 14, 40, { align: 'center', fill: C.white, weight: 700, max: W - 30 }); });
    const ad = kit.group(base, scene, shirt, name, price, buy);
    // [part, resting place, where it comes from, when]
    const layers = [
        [base, [0, 0, 0], [0, -0.6, -2.6], 0.45], [scene, [0, 0.6, 0.08], [-1.6, 1.4, 1.4], 0.75], [shirt, [0, 0.6, 0.34], [1.5, 1.6, 3.2], 1.05],
        [name, [0.02, -0.67, 0.08], [-1.6, -0.6, 1.9], 1.3], [buy, [0, -1.4, 0.1], [0, -1.7, 2.6], 1.5], [price, [0.62, -0.26, 0.42], [2.1, 0.3, 2.4], 1.7],
    ];
    ad.position.set(-3.55, 2.02, 0.5);

    yield;
    /* Facebook on a phone */
    const phone = kit.phone(1.72);
    phone.position.set(-0.85, 1.9, 0.35);
    const feedPicture = (k) => (pen, W, H) => {
        pen.box(0, 0, W, H, 0, '#eef2f0');
        pen.box(0, 0, W, 116, 0, C.white);
        pen.text('Facebook', 24, 92, 38, { weight: 800, fill: '#1558b0' });
        [0, 1].forEach((i) => pen.dot(W - 42 - i * 54, 80, 20, '#e4ebe7'));
        const y = 132 + (1 - k) * 720;
        pen.box(0, 132, W, 640, 0, C.white);
        [0, 1, 2].forEach((i) => pen.box(24, 170 + i * 30, [250, 310, 180][i], 13, 7, '#e0e8e4'));
        pen.box(0, y, W, 640, 0, C.white);
        pen.dot(46, y + 44, 24, C.accent);
        pen.icon('bolt', 33, y + 30, 27, C.mint);
        pen.text(words.page, 84, y + 40, 26, { weight: 700, max: W - 110 });
        pen.text(words.sponsored, 84, y + 68, 21, { fill: C.muted, weight: 500 });
        pen.photo(kit.photo('tee'), 0, y + 90, W, 380, 0, ['#1a8a65', '#052317']);
        pen.text(words.tee, 24, y + 522, 31, { weight: 800, max: W - 210 });
        pen.text(words.prices[0], 24, y + 566, 29, { weight: 700, fill: C.accent });
        pen.box(W - 172, y + 494, 150, 64, 12, C.accent);
        pen.text(words.buy, W - 97, y + 535, 25, { align: 'center', fill: C.white, weight: 700, max: 134 });
        pen.box(W / 2 - 64, H - 18, 128, 6, 3, C.ink);
    };
    phone.draw('page', feedPicture(1));
    const screens = [0, 1].map((k) => {
        const [W, H] = [390, (1.72 * 2.05 - 0.14) * phone.px];
        const { canvas, pen } = kit.canvas(W, H);
        feedPicture(k)(pen, W, H);
        pen.box(W / 2 - 52, 13, 104, 29, 15, '#0b120f');
        return canvas;
    });
    const feed = kit.slides(phone.front, screens, { up: true, still: 116 / ((1.72 * 2.05 - 0.14) * phone.px) });

    yield;
    /* Google in a browser window */
    const page = kit.card(2.75, 2.5, { r: 0.12, d: 0.09 });
    page.position.set(1.75, 2.05, 0.1);
    const found = page.front.window(18, 98, 510, 260);
    const results = (k) => {
        const picture = (pen, W, H) => {
        pen.box(0, 0, W, H, 0, C.white);
        pen.text('Google', 26, 64, 42, { weight: 800, fill: '#3c5bb0' });
        pen.box(194, 24, W - 220, 56, 28, C.panel, { stroke: C.line });
        pen.icon('search', 212, 35, 34, null, C.muted);
        pen.text(words.tee, 256, 63, 29, { max: W - 300 });
        const slide = (1 - k) * 60;
        pen.c.globalAlpha = k;
        pen.box(26, 104 + slide, W - 52, 178, 16, '#e8f6ef', { stroke: '#a9dcc4', width: 3 });
        pen.text(words.sponsored, 48, 142 + slide, 23, { weight: 700, fill: C.muted });
        pen.text(words.result, 48, 188 + slide, 36, { weight: 800, fill: C.accent, max: 320 });
        pen.text('yourshop.com', 48, 222 + slide, 23, { fill: C.muted, weight: 500 });
        pen.box(48, 244 + slide, 250, 11, 6, '#c3dccf');
        pen.photo(kit.photo('tee'), W - 172, 124 + slide, 126, 138, 14, ['#1a8a65', '#052317']);
        pen.c.globalAlpha = 1;
        [0, 1].forEach((i) => { pen.box(48, 312 + i * 86, 230, 17, 8, '#cbd8d1'); pen.box(48, 342 + i * 86, W - 130, 11, 6, '#e0e8e4'); pen.box(48, 362 + i * 86, W - 210, 11, 6, '#e0e8e4'); });
        };
        page.draw('page', picture);
        found.draw(k.toFixed(2), picture);
    };

    yield;
    /* Two versions side by side: the budget moves to the one that sells */
    const bars = words.versions.map(([version, verdict], i) => {
        const x = 4.25 + i * 1.28;
        const column = kit.mesh(slab(0.8, 1, 0.8, 0.1, 0.03).translate(0, 0.5, 0), new MeshStandardMaterial({ color: i ? '#8fdcb9' : '#7d948a', emissive: i ? '#1c8a63' : '#000000', emissiveIntensity: 0.35, roughness: 0.35 }), x, 0.05, 0.5);
        const title = kit.label(version, 0.21, { color: i ? C.white : '#a9c8ba' });
        title.position.set(x, 0.22, 1.05);
        const tag = kit.card(1.22, 0.36, { r: 0.18, d: 0.08, body: i ? 'white' : 'deep' });
        tag.draw('v', (pen, W, H) => { pen.box(0, 0, W, H, 0, i ? C.white : '#28483d'); pen.text(verdict, W / 2, H / 2 + 11, 32, { align: 'center', weight: 800, fill: i ? C.accent : '#b9cfc4', max: W - 26 }); });
        return { x, column, title, tag };
    });
    yield;
    const coins = Array.from({ length: 5 }, () => { const coin = kit.coin(0.42); coin.rotation.order = 'YXZ'; return coin; });
    const pad = kit.mesh(new CylinderGeometry(1.75, 1.8, 0.06, 64), 'deep', 4.89, 0.02, 0.5);
    pad.scale.z = 0.62;

    yield;
    const from = ad.position.clone().add(new Vector3(0.9, 0.5, 0.4));
    const trails = [new Vector3(-1.0, 2.5, 0.6), new Vector3(1.4, 2.7, 0.4)].map((to, i) => kit.trail(from, to, new Vector3(0, 1.5 + i * 0.7, 1.2), 0.022, i ? '#ffd08a' : '#8fdcb9'));

    const group = kit.group(ad, phone, page, pad, ...bars.flatMap(({ column, title, tag }) => [column, title, tag]), ...coins, ...trails);
    group.children.forEach((child) => { child.position.x -= 0.9; });
    const X = -0.9;
    return {
        group,
        mood: ['#2a9ab0', '#e0a04a'],
        shots: [
            [0, -6.2, 2.7, 6.9, -4.3, 2.15, 0.6], [1.6, -5.2, 2.5, 6.9, -4.2, 2.05, 0.6], [2.4, -4.4, 2.6, 7.4, -3.7, 2.05, 0.5], [3.6, -0.7, 2.7, 7.7, -0.6, 2.05, 0.2],
            [4.6, 0.4, 2.5, 7.7, 0.1, 2.05, 0.2], [5.7, 3.6, 2.6, 8, 3.5, 1.75, 0.4], [6.9, 3.2, 2.7, 9, 3.0, 1.85, 0.3], [8, -0.1, 3.4, 17.4, -0.3, 2, 0],
        ],
        update(t, life = 0) {
            layers.forEach(([part, rest, start, at], i) => {
                const k = spring(t, at, 6.6, 0.7);
                part.visible = k > 0;
                part.position.set(...rest.map((to, n) => mix(start[n], to, n === 2 ? clamp(k) : k)));
                const loose = 1 - clamp(k);
                part.rotation.set(loose * 0.7, loose * (i % 2 ? -1.1 : 1.1), loose * (i % 2 ? 0.3 : -0.2));
            });
            shirt.rotation.y += -0.35 + Math.sin(t * 0.7) * 0.4;
            ad.rotation.set(-0.02, 0.3 - go(t, 0.4, 2, inOut) * 0.12, 0);
            ad.position.y = 2.02 + Math.sin(life * 1.1) * 0.02 - press(t, 2.5) * 0.05;
            buy.position.z -= press(t, 2.45) * 0.06;

            trails.forEach((trail, i) => trail.run(clamp((t - 2.55 - i * 0.3) / 0.75, 0, 1.45)));
            feed(1, go(t, 3.05, 0.95, inOut));
            results(go(t, 3.4, 0.6));
            phone.rotation.set(-0.02, 0.16, 0);
            phone.position.y = 1.9 + Math.sin(life * 1.2 + 1) * 0.02;
            page.rotation.set(-0.02, -0.14, 0);
            page.position.y = 2.15 + Math.sin(life * 1.1 + 2) * 0.02;

            const heights = [mix(go(t, 5.15, 0.6) * 1.25, 0.62, go(t, 6.25, 0.8, inOut)), go(t, 5.3, 0.6) * 1.45 + spring(t, 6.4, 6, 0.6) * 0.95];
            bars.forEach(({ column, title, tag }, i) => {
                column.scale.y = Math.max(0.001, heights[i]);
                title.material.opacity = go(t, 5.4, 0.3);
                const k = spring(t, 6.3 + i * 0.35, 9, 0.6);
                tag.visible = k > 0;
                tag.scale.setScalar(Math.max(0.001, k));
                tag.position.set(column.position.x, 0.05 + heights[i] + 0.36 + (i ? 0.52 : 0), 0.85);
            });
            coins.forEach((coin, i) => {
                const k = go(t, 6.1 + i * 0.13, 0.6, inOut);
                coin.visible = k > 0;
                const [a, b] = bars.map(({ x }) => x + X);
                coin.position.set(mix(a, b, k), mix(0.6, 0.14 + heights[1] + i * 0.056, k) + Math.sin(Math.PI * k) * 1.1, 0.5);
                coin.rotation.set(Math.PI / 2 + (1 - k) * 5, 0, 0);
            });
        },
    };
}
