/* A laptop opens and shows four kinds of site; each one steps out of the screen. The phone keeps up beside it,
   then comes forward with the fifth thing on offer: an app. */
import { BoxGeometry, ConeGeometry, CylinderGeometry, Mesh, MeshStandardMaterial, PlaneGeometry, SphereGeometry } from 'three';
import { C, ICON } from '../pen.js';
import { clamp, go, inOut, mix, press, spring } from '../motion.js';
import { slab } from '../kit.js';

const EACH = 1.56;
const TILES = [['bag', 'bottle', '#0f5a42'], ['chat', 'mint', '#8fdcb9'], ['bell', 'warm', '#e2a354'], ['person', 'deep', '#0a3a2a']];

const lines = (pen, x, y, widths, color = C.line, h = 9) => widths.forEach((w, i) => pen.box(x, y + i * (h + 10), w, h, 5, color));

const top = (pen, W, name, narrow) => {
    pen.box(0, 0, W, narrow ? 104 : 62, 0, C.white);
    const y = narrow ? 74 : 31;
    pen.box(narrow ? 22 : 30, y - 14, 28, 28, 8, C.accent);
    pen.box(narrow ? 30 : 38, y - 3, 12, 6, 3, C.mint);
    pen.text(name, narrow ? 60 : 70, y + 8, narrow ? 21 : 22, { weight: 700 });
    if (narrow) { [0, 9, 18].forEach((n) => pen.box(W - 48, y - 10 + n, 26, 4, 2, C.ink)); return; }
    [430, 530, 630].forEach((x, i) => pen.box(x, 27, [64, 72, 52][i], 9, 5, C.line));
    pen.box(W - 146, 14, 116, 34, 17, C.accent);
    pen.box(W - 118, 27, 60, 8, 4, C.mint);
};

