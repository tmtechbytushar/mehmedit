/* The customer pays, the coin is checked on its way, the order turns paid by itself. */
import { Mesh, MeshBasicMaterial, MeshStandardMaterial, TorusGeometry, PlaneGeometry, Vector3, QuadraticBezierCurve3 } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, press, spring } from '../motion.js';

const GATE = new Vector3(0.05, 2.55, 0);

export default function* (kit, words) {
    const phone = kit.phone(1.9);
    phone.position.set(-2.75, 2.02, 0.9);
    const [wallet, button] = [[20, 310, 350, 124], [20, 624, 350, 122]].map((area) => phone.front.window(...area));
    const checkout = (t) => {
        const chosen = go(t, 0.85, 0.25);
        const push = press(t, 1.75);
        const tap = clamp((t - 0.7) / 0.5) * (t < 1.2) || clamp((t - 1.72) / 0.5) * (t < 2.22);
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, '#f4f8f5');
            pen.box(0, 0, W, 292, 0, pen.fade(0, 0, W, 292, ['#0f6147', '#07301f']));
            pen.text(words.total, W / 2, 118, 28, { align: 'center', fill: C.mint, weight: 500 });
            pen.text(words.prices[0], W / 2, 194, 68, { align: 'center', fill: C.white, weight: 800 });
            pen.photo(kit.photo('tee'), W / 2 - 30, 216, 60, 60, 14, ['#17805d', '#0b4a36']);
            pen.box(16, 306, W - 32, H - 330, 26, C.white, { shadow: 0.12 });
            words.wallets.forEach((name, i) => {
                const y = 330 + i * 96;
                const on = i === 0 ? chosen : 0;
                pen.box(36, y, W - 72, 80, 16, on ? '#e2f5ec' : C.panel, on ? { stroke: C.accent, width: 4 * on } : {});
                pen.dot(74, y + 40, 15, C.white, on ? C.accent : '#b4c6bc');
                if (on) pen.dot(74, y + 40, 9 * on, C.accent);
                pen.text(name, 108, y + 51, 32, { weight: 600 });
                pen.box(W - 104, y + 28, 44, 24, 6, ['#dcebe3', '#dcebe3', '#dcebe3'][i]);
            });
            const inset = push * 7;
            pen.box(36 + inset, 638 + inset, W - 72 - inset * 2, 84 - inset * 2, 18, C.accent);
            pen.text(words.pay, W / 2, 692, 34, { align: 'center', fill: C.white, weight: 700, max: W - 110 });
            if (tap) { pen.c.globalAlpha = 1 - tap; pen.dot(t < 1.3 ? 210 : W / 2 + 40, t < 1.3 ? 370 : 684, 14 + tap * 46, 'rgb(16 32 26 / .35)'); pen.c.globalAlpha = 1; }
            pen.box(W / 2 - 64, H - 18, 128, 6, 3, C.ink);
        };
        const early = t < 1.3;
        phone.draw('page', picture);
        wallet.draw(`${chosen.toFixed(2)} ${early ? (+tap).toFixed(2) : 0}`, picture);
        button.draw(`${push.toFixed(2)} ${early ? 0 : (+tap).toFixed(2)}`, picture);
    };

    yield;
    const order = kit.card(2.35, 3.3, { r: 0.16, d: 0.12 });
    order.position.set(2.75, 2.05, 0.5);
    const [lamp, foot] = [[390, 30, 56, 52], [28, 470, 402, 172]].map((area) => order.front.window(...area));
    const ticket = (t) => {
        const paid = go(t, 6.05, 0.3);
        const sure = go(t, 6.55, 0.4);
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.text(words.order, 34, 72, 42, { weight: 800, max: W - 120 });
            pen.dot(W - 50, 56, 13, paid ? C.accent : C.warm);
            pen.box(34, 104, W - 68, 3, 1, C.line);
            pen.box(34, 132, 156, 156, 20, pen.fade(34, 132, 156, 156, ['#17805d', '#07301f']));
            pen.text(words.tee, 212, 190, 30, { max: W - 240, weight: 600 });
            pen.text(words.prices[0], 212, 244, 42, { max: W - 240, weight: 800 });
            pen.box(34, 320, W - 68, 3, 1, C.line);
            [[0.42, 0.26], [0.34, 0.2], [0.5, 0.3]].forEach(([a, b], i) => { pen.box(34, 352 + i * 34, W * a, 11, 6, '#cfdcd5'); pen.box(W - 34 - W * b, 352 + i * 34, W * b, 11, 6, '#dfe8e3'); });
            pen.box(34, 476, W - 68, 88, 44, C.panel, { stroke: C.line, width: 3 });
            pen.c.globalAlpha = 1 - paid;
            pen.text(words.due, W / 2, 531, 33, { align: 'center', fill: C.muted, max: W - 110 });
            pen.c.globalAlpha = sure;
            pen.text(words.confirmed, W / 2, 618, 31, { align: 'center', fill: C.accent, weight: 700, max: W - 80 });
            pen.c.globalAlpha = 1;
        };
        order.draw('page', picture);
        lamp.draw(paid > 0, picture);
        foot.draw(`${paid.toFixed(2)} ${sure.toFixed(2)}`, picture);
    };
    yield;
    const shirt = kit.tee(0.74);
    shirt.position.set(-0.62, 0.6, 0.26);
    const stamp = kit.card(2.05, 0.5, { r: 0.25, d: 0.12, body: 'bottle' });
    stamp.draw('s', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#17805d', '#0b6347']));
        const width = pen.width(words.paid, 46, 800);
        pen.tick(W / 2 - width / 2 - 26, H / 2, 32, C.mint);
        pen.text(words.paid, W / 2 + 24, H / 2 + 17, 46, { align: 'center', fill: C.white, weight: 800 });
    });
    order.add(shirt, stamp);

    yield;
    const ring = (r, tube, material) => new Mesh(new TorusGeometry(r, tube, 16, 80), material);
    const lit = new MeshStandardMaterial({ color: '#8fdcb9', emissive: '#8fdcb9', emissiveIntensity: 0.6, roughness: 0.3 });
    const gate = kit.group(ring(1.02, 0.075, kit.paint.silver), ring(0.9, 0.022, lit));
    const arcs = [0, 1, 2].map((i) => { const arc = new Mesh(new TorusGeometry(1.2 + i * 0.1, 0.014, 8, 50, 1.1 + i * 0.5), lit); gate.add(arc); return arc; });
    gate.children[0].castShadow = true;
    gate.position.copy(GATE);
    const beam = new Mesh(new PlaneGeometry(1.7, 0.035), new MeshBasicMaterial({ color: '#c8ffe4', transparent: true, toneMapped: false }));
    const veil = kit.glow(2.9, '#8fdcb9', 0);
    gate.add(beam, veil);
    beam.position.z = 0.24;
    veil.position.z = -0.1;

    yield;
    const coin = kit.coin(0.74);
    const flash = kit.glow(3.4, '#ffd08a', 0);
    const into = new QuadraticBezierCurve3(new Vector3(-2.6, 1.3, 1.15), new Vector3(-1.5, 3.9, 1.6), GATE.clone().setZ(0.02));
    const onward = new QuadraticBezierCurve3(GATE.clone().setZ(0.02), new Vector3(1.4, 3.7, 1.5), new Vector3(2.65, 1.45, 0.75));

    yield;
    const label = (text, y) => {
        const card = kit.card(1.72, 0.4, { r: 0.2, d: 0.08 });
        card.position.set(GATE.x, y, 0.55);
        card.at = (k) => card.draw(Math.round(k * 12), (pen, W, H) => { pen.box(0, 0, W, H, 0, C.white); pen.dot(40, H / 2, 22, k > 0 ? C.accent : C.panel, k > 0 ? null : '#b4c6bc'); pen.tick(40, H / 2, 20, C.white, k); pen.text(text, 76, H / 2 + 12, 32, { weight: 700, max: W - 96 }); });
        return card;
    };
    const checks = words.checks.map((check, i) => label(check, 1.02 - i * 0.5));
    const state = [[words.checking, '#cfe9dd'], [words.matched, '#8fdcb9']].map(([text, color]) => { const mark = kit.label(text, 0.27, { color }); mark.position.set(GATE.x, 4.13, 0.1); return mark; });
    yield;
    const sparks = kit.burst(44, 91);

    const group = kit.group(phone, order, gate, coin, flash, sparks, ...checks, ...state);
    return {
        group,
        mood: ['#2fa878', '#f0b04e'],
        shots: [
            [0, -4.2, 2.7, 7.4, -2.5, 2.1, 0.8], [1.7, -3.0, 2.3, 6.5, -2.4, 1.9, 0.8], [2.9, -0.9, 2.9, 8.4, -0.1, 2.4, 0], [4.9, 0.9, 2.6, 8.3, 0.1, 2.35, 0],
            [6.1, 2.6, 2.4, 7.6, 2.0, 1.95, 0.3], [6.7, 2.2, 2.5, 8.1, 1.6, 2.0, 0.3], [8, 0.5, 3.1, 11.8, 0.1, 2.25, 0],
        ],
        update(t, life = 0) {
            checkout(t);
            ticket(t);
            phone.rotation.set(-0.03, 0.34, 0);
            phone.position.y = 2.02 + Math.sin(life * 1.2) * 0.02;
            order.position.y = 2.05 + Math.sin(life * 1.1 + 2) * 0.02;
            order.rotation.set(-0.02, -0.36 + press(t / 2, 3) * 0.05, 0);
            shirt.rotation.set(0.1, -0.35 + Math.sin(t * 0.8) * 0.45, 0);

            const enter = go(t, 1.95, 0.95, inOut);
            const leave = go(t, 5.15, 0.85, inOut);
            coin.visible = t > 1.95 && leave < 1;
            (leave > 0 ? onward : into).getPoint(leave > 0 ? leave : enter, coin.position);
            coin.rotation.set(0.06, enter * Math.PI * 4 + leave * Math.PI * 4 + (leave > 0 ? 0 : go(t, 2.9, 2.2, (x) => x) * 0.6 - 0.3 * enter), 0);
            coin.scale.setScalar(Math.max(0.001, go(t, 1.95, 0.3) * mix(1, 0.75, leave)));
            flash.position.copy(coin.position);
            flash.position.z -= 0.2;
            flash.material.opacity = coin.visible ? 0.4 * go(t, 2.5, 0.3) * (1 - go(t, 5.15, 0.4)) : 0;

            const scan = go(t, 2.85, 0.3) * (1 - go(t, 4.75, 0.25));
            const ok = go(t, 4.75, 0.35);
            const intro = spring(t, 0.5, 6, 0.7);
            gate.scale.setScalar(Math.max(0.001, intro));
            gate.rotation.y = -0.18 + Math.sin(life * 0.6) * 0.06;
            arcs.forEach((arc, i) => { arc.rotation.z = (t * (1.1 + i * 0.6) + scan * 0.4) * (i % 2 ? -1 : 1) + i * 2; });
            lit.emissiveIntensity = 0.35 + scan * 0.7 + ok * 0.9;
            beam.visible = scan > 0.02;
            beam.material.opacity = scan;
            beam.position.y = Math.sin(t * 4.6) * 0.66;
            beam.scale.x = Math.sqrt(1 - (Math.sin(t * 4.6) * 0.72) ** 2);
            veil.material.opacity = 0.14 + scan * 0.2 + ok * 0.35 * (1 - go(t, 5.4, 1) * 0.5);
            state[0].visible = scan > 0.02;
            state[0].material.opacity = scan;
            state[1].visible = ok > 0;
            state[1].material.opacity = ok;
            state[1].scale.setScalar(0.8 + 0.2 * spring(t, 4.75, 10, 0.5));
            checks.forEach((card, i) => {
                const k = spring(t, 3.0 + i * 0.16, 9, 0.6);
                card.visible = k > 0;
                card.scale.setScalar(Math.max(0.001, k * (1 + press(t, 3.75 + i * 0.6) * 0.12)));
                card.at(go(t, 3.75 + i * 0.6, 0.3));
            });

            const land = go(t, 5.95, 0.22, (x) => x * x);
            const bounce = spring(t, 6.17, 16, 0.4);
            stamp.visible = land > 0;
            stamp.position.set(0, -0.96, mix(1.7, 0.12, land) + (bounce ? Math.sin(Math.PI * clamp(bounce)) * 0.05 : 0));
            stamp.scale.setScalar(mix(1.7, 1, land));
            stamp.rotation.z = mix(0.3, 0, land);
            order.position.z = 0.5 - press(t, 6.15) * 0.16;
            sparks.position.set(2.75, 1.9, 0.2);
            sparks.at(t - 6.17);
        },
    };
}
