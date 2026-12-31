/* The whole country lights up, the price and the ownership papers come first, then the seal and the name. */
import { CatmullRomCurve3, CircleGeometry, Color, CylinderGeometry, ExtrudeGeometry, InstancedMesh, Mesh, MeshBasicMaterial, MeshStandardMaterial, Object3D, Shape, SphereGeometry, TorusGeometry, TubeGeometry, Vector3 } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, spring } from '../motion.js';
import { slab } from '../kit.js';

/* Bangladesh in degrees [east, north]: border, the three big rivers and the eight division cities. */
const BORDER = [
    [92.67, 22.04], [92.65, 21.32], [92.3, 21.47], [92.34, 20.72], [92.08, 21.19], [92.02, 21.7], [91.83, 22.18], [91.45, 22.72], [91.15, 22.5], [90.98, 22.12], [90.68, 21.9], [90.27, 21.84],
    [89.85, 22.04], [89.7, 21.86], [89.42, 21.97], [89.03, 22.06], [88.88, 22.88], [88.53, 23.63], [88.7, 24.23], [88.08, 24.5], [88.31, 24.87], [88.93, 25.24], [88.21, 25.77],
    [88.56, 26.45], [89.36, 26.01], [89.83, 25.97], [89.92, 25.27], [90.87, 25.13], [91.8, 25.15], [92.38, 24.98], [91.92, 24.13], [91.47, 24.07], [91.16, 23.5], [91.71, 22.99], [91.87, 23.62], [92.15, 23.63],
];
const RIVERS = [
    [[89.72, 25.85], [89.65, 25.2], [89.75, 24.5], [89.76, 23.85]],
    [[88.2, 24.5], [88.6, 24.32], [89.1, 23.98], [89.76, 23.82], [90.2, 23.45], [90.6, 23.24], [90.68, 22.8], [90.84, 22.3]],
    [[91.75, 24.75], [91.2, 24.4], [90.98, 24.0], [90.68, 23.55], [90.6, 23.26]],
];
const CITIES = [[90.41, 23.81], [88.6, 24.37], [91.8, 22.42], [89.55, 22.82], [91.87, 24.88], [90.36, 22.72], [89.25, 25.72], [90.4, 24.75]];
const SHIELD = 'M12 1.6 20.6 4.7v6.5c0 5.3-3.5 9.3-8.6 11.2-5.1-1.9-8.6-5.9-8.6-11.2V4.7z';
const TICK = 'M6.8 12.3 8.7 10.4 10.9 12.6 15.6 7.9 17.5 9.8 10.9 16.4z';

const SIZE = 0.76;
const spot = ([east, north], z = 0) => new Vector3((east - 90.38) * 0.915 * SIZE, (north - 23.62) * SIZE, z);
const inside = (x, y, points) => points.reduce((odd, a, i) => {
    const b = points[(i || points.length) - 1];
    return (a.y > y) !== (b.y > y) && x < ((b.x - a.x) * (y - a.y)) / (b.y - a.y) + a.x ? !odd : odd;
}, false);