const pages = [
    (pen, W, H, { sites }, kit, narrow) => {
        const [title, items] = [sites[0].title, sites[0].items];
        const y = narrow ? 104 : 62;
        pen.box(0, y, W, H * 0.62, 0, pen.fade(0, y, W, H * 0.62, ['#0f6147', '#07301f'], 0.8));
        pen.dot(W * (narrow ? 0.8 : 0.74), y + H * 0.3, H * 0.27, 'rgb(143 220 185 / .13)');
        pen.dot(W * (narrow ? 0.8 : 0.74), y + H * 0.3, H * 0.19, 'rgb(143 220 185 / .13)');
        const x = narrow ? 26 : 56;
        pen.text(title, x, y + (narrow ? 96 : 150), narrow ? 46 : 70, { fill: C.white, weight: 800, wide: true, max: narrow ? W - 50 : 480 });
        pen.text(items[0], x, y + (narrow ? 140 : 204), narrow ? 24 : 31, { fill: C.mint, weight: 500, max: narrow ? W - 50 : 460 });
        if (narrow) pen.box(x, y + (narrow ? 176 : 242), narrow ? 150 : 196, narrow ? 54 : 62, 12, C.mint);
        if (narrow) pen.text(items[1], x + (narrow ? 75 : 98), y + (narrow ? 211 : 283), narrow ? 23 : 28, { align: 'center', fill: C.deep, weight: 700, max: narrow ? 130 : 170 });
        const [count, w] = narrow ? [2, W - 44] : [3, (W - 100) / 3];
        for (let i = 0; i < count; i += 1) {
            const [cx, cy] = narrow ? [22, y + H * 0.62 + 18 + i * 104] : [30 + i * (w + 20), y + H * 0.62 + 24];
            pen.box(cx, cy, w, narrow ? 90 : 126, 14, C.panel);
            pen.dot(cx + 44, cy + (narrow ? 45 : 50), 22, C.accent);
            pen.dot(cx + 44, cy + (narrow ? 45 : 50), 9, C.mint);
            lines(pen, cx + 84, cy + (narrow ? 30 : 38), [w * 0.5, w * 0.34], '#c8d6ce');
        }
    },
    (pen, W, H, { sites, prices, shop }, kit, narrow) => {
        const y = narrow ? 104 : 62;
        pen.box(0, y, W, H, 0, '#f4f8f5');
        pen.text(sites[1].title, narrow ? 22 : 40, y + (narrow ? 58 : 82), narrow ? 38 : 54, { weight: 800, wide: true });
        if (!narrow) [0, 1, 2].forEach((i) => pen.box(W - 340 + i * 104, y + 44, 92, 40, 20, i ? C.white : C.accent, i ? { stroke: C.line } : {}));
        const items = ['tee', 'shoe', 'bag'];
        if (!narrow) { [0, 1, 2].forEach((i) => pen.box(40 + i * 326, y + 116, 306, 434, 18, '#e6efe9')); return; }
        const w = narrow ? W - 44 : (W - 120) / 3;
        items.slice(0, narrow ? 2 : 3).forEach((item, i) => {
            const [cx, cy, h] = narrow ? [22, y + 84 + i * 322, 306] : [40 + i * (w + 20), y + 116, 434];
            pen.box(cx, cy, w, h, 18, C.white, { shadow: 0.1 });
            pen.photo(kit.photo(item), cx + 12, cy + 12, w - 24, narrow ? 196 : 268, 12, i === 1 ? ['#dfeee6', '#b9d8c9'] : i ? ['#f7e6cb', '#e9c48f'] : ['#12674b', '#07301f']);
            const base = cy + (narrow ? 264 : 342);
            pen.text(prices[i], narrow ? cx + 22 : cx + w / 2, base, narrow ? 34 : 38, { weight: 800, align: narrow ? 'left' : 'center' });
            const [bx, bw] = narrow ? [cx + w - 142, 122] : [cx + 24, w - 48];
            pen.box(bx, narrow ? base - 34 : base + 20, bw, 50, 11, C.accent);
            pen.text(shop, bx + bw / 2, narrow ? base : base + 54, 26, { fill: C.white, align: 'center', weight: 700 });
        });
    },
    (pen, W, H, { sites }, kit, narrow) => {
        const y = narrow ? 104 : 62;
        const { title, items } = sites[2];
        pen.box(0, y, W, H, 0, '#f4f8f5');
        const [vx, vy, vw, vh] = narrow ? [0, y, W, 236] : [40, y + 34, 610, 372];
        pen.box(vx, vy, vw, vh, narrow ? 0 : 18, pen.fade(vx, vy, vw, vh, ['#14704f', '#062a1c'], 0.7));
        for (let i = 0; i < 7; i += 1) pen.dot(vx + vw * 0.8, vy + vh * 0.2, 40 + i * 44, null, 'rgb(143 220 185 / .1)', 2);
        pen.text(title, vx + 28, vy + (narrow ? 48 : 62), narrow ? 30 : 40, { fill: C.white, weight: 800, max: vw - 60 });
        if (narrow) { pen.dot(vx + vw / 2, vy + vh / 2 + 14, 38, C.mint); pen.icon('play', vx + vw / 2 - 21, vy + vh / 2 - 8, 44, C.deep); }
        pen.box(vx + 28, vy + vh - 30, vw - 56, 8, 4, 'rgb(255 255 255 / .22)');
        pen.box(vx + 28, vy + vh - 30, (vw - 56) * 0.62, 8, 4, C.mint);
        pen.dot(vx + 28 + (vw - 56) * 0.62, vy + vh - 26, 10, C.white);
        if (!narrow) lines(pen, 40, y + 444, [420, 300], '#c8d6ce', 12);
        items.forEach((item, i) => {
            const [cx, cy, w, h] = narrow ? [22, vy + vh + 24 + i * 84, W - 44, 70] : [684, vy + i * 96, 316, 84];
            if (!narrow && i < 3) { pen.box(cx, cy, w, h, 14, '#e6efe9'); return; }
            pen.box(cx, cy, w, h, 14, C.white, { stroke: C.line });
            pen.dot(cx + 38, cy + h / 2, 16, i < 3 ? C.accent : C.panel, i < 3 ? null : C.line);
            if (i < 3) pen.tick(cx + 38, cy + h / 2, 14);
            pen.text(item, cx + 70, cy + h / 2 + 9, 27, { max: w - 90 });
        });
    },
    (pen, W, H, { sites }, kit, narrow) => {
        const y = narrow ? 104 : 62;
        const [vx, vw, vh] = narrow ? [0, W, 330] : [0, 660, H - y];
        pen.box(vx, y, vw, vh, 0, pen.fade(vx, y, vw, vh, ['#bfe6f0', '#e8f6ee'], 0));
        pen.dot(vx + vw * 0.16, y + 80, 30, '#fff3cf');
        [[0.3, 0.2, 1], [0.78, 0.14, 0.8]].forEach(([cx, cy, s]) => [[-34, 6, 20], [0, -4, 28], [34, 6, 20]].forEach(([dx, dy, r]) => pen.dot(vx + vw * cx + dx * s, y + vh * cy + dy * s, r * s, 'rgb(255 255 255 / .85)')));
        pen.box(vx, y + vh * 0.8, vw, vh * 0.2, 0, '#9fd3b0');
        if (narrow) pen.c.drawImage(kit.photos.school, 8, y - 34, W - 16, W - 16);
        const px = narrow ? 22 : 700;
        sites[3].items.forEach((item, i) => {
            const [cy, w, h] = narrow ? [y + vh + 22 + i * 112, W - 44, 96] : [y + 40 + i * 172, W - 740, 150];
            if (!narrow) { pen.box(px, cy, w, h, 14, '#e6efe9'); return; }
            pen.box(px, cy, w, h, 14, C.panel);
            pen.box(px, cy, 8, h, 4, [C.accent, C.warm, C.mint][i]);
            pen.text(item, px + 30, cy + (narrow ? 58 : 66), narrow ? 31 : 36, { weight: 700, max: w - 50 });
        });
    },
    (pen, W, H, { sites }, kit, narrow) => {
        const { title, items } = sites[4];
        if (!narrow) {
            pen.box(0, 62, W, H, 0, pen.fade(0, 62, W, H, ['#0f6147', '#07301f'], 0.8));
            for (let i = 0; i < 6; i += 1) pen.dot(W * 0.82, H * 0.6, 90 + i * 62, null, 'rgb(143 220 185 / .12)', 2);
            pen.text(title, 56, 262, 66, { fill: C.white, weight: 800, wide: true, max: 520 });
            lines(pen, 58, 304, [380, 270], 'rgb(143 220 185 / .5)', 13);
            return;
        }
        pen.box(0, 0, W, 268, 0, pen.fade(0, 0, W, 268, ['#14704f', '#07301f'], 0.6));
        for (let i = 0; i < 5; i += 1) pen.dot(W * 0.9, 40, 60 + i * 44, null, 'rgb(143 220 185 / .12)', 2);
        pen.text(title, 26, 122, 38, { fill: C.white, weight: 800, max: W - 52 });
        pen.box(26, 150, W - 52, 54, 27, 'rgb(255 255 255 / .16)');
        pen.icon('search', 42, 164, 26, null, C.mint);
        pen.box(80, 173, 150, 9, 5, 'rgb(255 255 255 / .4)');
        const side = (W - 66) / 2;
        items.forEach((item, i) => {
            const [x, y] = [24 + (i % 2) * (side + 18), 232 + Math.floor(i / 2) * 196];
            pen.box(x, y, side, 180, 26, C.white, { shadow: 0.14 });
            pen.box(x + 22, y + 22, 68, 68, 20, TILES[i][2]);
            pen.icon(TILES[i][0], x + 37, y + 37, 38, i === 1 || i === 2 ? C.deep : C.white);
            pen.text(item, x + 22, y + 146, 28, { weight: 700, max: side - 40 });
        });
        pen.box(24, H - 142, W - 48, 78, 39, C.deep);
        ['home', 'bag', 'chat', 'person'].forEach((name, i) => {
            const x = 72 + i * ((W - 144) / 3);
            if (!i) pen.dot(x, H - 103, 28, C.mint);
            pen.icon(name, x - 15, H - 118, 30, i ? 'rgb(255 255 255 / .6)' : C.deep);
        });
        pen.box(W / 2 - 66, H - 24, 132, 6, 3, C.ink);
    },
];

