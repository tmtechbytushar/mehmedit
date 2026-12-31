/* The shop shuts for the night; the inbox keeps answering and writes down the order. */
import { BoxGeometry, Color, CylinderGeometry, Mesh, MeshBasicMaterial, MeshStandardMaterial, PlaneGeometry, SphereGeometry, TorusGeometry } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, spring } from '../motion.js';

const shop = (kit, words) => {
    const wall = new MeshStandardMaterial({ color: '#d8c6a4', roughness: 0.85 });
    const model = kit.group(
        kit.mesh(new BoxGeometry(3, 2.5, 1.5), wall, 0, 1.25, 0),
        kit.mesh(new BoxGeometry(3.16, 0.14, 1.66), 'bottle', 0, 2.56, 0),
        kit.mesh(new BoxGeometry(3.5, 0.1, 2.5), new MeshStandardMaterial({ color: '#2c4a40', roughness: 0.9 }), 0, 0.03, 0.35),
        kit.mesh(new BoxGeometry(1.72, 1.62, 0.06), 'bottle', -0.42, 0.88, 0.75),
    );
    // Lit from inside until the shutter is down
    const inside = kit.screen(1.56, 1.5, 0.02, { glow: 1 });
    inside.draw('in', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#ffe9b8', '#e8a94f'], 0));
        [0, 1].forEach((row) => { pen.box(16, 96 + row * 104, W - 32, 9, 2, '#8b5a1d'); [0, 1, 2].forEach((i) => pen.c.drawImage(kit.photo(['tee', 'bag', 'shoe'][(i + row) % 3]), 26 + i * 88, 10 + row * 104, 86, 86)); });
        pen.box(0, 226, W, 80, 0, '#a86b2a');
    });
    inside.position.set(-0.42, 0.88, 0.785);
    const shutter = kit.group(...Array.from({ length: 13 }, (_, i) => kit.mesh(new CylinderGeometry(0.066, 0.066, 1.6, 10).rotateZ(Math.PI / 2), 'silver', 0, -i * 0.118, 0)));
    shutter.position.set(-0.42, 1.6, 0.82);
    const pane = kit.mesh(new BoxGeometry(0.72, 0.95, 0.05), 'bottle', 0.98, 1.16, 0.75);
    const glass = new Mesh(new PlaneGeometry(0.6, 0.83), new MeshStandardMaterial({ color: '#0c2f28', emissive: '#ffcf7d', emissiveIntensity: 0.9, roughness: 0.1 }));
    glass.position.set(0.98, 1.16, 0.785);
    model.add(inside, shutter, pane, glass, kit.mesh(new BoxGeometry(0.03, 0.85, 0.03), 'bottle', 0.98, 1.16, 0.8), kit.mesh(new BoxGeometry(0.62, 0.03, 0.03), 'bottle', 0.98, 1.16, 0.8));
    // Awning: striped cloth with a scalloped edge
    const width = 3.2 / 8;
    for (let i = 0; i < 8; i += 1) {
        const tone = i % 2 ? 'white' : 'leather';
        const strip = kit.mesh(new BoxGeometry(width, 0.05, 0.92), tone, -1.6 + width * (i + 0.5), 2.2, 1.08);
        strip.rotation.x = 0.5;
        const hem = kit.mesh(new CylinderGeometry(width / 2, width / 2, 0.05, 20, 1, false, Math.PI / 2, Math.PI), tone, -1.6 + width * (i + 0.5), 1.97, 1.49);
        hem.rotation.set(Math.PI / 2, 0, 0);
        model.add(strip, hem);
    }
    const sign = kit.card(0.92, 0.42, { r: 0.06, d: 0.05 });
    sign.draw('s', (pen, W, H) => { pen.box(0, 0, W, H, 0, C.white); pen.box(8, 8, W - 16, H - 16, 6, null, { stroke: C.red, width: 4 }); pen.text(words.closed, W / 2, H / 2 + 15, 44, { align: 'center', weight: 800, fill: '#b8412f', max: W - 40 }); });
    sign.position.y = -0.36;
    const hanger = kit.group(sign, ...[-1, 1].map((side) => { const cord = kit.mesh(new CylinderGeometry(0.008, 0.008, 0.26, 6), 'dark', side * 0.17, -0.08, 0); cord.rotation.z = side * -0.9 + Math.PI; return cord; }));
    hanger.position.set(-0.42, 1.36, 0.96);
    model.add(hanger);
    // Street lamp
    const bulb = kit.mesh(new SphereGeometry(0.11, 20, 16), new MeshBasicMaterial({ color: '#ffe0a0', toneMapped: false }), -2.02, 2.72, 1.12);
    bulb.castShadow = false;
    const cone = kit.glow(2.6, '#ffc56b', 0.75);
    cone.position.set(-2.02, 2.66, 1.2);
    model.add(kit.mesh(new CylinderGeometry(0.035, 0.05, 2.8, 12), 'dark', -2.2, 1.4, 1.05), kit.mesh(new CylinderGeometry(0.025, 0.025, 0.3, 8).rotateZ(Math.PI / 2), 'dark', -2.1, 2.84, 1.08), bulb, cone);
    return Object.assign(model, { shutter, hanger, glass });
};

