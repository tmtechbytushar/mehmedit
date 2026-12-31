/* A taka coin knocks the dual currency card out of the way, pays on the phone, and the subscriptions come out of it.
   The products are named, not branded: their logos belong to them. */
import { Mesh, MeshBasicMaterial, MeshPhysicalMaterial, SphereGeometry, TorusGeometry, Vector3 } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, press, spring } from '../motion.js';
import { slab } from '../kit.js';

/* The same order as `products` in the language files: colours of the card, its symbol. The last three are gift cards. */
const LOOKS = [
    { from: '#1fa583', to: '#0a3d31', sign: 'M4 3h16q2 0 2 2v10q0 2-2 2h-9l-5 4v-4H4q-2 0-2-2V5q0-2 2-2z' },
    { from: '#e58a68', to: '#a34a2c', sign: 'M3 21l1.500-6L16 3.500q1-1 2 0L20.500 6q1 1 0 2L9 19.500z' },
    { from: '#5b8df5', to: '#6a3fc4', sign: 'M12 1q1.500 9.500 11 11-9.500 1.500-11 11-1.500-9.500-11-11 9.500-1.500 11-11z' },
    { from: '#3b4144', to: '#0c0f10', sign: 'M2 9h3v6H2zM7 5h3v14H7zM12 2h3v20h-3zM17 7h3v10h-3z' },
    { from: '#2f7fb3', to: '#10202f', sign: 'M7 6h10q5 0 6 7 .5 6-2.500 6-2 0-4-4h-9q-2 4-4 4-3 0-2.500-6 1-7 6-7z', pad: true },
    { from: '#22b07d', to: '#0b5c60', sign: 'M6 3v18l15-9z' },
    { from: '#f4f6f5', to: '#c3ccc8', sign: 'M5 8h14l1.500 13h-17z', dark: true, bag: true },
];
const HIT = 1.95;
const PAY = 4.3;
const PHONE = new Vector3(0.1, 2.02, 0.7);