const windows = (kit, cols, rows, wall, light) => {
    const { canvas, pen } = kit.canvas(cols * 40, rows * 50, 1);
    pen.box(0, 0, cols * 40, rows * 50, 0, wall);
    for (let i = 0; i < cols * rows; i += 1) pen.box((i % cols) * 40 + 10, Math.floor(i / cols) * 50 + 12, 20, 27, 2, (i * 7) % 5 === 1 ? '#ffe2a8' : light);
    return canvas;
};

const building = (kit) => {
    const tower = (w, h, d, cols, rows, wall, light, x, z) => {
        const front = kit.screen(w - 0.02, h - 0.04, 0.01, { px: 100, glow: 0.3 });
        const picture = windows(kit, cols, rows, wall, light);
        front.draw('w', (pen, W, H) => pen.c.drawImage(picture, 0, 0, W, H));
        front.position.set(x, h / 2, z + d / 2 + 0.004);
        const side = front.clone();
        side.scale.x = d / w;
        side.rotation.y = -Math.PI / 2;
        side.position.set(x - w / 2 - 0.004, h / 2, z);
        return [kit.mesh(new BoxGeometry(w, h, d), new MeshStandardMaterial({ color: wall, roughness: 0.6 }), x, h / 2, z), front, side];
    };
    return kit.group(
        ...tower(0.62, 1.5, 0.5, 4, 8, '#dff3e9', '#0f5a42', 0.24, -0.1),
        ...tower(0.55, 0.95, 0.45, 3, 5, '#2b8a68', '#c8f3df', -0.36, 0.08),
        kit.mesh(new BoxGeometry(1.7, 0.06, 1), 'mint', 0, -0.03, 0),
        kit.mesh(new SphereGeometry(0.13, 16, 12), 'leather', 0.7, 0.16, 0.25), kit.mesh(new CylinderGeometry(0.02, 0.02, 0.12, 8), 'warm', 0.7, 0.04, 0.25),
    );
};

