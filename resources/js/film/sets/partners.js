/* The companies he has worked with, as plain names on glass. Their logos belong to them. */
import { MeshStandardMaterial, TorusGeometry, Mesh, Vector3 } from 'three';
import { C } from '../pen.js';
import { clamp, go, inOut, mix, spring } from '../motion.js';
import { slab } from '../kit.js';

export default function* (kit, words) {
    const mark = kit.label('mehmedit', 0.86, { weight: 700, wide: true });
    const caret = kit.mesh(slab(0.085, 0.86, 0.085, 0.03), new MeshStandardMaterial({ color: '#8fdcb9', emissive: '#8fdcb9', emissiveIntensity: 1.1 }));
    const light = kit.glow(2.6, '#8fdcb9', 0.6);
    mark.position.set(-0.08, 3.98, 0.6);
    caret.position.set(-0.08 + mark.span / 2 - 0.05, 4.0, 0.6);
    light.position.copy(caret.position).setZ(0.45);

    yield;
    const names = words.partners;
    const columns = names.length > 4 ? 3 : 2;
    const rows = Math.ceil(names.length / columns);
    const glass = new MeshStandardMaterial({ color: '#12503d', roughness: 0.16, metalness: 0.25, transparent: true, opacity: 0.78 });
    const plates = names.map((name, i) => {
        const row = Math.floor(i / columns);
        const inRow = Math.min(columns, names.length - row * columns);
        const column = (i % columns) - (inRow - 1) / 2;
        const plate = kit.group(kit.mesh(slab(2.35, 0.98, 0.12, 0.16, 0.035), glass), kit.mesh(slab(0.06, 0.52, 0.05, 0.025, 0.01), 'gold', -0.98, 0, 0.07));
        const text = kit.label(name, 0.36, { weight: 700 });
        if (text.span > 1.95) text.scale.setScalar(1.95 / text.span);
        text.position.set(0.08, 0.02, 0.085);
        const sheen = kit.glow(2.6, '#a8f0d0', 0);
        sheen.scale.y = 0.5;
        sheen.position.z = 0.12;
        plate.add(text, sheen);
        const home = new Vector3(column * 2.62, 2.42 - row * 1.24 + (rows === 1 ? -0.4 : 0), 0.15 + Math.abs(column) * 0.42);
        const trail = kit.trail(caret.position.clone(), home.clone().add(new Vector3(0, 0.3, 0.1)), new Vector3(column * 0.6, -0.2, 1.3), 0.014);
        return { plate, sheen, home, trail, turn: -column * 0.2, at: 1.2 + i * 0.62 };
    });
    yield;
    const halo = [0, 1].map((i) => { const ring = new Mesh(new TorusGeometry(4.4 + i * 0.5, 0.012, 8, 120), new MeshStandardMaterial({ color: '#8fdcb9', emissive: '#8fdcb9', emissiveIntensity: 0.5, transparent: true, opacity: 0.4 })); ring.position.set(0, 2.3, -3); return ring; });

    const group = kit.group(mark, caret, light, ...halo, ...plates.flatMap(({ plate, trail }) => [plate, trail]));
    return {
        group,
        mood: ['#2fae80', '#3a9fb0'],
        shots: [[0, -1.4, 3.9, 7.4, 0.1, 3.75, 0.4], [1.4, -1.1, 3.6, 8.8, 0, 3.2, 0.2], [3.0, -2.2, 2.6, 11.2, 0, 2.6, 0], [5.6, 1.9, 2.4, 11.4, 0, 2.5, 0], [8, 0.4, 2.9, 11.9, 0, 2.5, 0]],
        update(t, life = 0) {
            const k = go(t, 0.35, 0.9);
            mark.material.opacity = k;
            mark.position.z = mix(-1.6, 0.6, k);
            caret.scale.y = spring(t, 0.7, 9, 0.6) || 0.001;
            light.material.opacity = 0.4 + Math.sin(life * 3) * 0.12;
            halo.forEach((ring, i) => ring.rotation.set(0.25 + i * 0.12, Math.sin(t * 0.3 + i) * 0.3, 0));
            plates.forEach(({ plate, sheen, home, trail, turn, at }, i) => {
                const s = spring(t, at, 6.4, 0.68);
                trail.run(clamp((t - at + 0.42) / 0.62, 0, 1.45));
                plate.visible = s > 0;
                plate.position.set(home.x, home.y - (1 - s) * 0.9 + Math.sin(life * 1.1 + i * 1.3) * 0.022, mix(-4.5, home.z, s));
                plate.rotation.set((1 - clamp(s)) * -1.2, turn + (1 - clamp(s)) * 1.3 + Math.sin(life * 0.8 + i) * 0.02, 0);
                const wave = go(t, 5.4 + i * 0.14, 0.9, (x) => x);
                sheen.material.opacity = Math.max(t > at ? Math.exp(-(t - at) * 2.6) * 0.6 : 0, Math.sin(Math.PI * wave) * 0.4);
                sheen.position.x = mix(-0.9, 0.9, inOut(wave));
            });
        },
    };
}
