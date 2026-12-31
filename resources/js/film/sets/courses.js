/* A lesson plays, the student climbs one class at a time, and the ones who finished celebrate at the top. */
import { BoxGeometry, CapsuleGeometry, ConeGeometry, CylinderGeometry, LatheGeometry, Mesh, MeshBasicMaterial, MeshStandardMaterial, SphereGeometry, TorusGeometry, Vector2 } from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, spring } from '../motion.js';
import { slab } from '../kit.js';

const STAR = 'M50 4l13.500 28.500 31.500 4-23 21.500 6 31L50 74 22 89l6-31L5 36.500l31.500-4z';
const HOPS = [2.75, 3.4, 4.05, 4.7];
const step = (i) => ({ x: 0.1 + i * 1.12, y: 0.42 + i * 0.5, z: 0.35 - i * 0.12 });

const cap = (kit) => {
    const board = kit.mesh(new RoundedBoxGeometry(0.62, 0.045, 0.62, 2, 0.015), 'cap', 0, 0.13, 0);
    board.rotation.y = Math.PI / 4;
    const tassel = kit.group(kit.mesh(new CylinderGeometry(0.009, 0.009, 0.24, 6), 'gold', 0, -0.12, 0), kit.mesh(new ConeGeometry(0.035, 0.11, 10), 'gold', 0, -0.27, 0));
    tassel.position.set(0.37, 0.14, 0.12);
    const group = kit.group(kit.mesh(new CylinderGeometry(0.222, 0.236, 0.15, 28), 'cap', 0, 0.05, 0), board, kit.mesh(new SphereGeometry(0.03, 12, 8), 'gold', 0, 0.165, 0), tassel);
    return Object.assign(group, { tassel });
};

/* A small figure like a designer toy: no face, clear pose. */
const student = (kit, { shirt, skin, hair, scarf = false }) => {
    const matte = (color, roughness = 0.62) => new MeshStandardMaterial({ color, roughness });
    const cloth = matte(shirt);
    const flesh = matte(skin, 0.5);
    const outline = [[0.001, 0], [0.2, 0], [0.225, 0.04], [0.215, 0.24], [0.18, 0.42], [0.12, 0.52], [0.06, 0.56], [0.001, 0.565]].map(([x, y]) => new Vector2(x, y));
    const body = kit.mesh(new LatheGeometry(outline, 28), cloth, 0, 0.32, 0);
    body.scale.z = 0.78;
    const head = kit.group(kit.mesh(new SphereGeometry(0.2, 28, 22), flesh));
    if (scarf) {
        const wrap = kit.mesh(new SphereGeometry(0.225, 28, 22), matte(hair), 0, 0.012, -0.045);
        const drape = kit.mesh(new ConeGeometry(0.24, 0.34, 24, 1, true), matte(hair), 0, -0.17, -0.02);
        drape.material.side = 2;
        head.add(wrap, drape);
    } else head.add(kit.mesh(new SphereGeometry(0.212, 28, 18, 0, Math.PI * 2, 0, Math.PI * 0.52).rotateX(-0.42), matte(hair, 0.45), 0, 0.012, -0.012));
    head.position.y = 1.03;
    const limb = (x, y, length, material, thick) => {
        const joint = kit.group(kit.mesh(new CapsuleGeometry(thick, length, 5, 12), material, 0, -length / 2, 0));
        joint.position.set(x, y, 0);
        return joint;
    };
    const arms = [-1, 1].map((side) => { const arm = limb(side * 0.2, 0.76, 0.26, cloth, 0.055); arm.add(kit.mesh(new SphereGeometry(0.058, 14, 10), flesh, 0, -0.31, 0)); return arm; });
    const legs = [-1, 1].map((side) => { const leg = limb(side * 0.095, 0.35, 0.22, matte('#16302a'), 0.07); leg.add(kit.mesh(new RoundedBoxGeometry(0.13, 0.08, 0.21, 3, 0.035), 'white', 0, -0.31, 0.035)); return leg; });
    const pack = kit.mesh(new RoundedBoxGeometry(0.29, 0.36, 0.15, 4, 0.06), 'warm', 0, 0.62, -0.2);
    const hat = cap(kit);
    const figure = kit.group(body, head, ...arms, ...legs, pack);
    return Object.assign(kit.group(figure), { figure, head, arms, legs, pack, hat });
};