const school = (kit) => {
    const front = kit.screen(1.9, 0.72, 0.01, { px: 100, glow: 0.25 });
    const picture = windows(kit, 10, 2, '#f3e3c8', '#0f5a42');
    front.draw('w', (pen, W, H) => { pen.c.drawImage(picture, 0, 0, W, H); pen.box(W / 2 - 20, 0, 40, H, 0, '#f3e3c8'); pen.box(W / 2 - 14, H - 42, 28, 42, 3, '#0b6347'); });
    front.position.set(0, 0.38, 0.304);
    const roof = kit.mesh(new CylinderGeometry(0.001, 1.52, 0.42, 4, 1).rotateY(Math.PI / 4).toNonIndexed(), 'red', 0, 0.96, 0);
    roof.geometry.scale(1, 1, 0.42).computeVertexNormals();
    const cloth = new PlaneGeometry(0.42, 0.26, 10, 1);
    const flag = new Mesh(cloth, new MeshStandardMaterial({ color: '#0b7a52', side: 2, roughness: 0.7 }));
    const sun = kit.mesh(new CylinderGeometry(0.066, 0.066, 0.012, 20), 'red', -0.02, 0, 0);
    sun.rotation.x = Math.PI / 2;
    flag.add(sun);
    flag.position.set(0.23, 1.78, 0);
    const model = kit.group(
        kit.mesh(new BoxGeometry(1.94, 0.76, 0.6), 'wall', 0, 0.38, 0), front, roof,
        kit.mesh(new CylinderGeometry(0.014, 0.014, 0.82, 8), 'silver', 0, 1.52, 0), flag,
        kit.mesh(new BoxGeometry(2.4, 0.06, 1.05), 'mint', 0, -0.03, 0),
        ...[-1.03, 1.03].flatMap((x) => [kit.mesh(new ConeGeometry(0.15, 0.4, 12), 'leather', x, 0.3, 0.3), kit.mesh(new CylinderGeometry(0.02, 0.02, 0.12, 8), 'warm', x, 0.05, 0.3)]),
    );
    model.wave = (time) => {
        const { position } = cloth.attributes;
        for (let i = 0; i < position.count; i += 1) position.setZ(i, Math.sin(time * 5 - position.getX(i) * 11) * 0.035 * (position.getX(i) + 0.21) * 2.4);
        position.needsUpdate = true;
        cloth.computeVertexNormals();
    };
    return model;
};