export default function* (kit, words) {
    const { products, subs } = words;

    /* The card nobody needs here */
    const bank = kit.card(3.1, 1.95, { r: 0.16, d: 0.07, body: 'dark', glow: 0.5 });
    bank.draw('card', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#46545c', '#161d22'], 0.8));
        for (let i = 0; i < 5; i += 1) pen.dot(W * 0.9, H * 0.1, 90 + i * 62, null, 'rgb(255 255 255 / .07)', 2);
        pen.text(subs.card, 38, 72, 37, { weight: 700, fill: C.white, max: W - 76 });
        pen.box(38, 126, 82, 62, 12, '#e8c078');
        [147, 167].forEach((y) => pen.box(38, y, 82, 2, 1, 'rgb(70 50 20 / .5)'));
        pen.box(78, 126, 2, 62, 1, 'rgb(70 50 20 / .5)');
        for (let n = 0; n < 4; n += 1) for (let i = 0; i < 4; i += 1) pen.dot(48 + n * 132 + i * 25, 252, 7, 'rgb(255 255 255 / .82)');
        pen.text('USD', 38, H - 38, 40, { weight: 800, fill: '#dfe7ea' });
        pen.dot(W - 104, H - 54, 34, 'rgb(255 255 255 / .34)');
        pen.dot(W - 64, H - 54, 34, 'rgb(255 255 255 / .2)');
    });
    const refused = kit.card(1.8, 0.56, { r: 0.12, d: 0.1, body: 'red', glow: 0.6 });
    refused.draw('no', (pen, W, H) => { pen.box(0, 0, W, H, 0, '#d9604d'); pen.box(10, 10, W - 20, H - 20, 16, null, { stroke: 'rgb(255 255 255 / .75)', width: 4 }); pen.text(subs.no, W / 2, H / 2 + 16, 46, { align: 'center', weight: 800, fill: C.white, max: W - 50 }); });
    bank.add(refused);
    yield;

    /* The shop in the phone */
    const phone = kit.phone(1.9);
    const foot = phone.front.window(20, 624, 350, 122);
    const shop = (t) => {
        const push = press(t, PAY - 0.05);
        const paid = go(t, PAY + 0.2, 0.3);
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, '#f4f8f5');
            pen.box(0, 0, W, 196, 0, pen.fade(0, 0, W, 196, ['#17805d', '#07301f']));
            pen.text(subs.title, W / 2, 112, 36, { align: 'center', fill: C.white, weight: 800, max: W - 60 });
            pen.box(W / 2 - 92, 134, 184, 40, 20, 'rgb(255 255 255 / .16)');
            pen.text(subs.taka, W / 2, 162, 24, { align: 'center', fill: C.mint, weight: 600, max: 164 });
            products.slice(0, 5).forEach((name, i) => {
                const y = 212 + i * 80;
                pen.box(18, y, W - 36, 70, 18, C.white, { shadow: 0.08 });
                pen.box(30, y + 11, 48, 48, 13, pen.fade(30, y + 11, 48, 48, [LOOKS[i].from, LOOKS[i].to]));
                pen.dot(54, y + 35, 9, 'rgb(255 255 255 / .92)');
                pen.text(name, 96, y + 45, 28, { weight: 700, max: W - 190 });
                pen.dot(W - 52, y + 35, 17, C.accent);
                pen.text('৳', W - 52, y + 45, 25, { align: 'center', fill: C.white, weight: 800 });
            });
            const inset = push * 7;
            pen.box(20, 624, 350, 122, 0, '#f4f8f5');
            pen.box(30 + inset, 640 + inset, W - 60 - inset * 2, 84 - inset * 2, 42, paid > 0.5 ? '#d5f2e4' : C.accent);
            if (paid > 0.5) {
                pen.tick(W / 2 - pen.width(words.paid, 36, 800) / 2 - 18, 682, 30, C.accent, paid * 2 - 1);
                pen.text(words.paid, W / 2 + 20, 695, 36, { align: 'center', fill: C.accent, weight: 800, max: W - 150 });
            } else pen.text(words.pay, W / 2, 694, 34, { align: 'center', fill: C.white, weight: 700, max: W - 110 });
            pen.box(W / 2 - 64, H - 18, 128, 6, 3, C.ink);
        };
        phone.draw('shop', picture);
        foot.draw(`${push.toFixed(2)} ${paid.toFixed(2)}`, picture);
    };
    yield;

    const coin = kit.coin(1.15);
    const spark = kit.glow(3.2, '#ffd08a', 0);
    const rings = [0, 1].map(() => { const ring = new Mesh(new TorusGeometry(0.6, 0.02, 10, 64), new MeshBasicMaterial({ color: '#ffd9a0', transparent: true })); ring.layers.set(1); return ring; });
    yield;

    /* Four AI tools to the left, three gift cards to the right */
    const cards = [];
    for (const [i, look] of LOOKS.entries()) {
        const gift = i > 3;
        const [w, h] = gift ? [1.36, 1.98] : [1.62, 1.14];
        const ink = look.dark ? '#1c2723' : C.white;
        const card = kit.card(w, h, { r: 0.13, d: 0.08, body: new MeshPhysicalMaterial({ color: look.to, roughness: 0.3, clearcoat: 0.6 }), glow: 0.62, px: 230 });
        card.draw('face', (pen, W, H) => {
            pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, [look.from, look.to], 0.8));
            for (let n = 0; n < 4; n += 1) pen.dot(W, 0, 70 + n * 54, null, look.dark ? 'rgb(28 39 35 / .07)' : 'rgb(255 255 255 / .11)', 2);
            const at = gift ? H - 62 : H - 34;
            if (gift) pen.text(subs.gift, W / 2, at + 38, 29, { align: 'center', weight: 500, fill: look.dark ? '#4c5a54' : 'rgb(255 255 255 / .8)', max: W - 52 });
            pen.text(products[i], gift ? W / 2 : 26, at, gift ? 48 : 46, { weight: 800, fill: ink, align: gift ? 'center' : 'left', max: W - 52 });
        });
        const sign = kit.puff(look.sign, look.dark ? 'leather' : 'white', { size: gift ? 0.62 : 0.42, depth: 0.07, bevel: 0.025 });
        const symbol = kit.group(sign);
        if (look.pad) [[-0.14, 0.03, 'dark'], [0.12, 0.07, 'mint'], [0.18, 0.0, 'gold']].forEach(([x, y, paint]) => symbol.add(kit.mesh(new SphereGeometry(0.036, 14, 10), paint, x, y, 0.06)));
        if (look.bag) symbol.add(kit.mesh(new TorusGeometry(0.13, 0.026, 10, 28, Math.PI), 'gold', 0, 0.21, 0));
        symbol.position.set(gift ? 0 : -w / 2 + 0.36, gift ? 0.16 : 0.2, 0.12);
        card.add(symbol);
        if (gift) {
            // A ribbon with its bow over the corner
            const ribbon = kit.mesh(slab(w + 0.03, 0.1, 0.11, 0.01, 0.004), 'gold', 0, h / 2 - 0.27, 0);
            const bow = [-1, 1].map((side) => { const loop = kit.mesh(new TorusGeometry(0.115, 0.034, 10, 28), 'gold', side * 0.13, h / 2 - 0.25, 0.09); loop.scale.y = 0.62; loop.rotation.z = side * 0.45; return loop; });
            card.add(ribbon, ...bow, kit.mesh(new SphereGeometry(0.055, 16, 12), 'gold', 0, h / 2 - 0.27, 0.11));
        }
        const home = gift
            ? new Vector3(1.68 + (i - 4) * 1.06, 1.3 + (i - 4) * 0.5, 0.5 - (i - 4) * 0.2)
            : new Vector3(-3.32 + (i % 2) * 1.62, i < 2 ? 2.98 : 1.74, 0.15 + (i % 2) * 0.25);
        const trail = kit.trail(PHONE.clone().setZ(1), home.clone(), new Vector3(0, 1.1, 1), 0.015, '#ffd9a0');
        const sheen = kit.glow(2.4, '#ffffff', 0);
        sheen.position.z = 0.16;
        card.add(sheen);
        cards.push({ card, full: gift ? 0.78 : 0.9, symbol, home, trail, sheen, turn: gift ? -0.12 - (i - 4) * 0.06 : 0.3 - (i % 2) * 0.1, at: 5.0 + [0, 0.3, 0.6, 0.9, 0.15, 0.45, 0.75][i] });
        yield;
    }

    const banner = kit.card(2.9, 0.56, { r: 0.28, d: 0.1, body: 'gold', glow: 0.6 });
    banner.draw('s', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#ffe0a3', '#f3b559'])); pen.text(subs.banner, W / 2, H / 2 + 17, 48, { align: 'center', weight: 800, fill: '#4a2c08', max: W - 60 }); });

    const group = kit.group(bank, phone, coin, spark, ...rings, banner, ...cards.flatMap(({ card, trail }) => [card, trail]));
    const start = new Vector3(5.4, 4.6, 2.2);
    const touch = new Vector3(0.75, 2.5, 0.62);
    const hover = new Vector3(1.75, 2.55, 1.35);
    const button = new Vector3(PHONE.x, 0.72, PHONE.z + 0.2);

    return {
        group,
        mood: ['#2fae80', '#f0b04e'],
        shots: [
            [0, -2.3, 2.9, 6.9, 0, 2.35, 0.2], [1.6, -0.9, 2.7, 6.5, 0.1, 2.35, 0.2], [2.7, 0.9, 2.6, 7.4, 0.3, 2.15, 0.4], [3.7, 1.5, 2.4, 7.9, 0.5, 2.1, 0.6],
            [4.7, 0.6, 2.4, 8.2, 0.2, 2.1, 0.5], [6.0, -0.9, 2.9, 12.0, 0, 2.35, 0], [8, 0.2, 2.9, 12.6, 0.02, 2.4, 0],
        ],
        update(t, life = 0) {
            shop(t);

            /* The bank card stands there, is refused, and is knocked away */
            const come = spring(t, 0.12, 6, 0.72);
            const gone = Math.max(0, t - HIT);
            bank.visible = come > 0 && gone < 1.3;
            bank.position.set(-gone * 5.2, 2.35 + (1 - come) * 1.4 + gone * 2.1 - gone * gone * 4.6 + Math.sin(life * 1.3) * 0.02 * (gone ? 0 : 1), 0.2 - gone * 2.4);
            bank.rotation.set(-0.05 + gone * 1.1, 0.32 - (1 - come) * 1.2 - t * 0.08 - gone * 2.6, 0.04 + gone * 3.6);
            const slap = go(t, 1.0, 0.24, (x) => x * x);
            refused.visible = t > 1.0;
            refused.position.set(0.52, -0.38, mix(1.7, 0.12, slap));
            refused.rotation.set(0, 0, 0.2);
            refused.scale.setScalar(mix(1.5, 1, slap));
            if (t > 1.24 && !gone) bank.position.z -= Math.exp(-(t - 1.24) * 7) * 0.2;

            /* The coin: in, against the card, waits for the phone, pays */
            const fly = clamp((t - (HIT - 0.42)) / 0.42);
            const bounce = go(t, HIT, 0.85);
            const dive = go(t, PAY - 0.5, 0.5, inOut);
            coin.visible = fly > 0 && dive < 1;
            if (gone) coin.position.lerpVectors(touch, hover, bounce); else coin.position.lerpVectors(start, touch, fly * fly);
            coin.position.y += Math.sin(Math.PI * bounce) * 0.45 + Math.sin(life * 1.6) * 0.03 * bounce;
            if (dive > 0) { coin.position.lerp(button, dive); coin.position.z += Math.sin(Math.PI * dive) * 0.7; }
            coin.rotation.set(0.05, -0.25 + (1 - bounce) * -7 + dive * Math.PI * 2 + Math.sin(life * 0.9) * 0.2, (1 - fly) * 1.5);
            coin.scale.setScalar(mix(1, 0.34, go(t, PAY - 0.32, 0.32)));
            const flash = (at) => (t > at ? Math.exp(-(t - at) * 5) : 0);
            spark.position.copy(t < 3.2 ? touch : button).setZ(t < 3.2 ? 0.8 : 1.05);
            spark.material.opacity = flash(HIT) * 0.75 + flash(PAY) * 0.5;
            rings.forEach((ring, i) => {
                const [at, place] = i ? [PAY, button] : [HIT, touch];
                const wave = go(t, at, 0.7);
                ring.visible = t > at && wave < 1;
                ring.position.copy(place).setZ(place.z + 0.08);
                ring.scale.setScalar(0.3 + wave * 2);
                ring.material.opacity = (1 - wave) * 0.8;
            });

            const up = spring(t, HIT + 0.35, 5.2, 0.74);
            phone.visible = up > 0;
            phone.position.set(PHONE.x, PHONE.y - (1 - up) * 4.4 + Math.sin(life * 1.2) * 0.015, PHONE.z - flash(PAY) * 0.1);
            phone.rotation.set(0, mix(0.7, 0.05, go(t, HIT + 0.35, 1.3)) + Math.sin(life * 0.7) * 0.03, 0);

            /* What was bought */
            cards.forEach(({ card, full, symbol, home, trail, sheen, turn, at }, i) => {
                const s = spring(t, at, 5.8, 0.7);
                const k = clamp(s);
                trail.run(clamp((t - at + 0.3) / 0.62, 0, 1.45));
                card.visible = s > 0;
                card.position.set(mix(PHONE.x, home.x, s), mix(PHONE.y, home.y, s) + Math.sin(Math.PI * k) * 0.35 + Math.sin(life * 1.15 + i * 1.4) * 0.025, mix(PHONE.z - 0.25, home.z, s) + Math.sin(Math.PI * k) * 0.8);
                card.rotation.set(0, turn + (1 - k) * 2.6 + Math.sin(life * 0.8 + i) * 0.03, 0);
                card.scale.setScalar(Math.max(0.001, s * full));
                symbol.rotation.y = Math.sin(life * 1.1 + i * 0.9) * 0.22;
                const wave = go(t, 6.7 + i * 0.09, 0.8, (x) => x);
                sheen.material.opacity = Math.sin(Math.PI * wave) * 0.1;
                sheen.position.x = mix(-0.7, 0.7, wave);
            });
            const named = spring(t, 6.2, 7, 0.66);
            banner.visible = named > 0;
            banner.scale.setScalar(Math.max(0.001, named));
            banner.position.set(PHONE.x, 4.55 + (1 - named) * 0.5 + Math.sin(life * 1.1) * 0.02, 0.5);
            banner.rotation.set((1 - clamp(named)) * 0.8, 0.02, 0);
        },
    };
}