export default function* (kit, words) {
    const light = (strength) => new MeshStandardMaterial({ color: '#8fdcb9', emissive: '#8fdcb9', emissiveIntensity: strength, roughness: 0.4 });

    /* The country */
    const outline = new CatmullRomCurve3(BORDER.map((place) => spot(place)), true, 'centripetal').getPoints(190).slice(0, -1);
    const shape = new Shape(outline);
    const block = (depth, bevel) => new ExtrudeGeometry(shape, { depth, bevelEnabled: true, bevelSize: bevel, bevelThickness: bevel, bevelOffset: -bevel * 0.4, bevelSegments: 3 });
    const land = new Mesh(block(0.2, 0.04), new MeshStandardMaterial({ color: '#0f4c39', roughness: 0.4, metalness: 0.25 }));
    land.castShadow = land.receiveShadow = true;
    const TOP = 0.245;
    yield;
    const coast = light(0);
    const border = new Mesh(new TubeGeometry(new CatmullRomCurve3(outline.map(({ x, y }) => new Vector3(x, y, TOP - 0.015)), true), 380, 0.013, 5, true), coast);
    yield;
    const water = light(0.9);
    const rivers = RIVERS.map((course) => new Mesh(new TubeGeometry(new CatmullRomCurve3(course.map((place) => spot(place, TOP))), 60, 0.02, 5), water));
    yield;

    /* A field of small lamps; waves of light run over it */
    const lamps = [];
    const streams = rivers.flatMap(({ geometry }) => geometry.parameters.path.getPoints(24));
    for (let y = -2.3; y < 2.4; y += 0.118) for (let x = -2; x < 2; x += 0.118) {
        const near = (points, distance) => points.some((point) => Math.hypot(point.x - x, point.y - y) < distance);
        if (inside(x, y, outline) && !near(outline, 0.075) && !near(streams, 0.075)) lamps.push({ x, y, far: Math.hypot(x, y) });
    }
    const field = new InstancedMesh(new CircleGeometry(0.024, 10), new MeshBasicMaterial({ toneMapped: false }), lamps.length);
    const one = new Object3D();
    const shade = new Color();
    lamps.forEach(({ x, y }, i) => {
        one.position.set(x, y, TOP + 0.004);
        one.updateMatrix();
        field.setMatrixAt(i, one.matrix);
        field.setColorAt(i, shade);
    });
    field.frustumCulled = false;
    yield;

    const heart = new Vector3(0, 0.12, 0.62);
    const cities = CITIES.map((place, i) => {
        const at = spot(place, TOP + 0.05);
        const pin = kit.mesh(new SphereGeometry(0.066, 18, 12), 'gold', at.x, at.y, at.z);
        const halo = kit.glow(0.75, '#ffd08a', 0);
        halo.position.copy(at).setZ(at.z + 0.05);
        const ring = new Mesh(new TorusGeometry(0.2, 0.01, 6, 40), new MeshBasicMaterial({ color: '#ffd9a0', transparent: true, opacity: 0 }));
        ring.layers.set(1);
        ring.position.copy(at);
        const trail = kit.trail(at.clone(), heart.clone(), new Vector3(0, 0.12, 0.75), 0.016, i % 2 ? '#8fdcb9' : '#ffd08a');
        return { pin, halo, ring, trail, at: 0.95 + i * 0.13 };
    });
    yield;

    /* The seal */
    const seal = kit.group(kit.puff(SHIELD, 'gold', { size: 1.62, depth: 0.12, bevel: 0.05 }), kit.puff(SHIELD, 'bottle', { size: 1.36, depth: 0.2, bevel: 0.05 }), kit.puff(TICK, 'white', { size: 0.74, depth: 0.08, bevel: 0.03 }));
    const [, , tick] = seal.children;
    const shine = kit.glow(4, '#ffd08a', 0);
    const map = kit.group(land, border, ...rivers, field, ...cities.flatMap(({ pin, halo, ring, trail }) => [pin, halo, ring, trail]), shine, seal);
    yield;

    /* Two papers: the price is known first, and everything is in the customer's name */
    const paper = (icon, title, rows, foot) => {
        const card = kit.card(2.25, 2.62, { r: 0.16, d: 0.1, px: 200, glow: 0.5 });
        card.paint = (done, sealed) => card.draw(`${done.map((k) => Math.round(k * 10))}${Math.round(sealed * 12)}`, (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.box(0, 0, W, 112, 0, pen.fade(0, 0, W, 112, ['#12674b', '#07301f'], 0.8));
            pen.dot(58, 56, 31, 'rgb(255 255 255 / .16)');
            pen.icon(icon, 40, 38, 36, C.mint);
            pen.text(title, 104, 70, 41, { weight: 800, fill: C.white, max: W - 128 });
            rows.forEach((row, i) => {
                const y = 172 + i * 78;
                pen.dot(48, y, 19, done[i] > 0 ? C.accent : C.panel, done[i] > 0 ? null : '#b4c6bc');
                pen.tick(48, y, 18, C.white, done[i]);
                pen.text(row, 84, y + 12, 32, { weight: 650, max: W - 112 });
                if (i < rows.length - 1) pen.box(28, y + 38, W - 56, 2, 1, C.line);
            });
            pen.c.globalAlpha = 0.25 + sealed * 0.75;
            pen.box(28, H - 98, W - 56, 70, 35, sealed > 0 ? '#ffe0a3' : C.panel);
            pen.text(foot, W / 2, H - 51, 33, { weight: 800, fill: '#4a2c08', align: 'center', max: W - 100 });
            pen.c.globalAlpha = 1;
        });
        return card;
    };
    const [price, owner] = words.trust;
    const papers = [
        { card: paper('bag', price.title, price.items, price.foot), side: -1, at: 2.45 },
        { card: paper('lock', owner.title, owner.items, owner.foot), side: 1, at: 4.2 },
    ];
    yield;

    /* The name, cut thick: the same letters behind each other */
    const face = kit.label('Mehmed IT', 1.06, { weight: 800, wide: true });
    face.castShadow = true;
    const name = kit.group(face);
    for (let i = 1; i <= 9; i += 1) {
        const layer = new Mesh(face.geometry, face.material.clone());
        Object.assign(layer.material, { transparent: false, alphaTest: 0.5 });
        layer.material.color.set(i === 1 ? '#8fdcb9' : '#23694f').multiplyScalar(1 - i * 0.05);
        layer.position.z = -i * 0.02;
        name.add(layer);
    }
    const caret = kit.mesh(slab(0.1, 1.02, 0.16, 0.03), light(1.1));
    caret.position.set(face.span / 2 + 0.02, 0.02, -0.08);
    const spark = kit.glow(2.4, '#8fdcb9', 0);
    spark.position.copy(caret.position).setZ(-0.25);
    name.add(caret, spark);
    yield;

    const edge = light(0);
    const stand = kit.group(kit.mesh(new CylinderGeometry(2.25, 2.32, 0.14, 80), 'stair', 0, 0.07, 0), new Mesh(new TorusGeometry(2.27, 0.014, 6, 120).rotateX(Math.PI / 2), edge));
    stand.children[1].position.y = 0.13;
    const confetti = kit.burst(50, 19);
    confetti.position.set(0, 2.4, 0.9);

    return {
        group: kit.group(map, stand, ...papers.map(({ card }) => card), name, confetti),
        mood: ['#2fae80', '#e8ab55'],
        shots: [
            [0, -2.7, 3.7, 6.7, -0.15, 2.95, 0], [1.3, -1.1, 3.3, 7.6, 0, 2.75, 0], [2.6, -2.6, 2.9, 9.0, -1.2, 2.75, 0.2], [3.9, -2.0, 2.8, 8.7, -1.15, 2.75, 0.2],
            [4.8, 2.1, 2.9, 9.0, 1.15, 2.75, 0.2], [5.6, 1.6, 2.9, 9.4, 0.7, 2.75, 0.2], [6.9, 0.4, 2.9, 11.9, 0, 2.55, 0], [8, -0.1, 2.9, 12.2, 0, 2.55, 0],
        ],
        update(t, life = 0) {
            const up = go(t, 0.1, 1.3);
            map.position.set(0, mix(1.2, 2.86, up) + Math.sin(life * 0.9) * 0.025, mix(-3.4, -0.35, up));
            map.rotation.set(mix(-1.25, -0.1, up), mix(0.75, 0, up) + Math.sin(life * 0.55) * 0.05, 0);
            stand.scale.setScalar(Math.max(0.001, go(t, 0.05, 0.8)));
            edge.emissiveIntensity = go(t, 0.7, 0.8) * 1.1;
            coast.emissiveIntensity = go(t, 0.5, 0.9) * 0.95;
            rivers.forEach(({ geometry }, i) => geometry.setDrawRange(0, Math.floor(60 * go(t, 0.75 + i * 0.12, 1.3, inOut)) * 30));

            const born = 5.35;
            const calm = 0.1 + go(t, 0.6, 1) * 0.08;
            const waves = [[t - 0.75, 1], [t - born - 0.12, 1.9], [(life % 5) - 1.2, 0.35 * go(t, 6.6, 0.6)]];
            lamps.forEach(({ far }, i) => {
                const lit = waves.reduce((sum, [since, power]) => sum + (since > 0 ? power * Math.exp(-(((since * 2.1 - far) / 0.36) ** 2)) : 0), calm);
                field.setColorAt(i, shade.setRGB(0.56 * lit, 0.95 * lit, 0.74 * lit));
            });
            field.instanceColor.needsUpdate = true;

            cities.forEach(({ pin, halo, ring, trail, at }, i) => {
                pin.scale.setScalar(Math.max(0.001, spring(t, at, 9, 0.5)));
                halo.material.opacity = t > at ? 0.42 + Math.exp(-(t - at) * 4) * 0.5 + Math.sin(life * 2 + i) * 0.06 : 0;
                const wide = clamp((t - at) / 0.9);
                ring.scale.setScalar(0.3 + wide * 1.5);
                ring.material.opacity = t > at ? (1 - wide) * 0.9 : 0;
                trail.run(clamp((t - 4.75 - (i % 4) * 0.06) / 0.62, 0, 1.45));
            });

            const s = spring(t, born, 7, 0.56);
            seal.visible = s > 0;
            seal.scale.setScalar(Math.max(0.001, s));
            seal.position.set(heart.x, heart.y, heart.z + (1 - clamp(s)) * 1.4);
            seal.rotation.set(0.04, (1 - clamp(s)) * 4.2 + Math.sin(life * 0.8) * 0.16, 0);
            const ok = spring(t, born + 0.38, 10, 0.5);
            tick.visible = ok > 0;
            tick.scale.setScalar(Math.max(0.001, ok));
            tick.position.z = 0.17 + (1 - clamp(ok)) * 0.5;
            shine.position.copy(heart).setZ(TOP + 0.08);
            shine.material.opacity = t > born ? 0.3 + Math.exp(-(t - born) * 2.4) * 0.5 : 0;

            papers.forEach(({ card, side, at }, n) => {
                const k = spring(t, at, 6.2, 0.7);
                card.visible = k > 0;
                const rest = go(t, 5.7, 1.1, inOut);
                card.position.set(side * mix(2.75, 3.08, rest) + side * (1 - k) * 2.6, 2.8 - (1 - k) * 0.5 + Math.sin(life + n * 2) * 0.03, mix(1.0, 0.35, rest) + (1 - k) * 1.6);
                card.rotation.set(0, -side * (0.22 + (1 - clamp(k)) * 1.3) + Math.sin(life * 0.7 + n) * 0.02, side * (1 - clamp(k)) * -0.2);
                card.paint([0, 1, 2].map((i) => go(t, at + 0.55 + i * 0.27, 0.28)), go(t, at + 1.4, 0.3));
            });

            const said = spring(t, 5.95, 6, 0.68);
            name.visible = said > 0;
            name.position.set(-0.05, mix(-0.5, 0.86, said), 2.05);
            name.rotation.x = (1 - clamp(said)) * 1.35;
            spark.material.opacity = go(t, 6.2, 0.5) * (0.42 + Math.sin(life * 3) * 0.12);
            confetti.at(t - born - 0.35);
        },
    };
}