export default function* (kit, words) {
    kit.photos.school ??= (() => { const model = school(kit); model.scale.setScalar(0.5); model.position.y = -0.42; return kit.shoot(kit.group(model)); })();
    yield;
    const laptop = kit.laptop(4.7, 3);
    laptop.position.set(-0.62, 0.02, 0);
    yield;
    const phone = kit.phone(1.12);
    const [W, H] = [1040, 2.8 * (1040 / 4.5)];
    const [w, h] = [390, (1.12 * 2.05 - 0.14) * (390 / 0.98)];
    yield;
    const wide = [];
    const slim = [];
    for (const [i, page] of pages.entries()) {
        for (const [list, pw, ph, sharp, narrow] of [[wide, W, H, kit.sharp * 0.85, false], [slim, w, h, kit.sharp, true]]) {
            const { canvas, pen } = kit.canvas(pw, ph, sharp);
            pen.box(0, 0, pw, ph, 0, C.white);
            page(pen, pw, ph, words, kit, narrow);
            if (!narrow || i < 4) top(pen, pw, words.sites[i].name, narrow);
            list.push(canvas);
            yield;
        }
    }

    // What steps out of the screen, one group per site, in the screen's own space.
    const button = kit.card(0.98, 0.32, { r: 0.09, d: 0.08, body: 'mint' });
    button.draw('b', (pen, bw, bh) => { pen.box(0, 0, bw, bh, 0, C.mint); pen.text(words.sites[0].items[1], bw / 2, bh * 0.68, 31, { align: 'center', fill: C.deep, weight: 700, max: bw - 20 }); });
    yield;
    const office = building(kit);
    yield;
    const goods = ['tee', 'shoe', 'bag'].map((name, i) => {
        const card = kit.card(1.2, 1.6, { r: 0.1 });
        card.draw('p', (pen, cw, ch) => {
            pen.box(0, 0, cw, ch, 0, C.white);
            pen.box(12, 12, cw - 24, 190, 14, pen.fade(12, 12, cw - 24, 190, [['#12674b', '#07301f'], ['#dfeee6', '#b9d8c9'], ['#f7e6cb', '#e9c48f']][i]));
            pen.text(words.prices[i], cw / 2, 244, 36, { align: 'center', weight: 800 });
            pen.box(20, 258, cw - 40, 46, 10, C.accent);
            pen.text(words.shop, cw / 2, 289, 25, { align: 'center', fill: C.white, weight: 700 });
        });
        const model = kit[name](name === 'shoe' ? 0.92 : 0.82);
        model.position.set(0, 0.26, 0.26);
        card.add(model);
        card.model = model;
        return card;
    });
    yield;
    const play = kit.group(kit.mesh(new CylinderGeometry(0.36, 0.36, 0.13, 48), 'mint'), kit.puff('M8 5v14l11-7z', 'bottle', { size: 0.34, depth: 0.05, bevel: 0.02 }));
    play.children[0].rotation.x = Math.PI / 2;
    play.children[1].position.set(0.03, 0, 0.1);
    const lessons = words.sites[2].items.slice(0, 3).map((item, i) => {
        const card = kit.card(1.4, 0.37, { r: 0.07 });
        card.paintAt = (k) => card.draw(Math.round(k * 12), (pen, cw, ch) => {
            pen.box(0, 0, cw, ch, 0, C.white);
            pen.dot(40, ch / 2, 18, k > 0 ? C.accent : C.panel, k > 0 ? null : C.line);
            pen.tick(40, ch / 2, 16, C.white, k);
            pen.text(item, 74, ch / 2 + 11, 30, { max: cw - 90 });
        });
        card.position.set(1.39, 0.77 - i * 0.415, 0);
        return card;
    });
    yield;
    const campus = school(kit);
    yield;
    const notices = words.sites[3].items.map((item, i) => {
        const card = kit.card(1.32, 0.62, { r: 0.08 });
        card.draw('n', (pen, cw, ch) => { pen.box(0, 0, cw, ch, 0, C.white); pen.box(0, 0, 12, ch, 0, [C.accent, C.warm, C.mint][i]); pen.text(item, 34, ch / 2 + 14, 40, { weight: 700, max: cw - 50 }); });
        card.position.set(1.44, 0.6 - i * 0.745, 0);
        return card;
    });

    yield;
    // The app's own icons leave the phone and gather around it.
    const tiles = TILES.map(([name, body], i) => {
        const tile = kit.group(kit.mesh(slab(0.62, 0.62, 0.2, 0.17, 0.05), body), kit.puff(ICON[name], i === 1 || i === 2 ? 'bottle' : 'white', { size: 0.32, depth: 0.05, bevel: 0.018 }));
        tile.children[1].position.z = 0.13;
        return tile;
    });
    const seats = [[2.3, 2.78, 1.5], [-0.62, 1.02, 2.7], [2.82, 1.86, 1.8], [2.42, 0.94, 2.3]];

    const casts = [
        [[button, [-1.58, -0.1, 0.28], 0], [office, [1.05, -0.95, 0.75], 0.08]],
        goods.map((card, i) => [card, [(i - 1) * 1.4, -0.32, 0.3 + (i === 0 ? 0.3 : 0)], i * 0.09]),
        [[play, [-0.82, 0.02, 0.5], 0], ...lessons.map((card, i) => [card, [...card.position.toArray().slice(0, 2), 0.3], 0.1 + i * 0.09])],
        [[campus, [-0.78, -0.86, 0.75], 0], ...notices.map((card, i) => [card, [...card.position.toArray().slice(0, 2), 0.3], 0.12 + i * 0.09])],
    ];
    const stage = kit.group(...casts.flat().map(([object]) => object));
    stage.position.set(0, 1.5, 0.06);
    laptop.lid.add(stage);

    yield;
    const turnWide = kit.slides(laptop.front, wide);
    yield;
    const turnSlim = kit.slides(phone.front, slim);
    yield;
    phone.add(kit.mesh(slab(0.29, 0.08, 0.012, 0.04, 0.002), 'dark', 0, 1, 0.118));
    const paint = (turn, t) => {
        const place = clamp(t / EACH, 0, 4.999);
        const i = Math.floor(place);
        turn(i, i ? go(t - i * EACH, 0, 0.62, inOut) : 1);
    };

    const group = kit.group(laptop, phone, ...tiles);
    return {
        group,
        shots: [
            [0, -2.9, 3.4, 10, -0.1, 1.4, 0], [1.6, -2.3, 2.9, 9.2, 0.05, 1.45, 0], [2.4, -0.9, 2.6, 8.9, 0.05, 1.45, 0], [3.7, 0.3, 2.5, 8.9, 0.1, 1.45, 0],
            [4.4, 1.5, 2.6, 9.1, 0.1, 1.45, 0], [5.6, 2, 2.6, 9.3, 0.15, 1.45, 0], [6.6, 1.5, 2.5, 10, 0.35, 1.5, 0.5], [8, 0.4, 2.6, 10.6, 0.4, 1.5, 0.5],
        ],
        update(t, life = 0) {
            laptop.lid.rotation.x = 1.5 - 1.66 * go(t, 0.05, 1.05);
            paint(turnWide, t);
            paint(turnSlim, Math.max(0, t - 0.1));
            const arrive = go(t, 0.35, 0.95);
            const lead = go(t, 4 * EACH - 0.12, 1.05, inOut);
            phone.position.set(mix(2.28, 0.86, lead), mix(1.24, 1.62, lead) + (1 - arrive) * 1.4 + Math.sin(lead * Math.PI) * 0.16 + Math.sin(life * 1.3) * 0.02, mix(0.95, 2.1, lead));
            phone.rotation.set(-0.06 * (1 - lead), mix(-0.34, -0.08, lead) - (1 - arrive) * 1.6 + Math.sin(lead * Math.PI) * 0.5, 0.02 * (1 - lead));
            phone.scale.setScalar(Math.max(0.001, arrive * mix(1, 1.16, lead)));
            laptop.position.set(-0.62 - lead * 0.2, 0.02, -lead * 0.7);
            tiles.forEach((tile, i) => {
                const k = spring(t, 4 * EACH + 0.62 + i * 0.09, 7.5, 0.68);
                const [x, y, z] = seats[i];
                tile.visible = k > 0.002;
                tile.position.set(mix(0.86, x, k), mix(1.62, y, k) + Math.sin(life * 1.2 + i * 1.7) * 0.035, mix(1.9, z, k));
                tile.rotation.set(Math.sin(life * 0.8 + i) * 0.06, (i === 1 ? 0.34 : -0.34) + (1 - k) * 2.4 + Math.sin(life * 0.7 + i * 2) * 0.08, 0);
                tile.scale.setScalar(Math.max(0.001, k));
            });

            const now = Math.min(4, Math.floor(t / EACH));
            const u = t - now * EACH;
            casts.forEach((cast, i) => cast.forEach(([object, [x, y, z], delay], n) => {
                const enter = spring(u, (i ? 0.24 : 0.7) + delay * 0.8, 9.5, 0.7);
                const leave = go(u, 1.3 + delay * 0.2, 0.24, (q) => q * q);
                const k = i === now ? enter * (1 - leave) : 0;
                object.visible = k > 0.002;
                object.scale.setScalar(Math.max(0.001, k * (object === campus ? 0.92 : 1)));
                object.position.set(x, y + Math.sin(life * 1.6 + n) * 0.014, 0.04 + z * k);
            }));
            office.rotation.set(0.16, -0.5 + u * 0.22, 0);
            campus.rotation.set(0.16, 0.42 - u * 0.12, 0);
            campus.wave(life + 1);
            goods.forEach((card, i) => { card.model.rotation.set(0.1, -0.5 + u * 0.42 + i * 0.1, 0); });
            goods[0].position.z -= press(now === 1 ? u : 0, 0.95) * 0.14;
            play.rotation.y = 0.25 - u * 0.2;
            play.scale.multiplyScalar(1 - 0.12 * press(now === 2 ? u : 0, 0.72));
            lessons.forEach((card, i) => card.paintAt(now === 2 ? go(u, 0.62 + i * 0.16, 0.26) : now > 2 ? 1 : 0));
        },
    };
}
