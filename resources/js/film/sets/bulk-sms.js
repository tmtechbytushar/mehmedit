/* One message leaves the owner's own number and lands on every customer's phone. */
import { Mesh, MeshStandardMaterial, Vector3 } from 'three';
import { C } from '../pen.js';
import { clamp, dice, go, inOut, press, spring } from '../motion.js';
import { slab } from '../kit.js';

const split = (text) => [...new Intl.Segmenter('bn', { granularity: 'grapheme' }).segment(text)].map(({ segment }) => segment);

export default function* (kit, words) {
    const phone = kit.phone(1.95);
    phone.position.set(-2.35, 2.06, 1.7);
    const lines = words.sms.map(split);
    const [card, text, button] = [[14, 122, 362, 128], [14, 330, 362, 274], [14, 628, 362, 98]].map((area) => phone.front.window(...area));
    const compose = (t) => {
        const number = go(t, 1.35, 0.4);
        const first = Math.round(lines[0].length * go(t, 2.7, 0.8, (x) => x));
        const second = Math.round(lines[1].length * go(t, 3.6, 0.9, (x) => x));
        const push = press(t, 4.85);
        const done = go(t, 6.7, 0.35);
        const caret = t > 2.4 && t < 4.7;
        const picture = (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.text(words.compose, 26, 100, 34, { weight: 800 });
            pen.box(20, 128, W - 40, 116, 20, number > 0 ? pen.fade(20, 128, W, 116, ['#12674b', '#07301f']) : C.panel);
            pen.c.globalAlpha = Math.max(0.25, number);
            pen.box(42, 152, 52, 68, 9, C.warm);
            pen.box(52, 176, 32, 32, 6, '#8b5a1d');
            pen.text(words.own, 116, 176, 23, { fill: number > 0 ? C.mint : C.muted, weight: 500 });
            pen.text('01XXX-XXXXXX', 116, 214, 29, { fill: number > 0 ? C.white : C.muted, weight: 700 });
            pen.c.globalAlpha = 1;
            [0, 1, 2].forEach((i) => { pen.dot(48 + i * 28, 290, 21, [C.mint, C.warm, '#bfe0d1'][i], C.white, 4); pen.icon('person', 36 + i * 28, 278, 24, C.deep); });
            pen.text(words.contacts, 142, 299, 26, { fill: C.muted, max: W - 160 });
            pen.box(20, 336, W - 40, 262, 22, C.panel);
            pen.text(lines[0].slice(0, first).join(''), 44, 412, 52, { weight: 800, max: 0 });
            pen.text(lines[1].slice(0, second).join(''), 44, 470, 37, { weight: 600 });
            if (caret) {
                const [text, y, size, weight] = second || first === lines[0].length ? [lines[1].slice(0, second).join(''), 440, 37, 600] : [lines[0].slice(0, first).join(''), 372, 52, 800];
                pen.box(49 + pen.width(text, size, weight), y, 4, size, 2, C.accent);
            }
            const inset = push * 7;
            pen.box(20 + inset, 634 + inset, W - 40 - inset * 2, 86 - inset * 2, 20, done > 0 ? C.mint : C.accent);
            if (done > 0) pen.tick(76, 677, 30, C.deep, done);
            else pen.icon('send', W - 98, 656, 42, C.white);
            pen.text(done > 0 ? words.delivered : words.send, W / 2 + (done > 0 ? 22 : -10), 689, 34, { align: 'center', fill: done > 0 ? C.deep : C.white, weight: 700, max: 220 });
            pen.box(W / 2 - 64, H - 22, 128, 6, 3, C.ink);
        };
        phone.draw('page', picture);
        card.draw(number.toFixed(2), picture);
        text.draw(`${first} ${second} ${caret}`, picture);
        button.draw(`${push.toFixed(2)} ${done.toFixed(2)}`, picture);
    };

    yield;
    const sim = kit.group(kit.puff('M0 0h20l12 12v28q0 4-4 4H4q-4 0-4-4z', 'warm', { size: 0.62, depth: 0.03, bevel: 0.012 }), kit.mesh(slab(0.26, 0.24, 0.02, 0.04), 'gold', 0, -0.09, 0.028));

    /* The customers: rows that rise towards the back, like a crowd */
    const w = 0.78;
    const h = w * 2.05;
    const body = slab(w, h, 0.1, 0.12, 0.03);
    const off = kit.screen(w - 0.06, h - 0.06, 0.1, { px: 200, glow: 0.2 });
    off.draw('off', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#17382d', '#0a1a14'])); pen.box(W / 2 - 17, 12, 34, 9, 5, '#050a08'); });
    yield;
    const on = kit.screen(w - 0.06, h - 0.06, 0.1, { px: 200, glow: 0.7 });
    on.draw('on', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#d3f3e4', '#8fd4b5']));
        pen.box(W / 2 - 17, 12, 34, 9, 5, '#0b120f');
        pen.box(9, 52, W - 18, 116, 16, C.white);
        pen.dot(28, 74, 10, C.accent);
        pen.box(44, 69, 44, 9, 5, '#b9cdc3');
        pen.text(words.sms[0], 19, 118, 32, { weight: 800, max: W - 38 });
        pen.text(words.sms[1], 19, 148, 22, { fill: C.muted, max: W - 38 });
        pen.dot(W / 2, 226, 25, C.accent);
        pen.tick(W / 2, 226, 23);
        pen.box(W / 2 - 22, H - 14, 44, 4, 2, C.deep);
    });
    yield;
    const roll = dice(5);
    const crowd = [];
    [[4, 0.1, 0.86], [5, -1.9, 1.55], [6, -4, 2.35], [7, -6.2, 3.25]].forEach(([count, z, y], row) => {
        for (let i = 0; i < count; i += 1) {
            const lit = new Mesh(on.geometry, new MeshStandardMaterial().copy(on.material));
            const dim = off.clone();
            lit.position.z = dim.position.z = 0.054;
            const one = kit.group(kit.mesh(body, 'frame'), dim, lit);
            const x = -0.25 + (i - (count - 1) / 2) * 1.16 + 1.75 + row * 0.12;
            one.position.set(x, y, z + Math.abs(i - (count - 1) / 2) * 0.16);
            one.rotation.y = -(x - 0.2) * 0.075;
            crowd.push({ one, lit, dim, y, turn: one.rotation.y, at: 5.75 + row * 0.2 + roll() * 0.35, seed: roll() * 6 });
        }
    });
    yield;
    const start = phone.position.clone().add(new Vector3(0.3, 0.9, 0.25));
    const envelope = slab(0.3, 0.2, 0.03, 0.06);
    crowd.forEach((person) => {
        const end = person.one.position.clone().add(new Vector3(0, 0.15, 0.08));
        person.trail = kit.trail(start, end, new Vector3(0, 1.5 + roll() * 1.1, 0.5));
        person.note = kit.mesh(envelope, 'white');
        person.note.castShadow = false;
    });
    yield;
    const flash = kit.glow(4.6, '#8fdcb9', 0);
    flash.position.copy(start).add(new Vector3(0, -1.2, 0.2));

    /* An OTP goes out the same way: one code, digit by digit */
    const otp = kit.card(3.3, 1.12, { r: 0.18, d: 0.12, glow: 0.6 });
    otp.draw('o', (pen, W, H) => {
        pen.box(0, 0, W, H, 0, C.white);
        pen.dot(50, 48, 24, C.accent);
        pen.icon('lock', 34, 31, 32, null, C.white);
        pen.text(words.otp, 90, 60, 36, { weight: 800, max: W - 120 });
    });
    const digits = [...'482916'].map((digit, i) => {
        const tile = kit.card(0.44, 0.56, { r: 0.09, d: 0.08, body: 'mint', glow: 0.6 });
        tile.draw('d', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#a8ebcb', '#7fd3ad'])); pen.text(digit, W / 2, H / 2 + 23, 66, { align: 'center', weight: 800, fill: C.deep }); });
        tile.position.set((i - 2.5) * 0.505, -0.2, 0.1);
        return tile;
    });
    otp.add(...digits);
    yield;

    const group = kit.group(phone, sim, flash, otp, ...crowd.flatMap(({ one, trail, note }) => [one, trail, note]));
    return {
        group,
        mood: ['#2bb08c', '#4aa3b8'],
        shots: [
            [0, -3.9, 3.5, 7.7, -2.3, 2.9, 1.5], [1.5, -3.4, 3.2, 6.6, -2.3, 2.75, 1.6], [2.8, -1.5, 2.3, 6.6, -2.25, 2.2, 1.6], [4.6, -1.0, 2.1, 6.9, -2.1, 2.0, 1.6],
            [5.4, -0.3, 3.1, 9.2, -0.7, 2.3, 0], [6.6, 0.5, 3.7, 12, 0.1, 2.5, 0], [8, 1.0, 3.6, 13, 0.15, 2.6, 0],
        ],
        update(t, life = 0) {
            compose(t);
            const slot = go(t, 0.35, 1, inOut);
            sim.position.set(-2.35 + 0.35, 5.7 - slot * 1.65, 1.7 - 0.02);
            sim.rotation.set(0, (1 - go(t, 0.1, 0.9)) * 3.4, Math.PI);
            sim.visible = t < 1.42;
            phone.position.y = 2.06 + Math.sin(life * 1.2) * 0.02 - press(t, 1.28) * 0.07;
            phone.rotation.set(-0.03, 0.26 - go(t, 4.9, 1.2, inOut) * 0.02, 0);
            const kick = press(t, 4.95);
            phone.position.z = 1.7 - kick * 0.18;
            flash.material.opacity = kick * 0.9 + 0.12 * go(t, 5, 0.5);
            const code = spring(t, 6.35, 7, 0.64);
            otp.visible = code > 0;
            otp.scale.setScalar(Math.max(0.001, code));
            otp.position.set(0.95, 4.72 + (1 - code) * 0.7 + Math.sin(life * 1.1) * 0.02, 0.6);
            otp.rotation.set((1 - clamp(code)) * 0.9, -0.06, 0);
            digits.forEach((tile, i) => { const k = spring(t, 6.6 + i * 0.1, 11, 0.55); tile.visible = k > 0; tile.rotation.x = (1 - k) * 1.5; tile.position.z = 0.1 + (1 - clamp(k)) * 0.3; });
            crowd.forEach(({ one, lit, dim, y, turn, at, trail, note, seed }, i) => {
                const flight = (t - (at - 0.8)) / 0.8;
                trail.run(clamp(flight, 0, 1.45) * (flight > 0 ? 1 : 0));
                note.visible = flight > 0 && flight < 1;
                if (note.visible) {
                    trail.curve.getPoint(clamp(flight), note.position);
                    note.rotation.set(-0.5 + flight * 0.9, 0.5 - flight * 0.8, Math.sin(flight * 6 + i) * 0.3);
                    note.scale.setScalar(Math.sin(Math.PI * clamp(flight * 0.86 + 0.08)));
                }
                const got = t - at;
                lit.visible = got > 0;
                dim.visible = got <= 0;
                lit.material.emissiveIntensity = 0.7 + Math.exp(-Math.max(0, got) * 5) * 0.55;
                const shake = got > 0 ? Math.exp(-got * 5) * Math.sin(got * 48) : 0;
                one.rotation.z = shake * 0.12;
                one.rotation.y = turn;
                one.position.y = y + Math.sin(life * 0.9 + seed) * 0.018 + (got > 0 ? Math.exp(-got * 5) * 0.12 : 0);
            });
        },
    };
}