export default function* (kit, words) {
    kit.paint.cap ??= new MeshStandardMaterial({ color: '#0c2a20', roughness: 0.55 });
    const [ours, winners] = words.course;
    const lesson = words.sites[2];

    /* The class: a big screen on a slim stand */
    const board = kit.group(kit.mesh(slab(3.1, 2.06, 0.14, 0.14, 0.035), 'frame'), kit.mesh(slab(3.04, 2, 0.14, 0.12, 0.02), 'dark', 0, 0, 0.012));
    const front = kit.screen(2.94, 1.9, 0.08, { px: 230, glow: 0.7, glossy: true });
    front.position.z = 0.086;
    board.add(front);
    board.position.set(-2.4, 2.12, -0.35);
    board.add(kit.mesh(new CylinderGeometry(0.045, 0.045, 1.1, 16), 'frame', 0, -1.5, -0.02), kit.mesh(new CylinderGeometry(0.62, 0.66, 0.06, 48), 'frame', 0, -2.08, 0));
    const [blocks, bar] = [[34, 170, 446, 156], [20, 360, 636, 40]].map((area) => front.window(...area));
    const film = (t) => {
        const on = go(t, 0.35, 0.6);
        const at = go(t, 0.9, 4.2, (x) => x);
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, '#04140e');
            pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#16805d', '#052317'], 0.8));
            for (let i = 0; i < 6; i += 1) pen.dot(W * 0.84, H * 0.36, 50 + i * 46, null, 'rgb(143 220 185 / .13)', 2);
            pen.text(ours, 40, 92, 58, { weight: 800, fill: C.white, wide: true, max: W - 210 });
            pen.text(lesson.title, 40, 138, 31, { weight: 500, fill: C.mint, max: W - 210 });
            // The lesson itself: blocks that fall into place
            [[40, 176, 250, 142], [306, 176, 160, 64], [306, 254, 160, 64]].forEach(([x, y, w, h], i) => {
                const k = clamp(at * 5 - i * 0.7);
                pen.c.globalAlpha = k;
                pen.box(x, y + (1 - k) * 24, w, h, 14, ['rgb(255 255 255 / .94)', C.warm, C.mint][i]);
                if (i === 0) [0, 1, 2].forEach((n) => pen.box(x + 22, y + 26 + n * 34, [190, 150, 110][n] * clamp(at * 4 - 0.5 - n * 0.4), 13, 7, ['#0b6347', '#c8d6ce', '#c8d6ce'][n]));
            });
            pen.c.globalAlpha = 1;
            pen.box(40, H - 62, W - 80, 10, 5, 'rgb(255 255 255 / .22)');
            pen.box(40, H - 62, Math.max(10, (W - 80) * at), 10, 5, C.mint);
            pen.dot(40 + (W - 80) * at, H - 57, 12, C.white);
        };
        front.draw('page', picture);
        blocks.draw(at < 0.6 ? at.toFixed(3) : 'all', picture);
        bar.draw(Math.round(at * 200), picture);
        [front, blocks, bar].forEach(({ material }) => { material.emissiveIntensity = 0.7 * on; });
    };
    const play = kit.group(kit.mesh(new CylinderGeometry(0.33, 0.33, 0.12, 48).rotateX(Math.PI / 2), 'mint'), kit.puff('M8 5v14l11-7z', 'bottle', { size: 0.3, depth: 0.05, bevel: 0.02 }));
    play.children[1].position.set(0.03, 0, 0.09);
    play.position.set(0.92, 0.16, 0.24);
    board.add(play);
    yield;

    const books = [['leather', 1.0, 0.1], ['warm', 0.88, -0.22], ['bottle', 0.94, 0.3]].map(([cover, w, turn], i) => {
        const book = kit.group(kit.mesh(new RoundedBoxGeometry(w, 0.2, 0.68, 3, 0.03), cover), kit.mesh(new BoxGeometry(w - 0.03, 0.145, 0.66), 'white', 0.04, 0, 0.022));
        return Object.assign(book, { rest: 0.11 + i * 0.205, turn, at: 0.95 + i * 0.16 });
    });
    yield;

    /* One step per class */
    const edge = [0, 1, 2, 3].map(() => new MeshStandardMaterial({ color: '#8fdcb9', emissive: '#8fdcb9', emissiveIntensity: 0, roughness: 0.4 }));
    const stairs = [0, 1, 2, 3].map((i) => {
        const { x, y, z } = step(i);
        const block = kit.group(kit.mesh(new RoundedBoxGeometry(1.06, y, 1.5, 4, 0.05), 'stair', 0, y / 2, 0), kit.mesh(slab(0.94, 0.03, 0.03, 0.012, 0.004), edge[i], 0, y - 0.075, 0.752));
        block.position.set(x, 0, z);
        const tag = kit.card(0.86, 0.3, { r: 0.09, d: 0.05, px: 210 });
        tag.paint = (k) => tag.draw(Math.round(k * 12), (pen, W, H) => {
            pen.box(0, 0, W, H, 0, k > 0.5 ? '#d9f3e6' : C.white);
            pen.dot(32, H / 2, 17, k > 0 ? C.accent : C.panel, k > 0 ? null : '#b4c6bc');
            pen.tick(32, H / 2, 16, C.white, k);
            pen.text(lesson.items[i], 60, H / 2 + 11, 30, { weight: 700, max: W - 74 });
        });
        tag.position.set(0, y - 0.29, 0.79);
        block.add(tag);
        return Object.assign(block, { tag });
    });
    yield;

    const hero = student(kit, { shirt: '#e2a354', skin: '#b97a50', hair: '#17120f' });
    yield;
    const friends = [
        { shirt: '#3fae86', skin: '#c98d62', hair: '#1b1512', on: 0, dx: -0.02 },
        { shirt: '#eef4f0', skin: '#a86b45', hair: '#c9604d', scarf: true, on: 1, dx: 0 },
        { shirt: '#2b7fa0', skin: '#8e5a3a', hair: '#120e0c', on: 2, dx: 0.02 },
    ].map((look, i) => {
        const one = student(kit, look);
        const { x, y, z } = step(look.on);
        one.home = [x + look.dx, y, z - 0.12];
        one.at = 5.35 + i * 0.16;
        one.pack.visible = false;
        return one;
    });
    yield;

    const all = [hero, ...friends];
    const star = kit.puff(STAR, 'gold', { size: 0.78, depth: 0.12, bevel: 0.06 });
    const shine = kit.glow(3.4, '#ffd08a', 0);
    const sign = kit.card(2.7, 0.56, { r: 0.28, d: 0.1, body: 'gold', glow: 0.6 });
    sign.draw('s', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#ffe0a3', '#f3b559'])); pen.text(winners, W / 2, H / 2 + 18, 52, { align: 'center', weight: 800, fill: '#4a2c08', max: W - 60 }); });
    const beam = kit.beam(1.25, 5.8, '#ffd9a0');
    const ring = new Mesh(new TorusGeometry(0.5, 0.02, 10, 60).rotateX(Math.PI / 2), new MeshBasicMaterial({ color: '#ffd9a0', transparent: true }));
    ring.layers.set(1);
    const confetti = [kit.burst(54, 41), kit.burst(40, 77)];
    yield;

    const top = step(3);
    const floor = { x: -0.95, y: 0, z: 0.95 };
    beam.position.set(top.x, top.y + 2.8, top.z);
    ring.position.set(top.x, top.y + 0.02, top.z);
    star.position.set(top.x, 0, top.z - 0.1);
    confetti[0].position.set(top.x, 2.6, 0.1);
    confetti[1].position.set(0.9, 1.7, 0.1);

    const group = kit.group(board, ...books, ...stairs, ...all, ...all.map(({ hat }) => hat), star, shine, sign, beam, ring, ...confetti);
    group.children.forEach((child) => { child.position.x -= 0.35; });
    const X = -0.35;

    const pose = (one, { swing = 0, up = 0, squash = 0, sway = 0 }) => {
        one.figure.scale.set(1 + squash * 0.12, 1 - squash * 0.18, 1 + squash * 0.12);
        one.figure.rotation.z = sway;
        one.arms.forEach((arm, i) => {
            const side = i ? 1 : -1;
            arm.rotation.set(swing * side * 0.9 - up * 0.25, 0, side * (0.2 + up * 2.45));
        });
        one.legs.forEach((leg, i) => { leg.rotation.x = swing * (i ? -0.75 : 0.75); });
    };
    const wear = (one, lift, spin) => {
        const { x, y, z } = one.position;
        one.hat.position.set(x, y + (1.13 + lift) * one.scale.y, z - 0.01);
        one.hat.rotation.set(-0.08 + Math.sin(spin) * 0.35, one.rotation.y + spin, Math.sin(spin * 0.5) * 0.3);
        one.hat.scale.setScalar(one.scale.x);
        one.hat.tassel.rotation.z = Math.sin(spin * 2) * 0.4;
    };

    return {
        group,
        mood: ['#2fae80', '#f0b04e'],
        shots: [
            [0, -4.6, 3.0, 7.2, -2.7, 2.15, 0], [1.4, -3.3, 2.7, 6.9, -2.4, 1.95, 0], [2.6, -1.6, 2.5, 7.5, -1.3, 1.6, 0.2], [3.9, 0.7, 2.7, 7.4, 0.8, 1.75, 0.2],
            [5.0, 2.7, 3.1, 7.4, 2.4, 2.55, 0.1], [5.9, 2.6, 3.2, 8.4, 1.9, 2.55, 0], [7.0, 0.5, 3.1, 11.9, -0.05, 2.5, 0], [8, -0.1, 3.1, 12.3, -0.12, 2.5, 0],
        ],
        update(t, life = 0) {
            film(t);
            const rise = go(t, 0.1, 0.9);
            board.rotation.set(-0.03, 0.3 - (1 - rise) * 0.8, 0);
            play.scale.setScalar(Math.max(0.001, spring(t, 0.75, 8, 0.55) * (1 - go(t, 1.55, 0.3, inOut))));
            play.rotation.y = 0.3 - t * 0.2;
            books.forEach((book) => {
                const k = spring(t, book.at, 8, 0.7);
                book.visible = k > 0;
                book.position.set(-3.45 + X, book.rest + (1 - k) * 1.1, 0.95);
                book.rotation.set(0, book.turn + 0.3 + (1 - clamp(k)) * 1.6, 0);
            });
            stairs.forEach((block, i) => {
                const k = spring(t, 1.35 + i * 0.13, 6.5, 0.72);
                block.visible = k > 0;
                block.scale.y = Math.max(0.001, k);
                const landed = HOPS[i] + 0.5;
                block.tag.paint(go(t, landed, 0.3));
                block.tag.position.z = 0.79 + (t > landed ? Math.exp(-(t - landed) * 5) * 0.16 : 0);
                edge[i].emissiveIntensity = t > landed ? 0.9 + Math.exp(-(t - landed) * 3) * 2.4 : 0.05;
            });

            /* The climb */
            let place = { x: floor.x, y: floor.y, z: floor.z };
            let air = 0;
            let squash = 0;
            HOPS.forEach((at, i) => {
                const k = clamp((t - at) / 0.5);
                if (k > 0) {
                    const [a, b, glide] = [i ? step(i - 1) : floor, step(i), k * k * (3 - 2 * k)];
                    place = { x: mix(a.x, b.x, glide), y: mix(a.y, b.y, go(k, 0, 1, (x) => 1 - (1 - x) ** 2.4)) + Math.sin(Math.PI * k) * 0.42, z: mix(a.z, b.z, glide) };
                    air = Math.sin(Math.PI * k);
                }
                const after = t - at - 0.5;
                squash += after > 0 ? Math.exp(-after * 9) * Math.sin(after * 22) : 0;
                squash += Math.sin(Math.PI * clamp((t - at + 0.16) / 0.16)) * 0.7;
            });
            const proud = go(t, 5.3, 0.6, inOut);
            const toss = clamp((t - 6.3) / 1.25);
            const throwing = Math.sin(Math.PI * clamp((t - 6.05) / 1.6));
            const born = spring(t, 0.95, 7.5, 0.62);
            hero.visible = born > 0;
            hero.scale.setScalar(Math.max(0.001, born * 0.98));
            hero.position.set(place.x + X, place.y, place.z);
            hero.rotation.y = mix(mix(-2.35, 1.25, go(t, 2.2, 0.55, inOut)), 0.02, go(t, 5.15, 0.6, inOut));
            pose(hero, { swing: air * 0.9, up: Math.max(proud * 0.55 * (1 - go(t, 5.9, 0.3)), throwing), squash, sway: Math.sin(life * 1.6) * 0.015 });
            hero.head.rotation.set(t < 2.4 ? -0.2 : 0, Math.sin(life * 0.8) * 0.08, 0);

            const crown = go(t, 5.15, 0.42, (x) => x * x);
            hero.hat.visible = t > 5.15;
            const fly = Math.sin(Math.PI * toss);
            wear(hero, (1 - crown) * 1.7 + fly * 1.05, toss * Math.PI * 2 + (1 - crown) * 2);
            friends.forEach((one, i) => {
                const k = spring(t, one.at, 8, 0.6);
                one.visible = one.hat.visible = k > 0;
                one.scale.setScalar(Math.max(0.001, k * 0.94));
                const jump = Math.abs(Math.sin(clamp((t - 6.1 - i * 0.08) / 1.1) * Math.PI)) * 0.16;
                one.position.set(one.home[0] + X, one.home[1] + jump, one.home[2]);
                one.rotation.y = 0.12 - i * 0.05;
                const wave = Math.sin(Math.PI * clamp((t - 6.05 - i * 0.07) / 1.6));
                pose(one, { up: wave, swing: 0, sway: Math.sin(life * 1.5 + i * 2) * 0.02 });
                const own = clamp((t - 6.3 - i * 0.07) / 1.2);
                wear(one, Math.sin(Math.PI * own) * (0.85 + i * 0.12), own * Math.PI * 2);
            });

            const won = spring(t, 5.55, 6.5, 0.58);
            star.visible = won > 0;
            star.scale.setScalar(Math.max(0.001, won));
            star.position.set(top.x + X + 0.9, top.y + 1.0 + Math.sin(life * 1.4) * 0.05, top.z);
            star.rotation.set(0.05, (1 - clamp(won)) * 5 + Math.sin(life * 0.9) * 0.45, 0);
            shine.position.copy(star.position).setZ(star.position.z - 0.25);
            shine.material.opacity = go(t, 5.55, 0.5) * (0.42 + Math.sin(life * 2) * 0.05);
            const named = spring(t, 6.25, 7, 0.66);
            sign.visible = named > 0;
            sign.scale.setScalar(Math.max(0.001, named));
            sign.position.set(0.75 + X, 4.5 + Math.sin(life * 1.1) * 0.02 + (1 - named) * 0.5, 0.2);
            sign.rotation.set((1 - clamp(named)) * 0.8, 0.04, 0);
            beam.power(go(t, 5, 0.5) * 0.2);
            const wave = go(t, 5.2, 0.9);
            ring.scale.setScalar(0.3 + wave * 1.6);
            ring.material.opacity = t > 5.2 ? 1 - wave : 0;
            confetti[0].at(t - 5.6);
            confetti[1].at(t - 6.35);
        },
    };
}
