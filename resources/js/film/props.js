/* The props on the service cards. They are modelled here and photographed once into public/img/props/<slug>.webp;
   no page loads this file. To take new photos while Vite runs, call `shoot(slug)` from the browser: it returns a WebP blob. */
import { CapsuleGeometry, CylinderGeometry, DirectionalLight, LatheGeometry, MeshPhysicalMaterial, NeutralToneMapping, PerspectiveCamera, Scene, SphereGeometry, TorusGeometry, Vector2, WebGLRenderer } from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { toCreasedNormals } from 'three/addons/utils/BufferGeometryUtils.js';
import { Kit, slab } from './kit.js';
import { C } from './pen.js';
import { room } from './studio.js';

const box = (w, h, d, r = 0.05) => new RoundedBoxGeometry(w, h, d, 5, r);
const put = (object, x = 0, y = 0, z = 0, rx = 0, ry = 0, rz = 0) => { object.position.set(x, y, z); object.rotation.set(rx, ry, rz); return object; };

const envelope = (kit, size) => {
    const group = kit.group(kit.mesh(slab(size, size * 0.68, size * 0.09, size * 0.07), 'white'));
    const flap = kit.puff('M0 0 50 34 100 0z', 'mint', { size: size * 0.93, depth: size * 0.02, bevel: size * 0.018 });
    flap.position.set(0, size * 0.17, size * 0.06);
    group.add(flap);
    return group;
};