export default function* (kit, words) {
    const store = shop(kit, words);
    store.position.set(-2.15, 0.02, -0.7);
    store.rotation.y = 0.32;

    yield;
    const moon = new Mesh(new SphereGeometry(0.62, 40, 30), new MeshBasicMaterial({ color: new Color('#f8edd2').multiplyScalar(1.25) }));
    moon.position.set(-4.7, 5.5, -7);
    const moonlight = kit.glow(5.4, '#cfe6d8', 0.5);
    moonlight.position.set(-4.7, 5.5, -7.2);

    const phone = kit.phone(2.25, { h: 4.3, glow: 0.8 });
    phone.position.set(2.05, 2.24, 0.5);
    phone.draw('chat', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#0c3a2b', '#052015'], 0.4));
        pen.box(0, 0, W, 132, 0, '#0f4a37');
        pen.dot(52, 90, 25, C.mint);
        pen.icon('bolt', 38, 75, 30, C.deep);
        pen.text(words.page, 90, 88, 25, { fill: C.white, weight: 700, max: 180 });
        pen.dot(97, 110, 5, C.mint);
        pen.text(words.assistant, 109, 117, 19, { fill: C.mint, weight: 500, max: 170 });
        pen.text(words.night, W - 20, 90, 20, { fill: '#bfe0d1', align: 'right', weight: 500 });
        pen.box(20, H - 82, W - 40, 54, 27, 'rgb(255 255 255 / .1)');
        pen.box(W / 2 - 64, H - 14, 128, 5, 3, '#cfe6db');
    });

    yield;
    const bubble = (text, own, y) => {
        const size = 34;
        const w = Math.min(2.25, (kit.canvas(1, 1).pen.width(text, size, 600) + 58) / 200);
        const card = kit.card(w, 0.48, { r: 0.2, d: 0.08, body: own ? 'white' : 'leather' });
        card.draw('b', (pen, W, H) => { pen.box(0, 0, W, H, 0, own ? C.white : '#23795c'); pen.text(text, W / 2, H / 2 + 12, size, { align: 'center', fill: own ? C.ink : C.white, max: W - 40 }); });
        card.home = [own ? 1.16 - w / 2 : -1.16 + w / 2, y, 0.32];
        return card;
    };
    const [ask, reply, want] = [bubble(words.ask, false, 0.98), bubble(words.reply, true, 0.38), bubble(words.want, false, -0.22)];
    yield;
    const typing = kit.card(0.72, 0.38, { r: 0.19, d: 0.08 });
    typing.draw('t', (pen, W, H) => pen.box(0, 0, W, H, 0, C.white));
    typing.position.set(0.8, 0.38, 0.32);
    const dots = [-0.16, 0, 0.16].map((x) => kit.mesh(new SphereGeometry(0.048, 16, 12), 'leather', x, 0, 0.08));
    typing.add(...dots);

    yield;
    const order = kit.card(2.55, 1.02, { r: 0.13, d: 0.1 });
    const receipt = (t) => {
        const done = words.fields.map((_, i) => go(t, 6 + i * 0.28, 0.25));
        order.draw(done.map((k) => k.toFixed(1)).join(), (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.box(0, 0, 12, H, 0, C.warm);
            pen.box(30, 24, 156, 156, 18, pen.fade(30, 24, 156, 156, ['#17805d', '#07301f']));
            pen.text(words.order, 208, 70, 40, { weight: 800, max: W - 230 });
            words.fields.forEach((field, i) => {
                const [x, y] = [208 + (i % 2) * 138, 118 + Math.floor(i / 2) * 46];
                pen.dot(x + 13, y - 9, 13, done[i] ? C.accent : C.panel);
                pen.tick(x + 13, y - 9, 13, C.white, done[i]);
                pen.text(field, x + 34, y, 26, { max: i % 2 ? 124 : 100 });
            });
        });
    };
    const shirt = kit.tee(0.72);
    shirt.position.set(-0.735, -0.01, 0.24);
    order.add(shirt);

    yield;
    // The assistant: a small light with its own orbit
    const core = new Mesh(new SphereGeometry(0.2, 32, 24), new MeshStandardMaterial({ color: '#0f5a42', emissive: '#8fdcb9', emissiveIntensity: 1, roughness: 0.25 }));
    const orbits = [0, 1].map((i) => new Mesh(new TorusGeometry(0.34 + i * 0.08, 0.011, 8, 60), new MeshBasicMaterial({ color: i ? '#ffd08a' : '#8fdcb9', toneMapped: false })));
    const aura = kit.glow(2, '#8fdcb9', 0.5);
    const mind = kit.group(core, ...orbits, aura);

    phone.add(ask, reply, want, typing, order, mind);
    const group = kit.group(store, moon, moonlight, phone);
    return {
        group,
        night: 1,
        mood: ['#2f9d92', '#d98a3a'],
        shots: [
            [0, -4.8, 2.4, 8.2, -2.2, 1.65, 0], [2.0, -3.5, 2.2, 7.7, -1.9, 1.65, 0], [3.0, 0.4, 2.7, 8.4, 1.5, 2.5, 0.4], [4.8, 1.0, 2.6, 8.4, 1.6, 2.3, 0.4],
            [6.4, 0.9, 2.3, 8.4, 1.5, 2.1, 0.4], [8, -0.5, 2.9, 11.6, -0.1, 2.25, 0],
        ],
        update(t, life = 0) {
            const shut = go(t, 1.0, 0.85, (x) => (x < 0.8 ? (x / 0.8) ** 1.6 : 1 - Math.sin(((x - 0.8) / 0.2) * Math.PI) * 0.03));
            store.shutter.scale.y = mix(0.05, 1, shut);
            store.glass.material.emissiveIntensity = mix(1, 0.12, go(t, 1.8, 0.3));
            const hung = spring(t, 1.85, 8, 0.6);
            store.hanger.visible = hung > 0;
            store.hanger.scale.setScalar(Math.max(0.001, hung));
            const swing = Math.max(0, t - 1.85);
            store.hanger.rotation.z = Math.exp(-swing * 1.1) * Math.sin(swing * 6) * 0.32;

            phone.position.y = 2.24 + Math.sin(life * 1.1) * 0.02;
            phone.rotation.set(-0.02, -0.2 - (1 - go(t, 1.7, 1.2, inOut)) * 0.35, 0);
            receipt(t);
            [[ask, 2.25], [reply, 3.4], [want, 4.35]].forEach(([card, at], i) => {
                const k = spring(t, at, 8.5, 0.62);
                card.visible = k > 0;
                card.scale.setScalar(Math.max(0.001, k));
                card.position.set(card.home[0], card.home[1] - (1 - clamp(k)) * 0.35, mix(0.02, card.home[2], k) + Math.sin(life * 1.3 + i) * 0.012);
                card.rotation.x = (1 - clamp(k)) * 0.5;
            });
            const think = spring(t, 2.7, 11, 0.7) * (1 - go(t, 3.33, 0.12));
            typing.visible = think > 0.01;
            typing.scale.setScalar(Math.max(0.001, think));
            dots.forEach((dot, i) => { dot.position.y = Math.max(0, Math.sin((t - 2.5) * 13 - i * 0.9)) * 0.07; });

            const k = spring(t, 5.4, 7.5, 0.64);
            order.visible = k > 0;
            order.scale.setScalar(Math.max(0.001, k));
            order.position.set(0, -1.12 - (1 - clamp(k)) * 0.8, 0.5);
            order.rotation.set((1 - clamp(k)) * 0.8, 0.05, 0);
            shirt.rotation.set(0.08, -0.4 + Math.sin(t * 0.9) * 0.5, 0);

            const born = spring(t, 1.75, 7, 0.55);
            mind.visible = born > 0;
            mind.scale.setScalar(Math.max(0.001, born));
            mind.position.set(1.42, 1.72 + Math.sin(life * 1.7) * 0.05, 0.42);
            const busy = go(t, 2.4, 0.3) * (1 - go(t, 3.6, 0.5)) + go(t, 5, 0.3) * (1 - go(t, 6, 0.6));
            core.material.emissiveIntensity = 0.75 + busy * 0.9 + Math.sin(life * 4) * 0.08;
            aura.material.opacity = 0.32 + busy * 0.4;
            orbits.forEach((orbit, i) => orbit.rotation.set(1.1 + i * 0.7, t * (1.6 + i) * (1 + busy * 0.12), t * (i ? -1.2 : 0.8)));
        },
    };
}