const models = {
    website(kit) {
        const laptop = kit.laptop();
        laptop.scale.setScalar(0.262);
        laptop.draw('page', (pen, W, H) => {
            pen.box(0, 0, W, H, 0, C.white);
            pen.box(0, 86, W, H * 0.6, 0, pen.fade(0, 86, W, H * 0.6, ['#17805d', '#07301f'], 0.8));
            pen.box(44, 30, 34, 34, 9, C.accent); pen.box(W - 190, 26, 146, 42, 21, C.accent);
            pen.box(64, 180, 420, 46, 14, C.white); pen.box(64, 250, 300, 24, 12, C.mint); pen.box(64, 314, 190, 62, 16, C.warm);
            pen.dot(W * 0.76, 300, 128, 'rgb(143 220 185 / .22)'); pen.dot(W * 0.76, 300, 82, C.mint);
            [0, 1, 2].forEach((i) => pen.box(44 + i * 322, H - 142, 300, 112, 16, C.panel));
        });
        laptop.lid.rotation.x = -0.2;
        const pointer = put(kit.puff('M4 2 20 13l-7 1.500 4 7-3 1.500-4-7-6 5z', 'gold', { size: 0.36, depth: 0.05, bevel: 0.025 }), 0.5, -0.02, 0.62, 0, 0, 0.1);
        return kit.group(put(laptop, -0.04, -0.46, 0), pointer);
    },
    'auto-payment'(kit) {
        const card = kit.card(1.12, 0.72, { r: 0.09, d: 0.05, body: 'bottle', glow: 0.25 });
        card.draw('c', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#22a077', '#07301f'], 0.8)); pen.box(24, 46, 40, 30, 7, '#ffd08a'); pen.box(24, 98, 124, 9, 5, 'rgb(255 255 255 / .75)'); pen.box(24, 116, 72, 7, 4, 'rgb(255 255 255 / .4)'); });
        const done = kit.group(kit.mesh(new CylinderGeometry(0.19, 0.19, 0.08, 48).rotateX(Math.PI / 2), 'mint'), put(kit.puff('M2 11l5 5L18 4l2.500 2.500L7 21-.5 13.500z', 'bottle', { size: 0.2, depth: 0.03, bevel: 0.012 }), 0, 0, 0.055));
        return kit.group(put(card, -0.1, 0.12, -0.1, 0, 0.1, 0.16), put(kit.coin(0.62), 0.3, -0.24, 0.32, 0, 0.1, -0.08), put(done, -0.48, -0.32, 0.24));
    },
    'auto-reply'(kit) {
        const shape = 'M14 0h72q14 0 14 14v36q0 14-14 14H34L16 80V64h-2Q0 64 0 50V14Q0 0 14 0z';
        const mine = kit.puff(shape, 'mint', { size: 0.98, depth: 0.12, bevel: 0.06 });
        const theirs = kit.puff(shape, 'white', { size: 0.66, depth: 0.1, bevel: 0.045 });
        theirs.scale.x = -1;
        theirs.material = theirs.material.clone();
        theirs.material.side = 2;
        const dots = [-0.2, 0, 0.2].map((x) => kit.mesh(new SphereGeometry(0.065, 24, 18), 'bottle', x - 0.12, 0.23, 0.16));
        return kit.group(put(mine, -0.12, 0.16, 0), ...dots, put(theirs, 0.34, -0.32, 0.26), put(kit.puff('M13.500 2 4.500 13.500h6L9 22l9.500-12h-6.500z', 'gold', { size: 0.26, depth: 0.04, bevel: 0.02 }), 0.34, -0.285, 0.42));
    },
    'auto-post'(kit) {
        const page = kit.card(0.86, 1.08, { r: 0.08, d: 0.06, glow: 0.5 });
        page.draw('p', (pen, W, H) => { pen.box(0, 0, W, H, 0, C.white); pen.box(16, 16, W - 32, 84, 12, pen.fade(16, 16, W - 32, 84, ['#2f9d75', '#0b4a36'])); pen.dot(W - 48, 46, 15, '#ffd08a'); [132, 104, 120, 70].forEach((w, i) => pen.box(16, 118 + i * 21, w, i ? 9 : 13, 5, i ? '#c4d3cb' : C.accent)); });
        const plane = kit.group(kit.puff('M2 10 22 2l-7 20-4-9z', 'mint', { size: 0.64, depth: 0.04, bevel: 0.03 }));
        return kit.group(put(page, -0.14, 0, -0.1, 0, 0, 0.09), put(plane, 0.36, -0.22, 0.34, 0, 0, -0.06), put(kit.mesh(new SphereGeometry(0.07, 24, 18), 'gold'), -0.46, -0.52, 0.3));
    },
    'bulk-sms'(kit) {
        const phone = kit.phone();
        phone.scale.setScalar(0.32);
        phone.draw('p', (pen, W, H) => { pen.box(0, 0, W, H, 0, pen.fade(0, 0, W, H, ['#d9f5e8', '#7fd3ad'])); [0, 1].forEach((i) => { pen.box(28, 110 + i * 190, W - 56, 160, 34, C.white); pen.box(58, 146 + i * 190, 210, 22, 11, C.accent); pen.box(58, 190 + i * 190, 260, 16, 8, '#c4d3cb'); pen.box(58, 222 + i * 190, 170, 16, 8, '#c4d3cb'); }); pen.dot(W / 2, H - 170, 62, C.accent); pen.tick(W / 2, H - 170, 58); });
        return kit.group(put(phone, -0.28, 0, 0, 0, 0, 0.1), put(envelope(kit, 0.52), 0.32, 0.3, 0.24, 0, 0, -0.14), put(envelope(kit, 0.42), 0.4, -0.12, 0.42, 0, 0, 0.12), put(envelope(kit, 0.32), 0.14, -0.4, 0.5, 0, 0, -0.2));
    },
    'facebook-ads'(kit) {
        const bell = [[0.09, 0], [0.12, 0.02], [0.2, 0.3], [0.34, 0.6], [0.4, 0.68], [0.405, 0.7], [0.36, 0.68], [0.14, 0.24], [0.02, 0.2]].map(([x, y]) => new Vector2(x, y));
        const horn = kit.group(kit.mesh(new LatheGeometry(bell, 56), 'warm'), kit.mesh(new TorusGeometry(0.395, 0.03, 14, 56).rotateX(Math.PI / 2), 'white', 0, 0.69, 0), kit.mesh(new CylinderGeometry(0.135, 0.135, 0.3, 40), 'bottle', 0, -0.13, 0), kit.mesh(new SphereGeometry(0.135, 32, 20), 'bottle', 0, -0.27, 0), put(kit.mesh(box(0.13, 0.36, 0.13, 0.05), 'bottle'), 0.2, -0.08, 0, 0, 0, 1.35));
        horn.children[0].material.side = 2;
        const waves = [0.2, 0.33].map((r) => kit.mesh(new TorusGeometry(r, 0.03, 12, 40, 1.3).rotateZ(-0.65), 'mint', 0.42, 0.26, 0.1));
        return kit.group(put(horn, -0.3, -0.12, 0, 0.15, 0, -1.05), ...waves.map((wave, i) => put(wave, 0.3 + i * 0.03, 0.18, 0.15, 0, 0.3, 0.45)));
    },
    'youtube-ads'(kit) {
        const screen = kit.group(kit.mesh(slab(1.22, 0.8, 0.12, 0.17, 0.045), 'white'), kit.mesh(slab(1.1, 0.68, 0.13, 0.12, 0.03), 'red', 0, 0, 0.012));
        const track = kit.group(kit.mesh(new CapsuleGeometry(0.03, 1.02, 6, 14).rotateZ(Math.PI / 2), 'silver'), kit.mesh(new CapsuleGeometry(0.036, 0.42, 6, 14).rotateZ(Math.PI / 2), 'gold', -0.29, 0, 0.01), kit.mesh(new SphereGeometry(0.075, 24, 18), 'gold', -0.05, 0, 0.03));
        return kit.group(put(screen, 0, 0.12, 0), put(kit.puff('M8 5v14l11-7z', 'white', { size: 0.38, depth: 0.08, bevel: 0.035 }), 0.03, 0.12, 0.16), put(track, 0, -0.46, 0.12));
    },
    seo(kit) {
        const glass = new MeshPhysicalMaterial({ color: '#bff2da', roughness: 0.04, transparent: true, opacity: 0.28, clearcoat: 1 });
        const lens = kit.group(kit.mesh(new TorusGeometry(0.34, 0.055, 20, 64), 'silver'), kit.mesh(new CylinderGeometry(0.33, 0.33, 0.03, 48).rotateX(Math.PI / 2), glass), put(kit.mesh(new CapsuleGeometry(0.075, 0.36, 8, 20), 'bottle'), 0.41, -0.41, 0, 0, 0, Math.PI / 4), put(kit.mesh(new CylinderGeometry(0.05, 0.05, 0.12, 20), 'gold'), 0.27, -0.27, 0, 0, 0, Math.PI / 4));
        const bars = [0.3, 0.5, 0.72, 1].map((h, i) => kit.mesh(box(0.2, h, 0.2, 0.045), ['white', 'white', 'mint', 'gold'][i], -0.48 + i * 0.27, -0.52 + h / 2, -0.15));
        return kit.group(...bars, put(lens, -0.08, 0.02, 0.42));
    },
    'domain-hosting'(kit) {
        const units = [0, 1, 2].map((i) => {
            const unit = kit.group(kit.mesh(box(1.02, 0.27, 0.62, 0.07), ['leather', 'white', 'leather'][i]), ...[0, 1, 2].map((n) => kit.mesh(new SphereGeometry(0.028, 16, 12), n === i ? 'gold' : 'mint', 0.4 - n * 0.09, 0, 0.312)), ...[0, 1].map((n) => put(kit.mesh(new CapsuleGeometry(0.014, 0.28, 4, 10).rotateZ(Math.PI / 2), 'dark'), -0.27, n * 0.07 - 0.035, 0.31)));
            return put(unit, 0, 0.36 - i * 0.31, 0);
        });
        const lock = kit.group(kit.mesh(box(0.36, 0.3, 0.14, 0.06), 'gold'), put(kit.mesh(new TorusGeometry(0.11, 0.032, 14, 36, Math.PI), 'silver'), 0, 0.14, 0), kit.mesh(new SphereGeometry(0.036, 16, 12), 'dark', 0, 0.01, 0.065));
        return kit.group(...units, put(lock, 0.4, -0.38, 0.46));
    },
    support(kit) {
        const teeth = Array.from({ length: 9 }, (_, i) => { const a = (i / 9) * Math.PI * 2; return put(kit.mesh(box(0.17, 0.16, 0.2, 0.04), 'mint'), Math.cos(a) * 0.42, Math.sin(a) * 0.42, 0, 0, 0, a); });
        const gear = kit.group(kit.mesh(new TorusGeometry(0.31, 0.115, 20, 56), 'mint'), ...teeth);
        const wrench = kit.puff('M74 4a26 26 0 0 0-33 33L6 72a12 12 0 0 0 0 17l5 5a12 12 0 0 0 17 0l35-35a26 26 0 0 0 33-33L80 42 63 37 58 20z', 'gold', { size: 1.0, depth: 0.09, bevel: 0.04 });
        return kit.group(put(gear, -0.2, 0.16, -0.12), put(wrench, 0.14, -0.1, 0.24));
    },
};

let set;
export const slugs = Object.keys(models);
export const shoot = async (slug, size = 640) => {
    set ??= (() => {
        const renderer = new WebGLRenderer({ alpha: true, antialias: true, preserveDrawingBuffer: true });
        renderer.setPixelRatio(1);
        renderer.setSize(size * 2, size * 2, false);
        renderer.toneMapping = NeutralToneMapping;
        renderer.shadowMap.enabled = true;
        return { renderer, light: room(renderer) };
    })();
    const { renderer, light } = set;
    const kit = new Kit(renderer, light, false);
    // A photo is looked at longer than a frame of the film, so its edges are rounder.
    const { puff } = kit;
    kit.puff = (d, material, options) => { const mesh = puff.call(kit, d, material, { ...options, round: 14 }); mesh.geometry = toCreasedNormals(mesh.geometry, 0.7); return mesh; };
    const model = models[slug](kit);
    model.rotation.set(0.24, -0.44, 0);
    model.traverse(({ material }) => { if (material?.metalness > 0.5) Object.assign(material, { envMap: light, envMapIntensity: 1.7 }); });
    const scene = new Scene();
    scene.environment = light;
    scene.environmentIntensity = 0.7;
    const lamp = (color, power, x, y, z) => { const one = new DirectionalLight(color, power); one.position.set(x, y, z); scene.add(one); return one; };
    const key = lamp('#fff6e8', 2.3, -2, 3.4, 4);
    key.castShadow = true;
    key.shadow.mapSize.setScalar(2048);
    key.shadow.radius = 6;
    key.shadow.normalBias = 0.02;
    Object.assign(key.shadow.camera, { left: -1.4, right: 1.4, top: 1.4, bottom: -1.4, near: 1, far: 9 });
    lamp('#8ff0c8', 2, 3, 1, -3);
    scene.add(model);
    const camera = new PerspectiveCamera(20, 1, 0.1, 20);
    camera.position.z = 4.35;
    renderer.render(scene, camera);
    const small = new OffscreenCanvas(size, size);
    const context = small.getContext('2d');
    context.imageSmoothingQuality = 'high';
    context.drawImage(renderer.domElement, 0, 0, size, size);
    return small.convertToBlob({ type: 'image/webp', quality: 0.86 });
};
