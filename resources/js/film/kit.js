/* The workshop: materials, devices, cards and props that the scenes are built from. */
import {
    AdditiveBlending, BoxGeometry, CanvasTexture, CapsuleGeometry, CatmullRomCurve3, CircleGeometry, CylinderGeometry, DoubleSide,
    ExtrudeGeometry, Group, InstancedMesh, LinearMipmapLinearFilter, Mesh, MeshBasicMaterial, MeshPhysicalMaterial, MeshStandardMaterial, Object3D,
    PerspectiveCamera, PlaneGeometry, QuadraticBezierCurve3, RepeatWrapping, Scene, ShaderMaterial, Shape, ShapeGeometry, SphereGeometry,
    SRGBColorSpace, TorusGeometry, TubeGeometry, Vector3, WebGLRenderTarget, Color, DirectionalLight,
} from 'three';
import { SVGLoader } from 'three/addons/loaders/SVGLoader.js';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { C, Pen } from './pen.js';
import { clamp, dice } from './motion.js';

const roundedShape = (w, h, r) => {
    const [x, y] = [w / 2, h / 2];
    r = Math.min(r, x, y);
    const shape = new Shape();
    shape.moveTo(-x + r, -y);
    shape.lineTo(x - r, -y); shape.absarc(x - r, -y + r, r, -Math.PI / 2, 0);
    shape.lineTo(x, y - r); shape.absarc(x - r, y - r, r, 0, Math.PI / 2);
    shape.lineTo(-x + r, y); shape.absarc(-x + r, y - r, r, Math.PI / 2, Math.PI);
    shape.lineTo(-x, -y + r); shape.absarc(-x + r, -y + r, r, Math.PI, Math.PI * 1.5);
    return shape;
};

/** A slab with softly rounded edges, centred on its own middle. */
export const slab = (w, h, d, r, bevel = Math.min(d * 0.35, 0.03)) => {
    const geometry = new ExtrudeGeometry(roundedShape(w - bevel * 2, h - bevel * 2, Math.max(r - bevel, 0.001)), {
        depth: d - bevel * 2, bevelEnabled: true, bevelSize: bevel, bevelThickness: bevel, bevelSegments: 3, curveSegments: 10,
    });
    return geometry.translate(0, 0, -d / 2 + bevel);
};

const face = (w, h, r) => {
    const geometry = new ShapeGeometry(roundedShape(w, h, r), 10);
    const { position, uv } = geometry.attributes;
    for (let i = 0; i < uv.count; i += 1) uv.setXY(i, position.getX(i) / w + 0.5, position.getY(i) / h + 0.5);
    return geometry;
};

export class Kit {
    constructor(renderer, environment, small) {
        this.renderer = renderer;
        this.environment = environment;
        this.sharp = small ? 1.25 : 2;
        const metal = (color, roughness, metalness = 1) => new MeshStandardMaterial({ color, roughness, metalness });
        this.paint = {
            white: metal('#f8faf9', 0.42, 0), dark: metal('#070b09', 0.22, 0.4), frame: metal('#aab3ae', 0.24), silver: metal('#d5dbd8', 0.3),
            gold: metal('#ffbd58', 0.22, 0.85), mint: metal('#8fdcb9', 0.45, 0), warm: metal('#e2a354', 0.6, 0), bottle: metal('#0f5a42', 0.5, 0),
            deep: metal('#0a3a2a', 0.6, 0), stair: metal('#1a4a3a', 0.36, 0.1), red: metal('#d9604d', 0.5, 0), leather: metal('#1d7a5a', 0.48, 0), wall: metal('#e6efe9', 0.8, 0),
        };
        /* The small things that tell materials apart: metal is milled in one direction and has a thin coat of light,
           card stock has a satin finish, black glass has a hard one. */
        if (!small) {
            const physical = (name, extra) => {
                const { color, roughness, metalness } = this.paint[name];
                this.paint[name] = new MeshPhysicalMaterial({ color, roughness, metalness, ...extra });
            };
            physical('silver', { anisotropy: 0.2, roughnessMap: this.grain(), roughness: 0.36, color: new Color('#c3cac6') });
            physical('frame', { clearcoat: 0.3, clearcoatRoughness: 0.2 });
            physical('gold', { clearcoat: 0.5, clearcoatRoughness: 0.12 });
            physical('dark', { clearcoat: 0.8, clearcoatRoughness: 0.06 });
            physical('white', { clearcoat: 0.22, clearcoatRoughness: 0.35 });
            physical('leather', { sheen: 0.5, sheenRoughness: 0.5, sheenColor: new Color('#7fd8b4') });
            ['mint', 'warm', 'bottle', 'red'].forEach((name) => physical(name, { clearcoat: 0.35, clearcoatRoughness: 0.28 }));
        }
        this.photos = {};
    }

    /** Fine speckle for blasted metal. */
    grain() {
        const roll = dice(23);
        const { canvas, pen } = this.canvas(256, 256, 1);
        const image = pen.c.createImageData(256, 256);
        for (let i = 0; i < image.data.length; i += 4) image.data.set([0, 205 + roll() * 50, 255, 255], i);
        pen.c.putImageData(image, 0, 0);
        const texture = new CanvasTexture(canvas);
        texture.wrapS = texture.wrapT = RepeatWrapping;
        texture.repeat.set(1.5, 1.5);
        return texture;
    }

    mesh(geometry, material, x = 0, y = 0, z = 0) {
        const mesh = new Mesh(geometry, typeof material === 'string' ? this.paint[material] : material);
        mesh.position.set(x, y, z);
        mesh.castShadow = mesh.receiveShadow = true;
        return mesh;
    }

    group(...parts) {
        const group = new Group();
        if (parts.length) group.add(...parts);
        return group;
    }

    canvas(w, h, sharp = this.sharp) {
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(w * sharp);
        canvas.height = Math.round(h * sharp);
        // Drawn in memory: handing a picture from one graphics context to another makes both of them wait.
        const context = canvas.getContext('2d', { willReadFrequently: true });
        context.scale(sharp, sharp);
        return { canvas, pen: new Pen(context) };
    }

    /** A face that can be drawn on. It is only redrawn when the key changes. */
    screen(w, h, r, { px = 200, glow = 0.55, sharp, clear = false, glossy = false } = {}) {
        const [W, H] = [w * px, h * px];
        const { canvas, pen } = this.canvas(W, H, sharp);
        const texture = new CanvasTexture(canvas);
        texture.colorSpace = SRGBColorSpace;
        texture.anisotropy = 8;
        texture.minFilter = LinearMipmapLinearFilter;
        const material = clear
            ? new MeshBasicMaterial({ map: texture, transparent: true, alphaTest: 0.04, toneMapped: false }) // it leaves its depth, so the lens can focus on it
            : new (glossy ? MeshPhysicalMaterial : MeshStandardMaterial)({ map: texture, emissiveMap: texture, emissive: '#fff', emissiveIntensity: glow, color: new Color().setScalar(Math.max(0.12, 0.86 - glow)), roughness: 0.45, envMap: this.environment, envMapIntensity: 0.3 });
        // A pane of real glass over the picture
        if (glossy) Object.assign(material, { clearcoat: 0.4, clearcoatRoughness: 0.03, specularIntensity: 0.3 });
        const mesh = new Mesh(face(w, h, r), material);
        mesh.receiveShadow = !clear;
        let current;
        mesh.draw = (key, picture) => {
            if (key === current) return;
            current = key;
            pen.c.clearRect(0, 0, W, H);
            picture(pen, W, H);
            texture.needsUpdate = true;
        };
        /* The part of a big screen that moves. The same picture is drawn, but only this window of it is sent to the graphics card. */
        mesh.window = (x, y, width, height) => {
            const pane = this.screen((width / W) * w, (height / H) * h, 0, { px, glow, sharp, clear, glossy });
            pane.position.set(((x + width / 2) / W - 0.5) * w, (0.5 - (y + height / 2) / H) * h, 0.002);
            const { draw } = pane;
            pane.draw = (key, picture) => draw(key, (part) => {
                part.c.save();
                part.c.translate(-x, -y);
                picture(part, W, H);
                part.c.restore();
            });
            mesh.add(pane);
            return pane;
        };
        return mesh;
    }

    /** Finished pictures that push each other aside. The graphics card does the sliding; nothing is redrawn. */
    slides(screen, canvases, { up = false, still = 0 } = {}) {
        const { material } = screen;
        const pictures = canvases.map((canvas) => {
            const texture = new CanvasTexture(canvas);
            Object.assign(texture, { colorSpace: SRGBColorSpace, anisotropy: 8, minFilter: LinearMipmapLinearFilter });
            this.renderer.initTexture(texture);
            return texture;
        });
        const uniforms = { before: { value: pictures[0] }, after: { value: pictures[0] }, push: { value: 1 } };
        material.onBeforeCompile = (shader) => {
            Object.assign(shader.uniforms, uniforms);
            const body = up
                ? `float down = 1. - at.y - ${still.toFixed(4)}; float edge = (1. - push) * ${(1 - still).toFixed(4)};
                    vec4 old = texture2D(before, vec2(at.x, at.y - push * .2)); vec4 fresh = texture2D(after, vec2(at.x, at.y + (down < 0. ? 0. : edge)));
                    return down < 0. || down >= edge ? fresh : old;`
                : `float edge = 1. - push;
                    vec4 old = texture2D(before, vec2(at.x + push * .28, at.y)); old.rgb *= 1. - push * .5;
                    vec4 fresh = texture2D(after, vec2(at.x - edge, at.y));
                    return at.x >= edge ? fresh : old * (1. - .35 * smoothstep(edge - .12, edge, at.x));`;
            shader.fragmentShader = `uniform sampler2D before, after; uniform float push; vec4 slide(vec2 at) { ${body} }\n${shader.fragmentShader}`
                .replace('#include <map_fragment>', 'vec4 shown = slide(vMapUv); diffuseColor *= shown;')
                .replace('#include <emissivemap_fragment>', 'totalEmissiveRadiance *= shown.rgb;');
        };
        material.customProgramCacheKey = () => `slides${up}${still}`;
        return (index, k) => {
            uniforms.after.value = pictures[index];
            uniforms.before.value = pictures[Math.max(0, index - 1)];
            uniforms.push.value = k;
        };
    }

    /** A card with real thickness. */
    card(w, h, { r = 0.12, d = 0.09, body = 'white', ...options } = {}) {
        const group = this.group(this.mesh(slab(w, h, d, r), body));
        const front = this.screen(w - 0.02, h - 0.02, r - 0.01, options);
        front.position.z = d / 2 + 0.002;
        group.add(front);
        group.draw = front.draw;
        group.front = front;
        return group;
    }

    /** Flat lettering that floats in space. */
    label(text, size, { color = C.white, weight = 700, wide = false, px = 200 } = {}) {
        const w = this.canvas(1, 1).pen.width(text, size * px, weight, wide) / px + size * 0.3;
        const mesh = this.screen(w, size * 1.7, 0, { px, clear: true });
        mesh.draw('text', (pen, W, H) => pen.text(text, W / 2, H * 0.68, size * px, { weight, fill: color, align: 'center', wide }));
        mesh.span = w;
        return mesh;
    }

    phone(w = 1.95, { h = w * 2.05, glow = 0.62 } = {}) {
        const r = w * 0.155;
        const phone = this.group(
            this.mesh(slab(w, h, 0.2, r, 0.045), 'frame'),
            this.mesh(slab(w - 0.05, h - 0.05, 0.2, r - 0.025, 0.02), 'dark', 0, 0, 0.012),
            this.mesh(new BoxGeometry(0.03, h * 0.09, 0.07), 'frame', w / 2 + 0.005, h * 0.17, 0),
            this.mesh(new BoxGeometry(0.03, h * 0.06, 0.07), 'frame', -w / 2 - 0.005, h * 0.24, 0),
            this.mesh(new BoxGeometry(0.03, h * 0.06, 0.07), 'frame', -w / 2 - 0.005, h * 0.16, 0),
        );
        const px = 390 / (w - 0.14);
        const front = this.screen(w - 0.14, h - 0.14, r - 0.06, { px, glow, glossy: true });
        front.position.z = 0.115;
        phone.add(front);
        phone.front = front;
        phone.px = px;
        // The status bar is the same on every phone.
        phone.draw = (key, picture) => front.draw(key, (pen, W, H) => {
            picture(pen, W, H);
            pen.box(W / 2 - 52, 13, 104, 29, 15, '#0b120f');
        });
        return phone;
    }

    laptop(w = 4.7, h = 3) {
        const depth = h * 1.02;
        const base = this.mesh(new RoundedBoxGeometry(w, 0.13, depth, 4, 0.06), 'silver', 0, 0.075, 0);
        const keys = this.screen(w - 0.5, depth * 0.5, 0.06, { px: 120, glow: 0 });
        keys.rotation.x = -Math.PI / 2;
        keys.position.set(0, 0.143, -depth * 0.17);
        keys.draw('keys', (pen, W, H) => {
            pen.box(0, 0, W, H, 8, '#1a2622');
            for (let row = 0; row < 5; row += 1) for (let i = 0; i < 14; i += 1) pen.box(9 + (i * (W - 14)) / 14, 9 + (row * (H - 14)) / 5, (W - 14) / 14 - 7, (H - 14) / 5 - 7, 5, '#33443d');
        });
        const pad = this.mesh(new BoxGeometry(w * 0.3, 0.004, depth * 0.27), new MeshStandardMaterial({ color: '#b3c0ba', roughness: 0.42, metalness: 0.9 }), 0, 0.142, depth * 0.31);
        const lid = this.group(this.mesh(slab(w, h, 0.09, 0.14, 0.03), 'silver', 0, h / 2, 0), this.mesh(slab(w - 0.05, h - 0.05, 0.03, 0.12, 0.01), 'dark', 0, h / 2, 0.038));
        const front = this.screen(w - 0.2, h - 0.2, 0.05, { px: 1040 / (w - 0.2), glow: 0.66, sharp: this.sharp * 0.85, glossy: true });
        front.position.set(0, h / 2, 0.056);
        lid.add(front);
        lid.position.set(0, 0.13, -depth / 2 + 0.05);
        const laptop = this.group(base, keys, pad, lid);
        return Object.assign(laptop, { lid, front, draw: front.draw });
    }

    /** Puffed-up shapes cut from an SVG outline. */
    puff(d, material, { size = 1, depth = 0.16, bevel = 0.05, round = 5 } = {}) {
        const paths = new SVGLoader().parse(`<svg xmlns="http://www.w3.org/2000/svg"><path d="${d}"/></svg>`).paths;
        const shapes = paths.flatMap((path) => path.toShapes());
        const probe = new ShapeGeometry(shapes);
        probe.computeBoundingBox();
        const span = probe.boundingBox.getSize(new Vector3());
        const scale = size / Math.max(span.x, span.y);
        const geometry = new ExtrudeGeometry(shapes, {
            depth: depth / scale, bevelEnabled: true, bevelSize: bevel / scale, bevelOffset: -bevel / scale, bevelThickness: bevel / scale, bevelSegments: round, curveSegments: round * 2 + 2,
        });
        geometry.rotateX(Math.PI).scale(scale, scale, scale).center();
        return this.mesh(geometry, material);
    }

    glow(size, color, strength = 0.6) {
        this.halo ??= (() => {
            const { canvas, pen } = this.canvas(128, 128, 1);
            const light = pen.c.createRadialGradient(64, 64, 0, 64, 64, 64);
            [[0, 1], [0.25, 0.5], [0.55, 0.13], [1, 0]].forEach(([at, a]) => light.addColorStop(at, `rgb(255 255 255 / ${a})`));
            pen.c.fillStyle = light;
            pen.c.fillRect(0, 0, 128, 128);
            return new CanvasTexture(canvas);
        })();
        const mesh = new Mesh(new PlaneGeometry(size, size), new MeshBasicMaterial({ map: this.halo, color, transparent: true, opacity: strength, blending: AdditiveBlending, depthWrite: false, toneMapped: false }));
        mesh.layers.set(1);
        return mesh;
    }

    /** A streak of light that runs along a curve; `head` goes from 0 to 1.4. */
    trail(from, to, lift, radius = 0.016, color = '#8fdcb9') {
        const middle = from.clone().lerp(to, 0.45).add(lift);
        const curve = new QuadraticBezierCurve3(from, middle, to);
        const material = new ShaderMaterial({
            uniforms: { head: { value: 0 }, tint: { value: new Color(color) } },
            vertexShader: 'varying float along; void main() { along = uv.x; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.); }',
            fragmentShader: 'varying float along; uniform float head; uniform vec3 tint; void main() { float d = head - along; float a = step(0., d) * pow(max(0., 1. - d / .42), 2.); gl_FragColor = vec4(tint * a * 2.6, a); }',
            transparent: true, depthWrite: false, blending: AdditiveBlending,
        });
        const mesh = new Mesh(new TubeGeometry(curve, 40, radius, 5), material);
        mesh.layers.set(1);
        return Object.assign(mesh, { curve, run: (head) => { material.uniforms.head.value = head; mesh.visible = head > 0 && head < 1.42; } });
    }

    /** A cone of light from above that fades out at its edges and towards the ground. */
    beam(radius, height, color) {
        const material = new ShaderMaterial({
            uniforms: { power: { value: 0 }, tint: { value: new Color(color) } },
            vertexShader: 'varying vec3 n, v; varying float up; void main() { up = uv.y; vec4 p = modelViewMatrix * vec4(position, 1.); n = normalMatrix * normal; v = -p.xyz; gl_Position = projectionMatrix * p; }',
            fragmentShader: 'varying vec3 n, v; varying float up; uniform float power; uniform vec3 tint; void main() { float edge = pow(abs(dot(normalize(n), normalize(v))), 2.4); gl_FragColor = vec4(tint * edge * smoothstep(0., .5, up) * power, 1.); }',
            transparent: true, depthWrite: false, side: DoubleSide, blending: AdditiveBlending,
        });
        const mesh = new Mesh(new CylinderGeometry(radius * 0.18, radius, height, 48, 1, true), material);
        mesh.layers.set(1);
        return Object.assign(mesh, { power: (k) => { material.uniforms.power.value = k; mesh.visible = k > 0; } });
    }

    /** A few flakes of paper thrown up once. */
    burst(count = 46, seed = 7) {
        const roll = dice(seed);
        const mesh = new InstancedMesh(new PlaneGeometry(0.075, 0.11), new MeshStandardMaterial({ roughness: 0.4, side: DoubleSide }), count);
        const flakes = Array.from({ length: count }, (_, i) => {
            mesh.setColorAt(i, new Color([C.mint, C.warm, C.white, '#3fae86'][i % 4]));
            const angle = roll() * Math.PI * 2;
            return { x: Math.cos(angle) * (0.6 + roll() * 1.5), y: 2.4 + roll() * 2.4, z: Math.sin(angle) * 0.3 - 0.35, spin: 3 + roll() * 7, turn: roll() * 6 };
        });
        const one = new Object3D();
        mesh.frustumCulled = false;
        mesh.at = (x) => {
            mesh.visible = x > 0 && x < 2.6;
            if (!mesh.visible) return;
            const drag = (1 - Math.exp(-1.9 * x)) / 1.9;
            flakes.forEach((flake, i) => {
                one.position.set(flake.x * drag * 1.6, flake.y * drag * 1.3 - 0.62 * x * x, flake.z * drag * 1.4);
                one.rotation.set(flake.turn + flake.spin * x, flake.turn + flake.spin * 0.7 * x, flake.turn);
                one.scale.setScalar(clamp((2.6 - x) * 1.6));
                one.updateMatrix();
                mesh.setMatrixAt(i, one.matrix);
            });
            mesh.instanceMatrix.needsUpdate = true;
        };
        return mesh;
    }

    /* Props */

    tee(size = 1, color = 'warm') {
        const tee = this.puff('M34 10 12 20 2 46l17 7 6-9v48q25 5 50 0V44l6 9 17-7-10-26-22-10c-6 12-26 12-32 0z', color, { size, depth: size * 0.09, bevel: size * 0.05 });
        const collar = new CatmullRomCurve3([[-0.17, 0.42], [-0.12, 0.325], [0, 0.285], [0.12, 0.325], [0.17, 0.42]].map(([x, y]) => new Vector3(x * size, y * size, size * 0.092)));
        const badge = this.mesh(new CylinderGeometry(size * 0.05, size * 0.05, size * 0.02, 24), 'mint', size * 0.13, size * 0.15, size * 0.1);
        badge.rotation.x = Math.PI / 2;
        return this.group(tee, this.mesh(new TubeGeometry(collar, 24, size * 0.018, 8), 'white'), badge);
    }

    shoe(size = 1) {
        const s = size / 170;
        const upper = this.puff('M8 44C30 48 46 34 54 10q18-6 36 0c6 24 24 34 54 40 16 3 22 12 22 26H8z', 'warm', { size: size * 0.96, depth: size * 0.16, bevel: size * 0.07 });
        upper.position.y = 8 * s;
        const sole = this.mesh(new RoundedBoxGeometry(size * 1.02, size * 0.1, size * 0.33, 4, size * 0.05), 'white', 0, -27 * s, 0);
        const laces = [[-6, 24, 0.5], [6, 13, 0.62], [19, 3, 0.74]].map(([x, y, turn]) => {
            const lace = this.mesh(new CapsuleGeometry(size * 0.014, size * 0.27, 4, 8), 'white', x * s, (y + 11) * s, 0);
            lace.rotation.set(Math.PI / 2, 0, 0);
            lace.rotation.order = 'ZXY';
            lace.rotation.z = -turn * 0.2;
            return lace;
        });
        return this.group(upper, sole, ...laces);
    }

    bag(size = 1) {
        const body = this.puff('M16 34h68q4 0 5 4l6 50q0 5-5 5H10q-5 0-5-5l6-50q1-4 5-4z', 'leather', { size: size * 0.82, depth: size * 0.2, bevel: size * 0.06 });
        body.position.y = -size * 0.14;
        const handle = this.mesh(new TorusGeometry(size * 0.18, size * 0.026, 10, 28, Math.PI), 'gold', 0, size * 0.1, 0);
        handle.scale.y = 1.35;
        const clasp = this.mesh(new RoundedBoxGeometry(size * 0.12, size * 0.09, size * 0.04, 3, size * 0.015), 'gold', 0, size * 0.03, size * 0.16);
        return this.group(body, handle, clasp);
    }

    chair(size = 1) {
        const s = size;
        const chair = this.group(
            this.mesh(new RoundedBoxGeometry(s * 0.46, s * 0.5, s * 0.09, 5, s * 0.045), 'leather', 0, s * 0.27, -s * 0.2),
            this.mesh(new RoundedBoxGeometry(s * 0.52, s * 0.1, s * 0.48, 5, s * 0.045), 'leather', 0, -s * 0.05, 0.02 * s),
            this.mesh(new CylinderGeometry(s * 0.026, s * 0.026, s * 0.26, 12), 'silver', 0, -s * 0.22, 0),
        );
        [-1, 1].forEach((side) => chair.add(this.mesh(new RoundedBoxGeometry(s * 0.06, s * 0.04, s * 0.32, 3, s * 0.02), 'dark', side * s * 0.29, s * 0.12, 0), this.mesh(new CylinderGeometry(s * 0.014, s * 0.014, s * 0.17, 8), 'silver', side * s * 0.29, s * 0.03, 0)));
        for (let i = 0; i < 5; i += 1) {
            const leg = this.group(this.mesh(new RoundedBoxGeometry(s * 0.27, s * 0.035, s * 0.05, 2, s * 0.012), 'silver', s * 0.13, 0, 0), this.mesh(new SphereGeometry(s * 0.034, 12, 10), 'dark', s * 0.26, -s * 0.035, 0));
            leg.position.y = -s * 0.36;
            leg.rotation.y = (i / 5) * Math.PI * 2 + 0.3;
            chair.add(leg);
        }
        return chair;
    }

    coin(size = 1) {
        const rim = this.mesh(new CylinderGeometry(size / 2, size / 2, size * 0.12, 48), 'gold');
        rim.rotation.x = Math.PI / 2;
        const edge = [1, -1].map((side) => this.mesh(new TorusGeometry(size * 0.43, size * 0.035, 10, 48), 'gold', 0, 0, side * size * 0.06));
        const marks = [1, -1].map((side) => {
            const mark = this.label('৳', size * 0.56, { color: '#6d4312', weight: 800 });
            mark.position.z = side * size * 0.064;
            if (side < 0) mark.rotation.y = Math.PI;
            return mark;
        });
        return this.group(rim, ...edge, ...marks);
    }

    /** Product photos for the screens are taken here, in this studio, from the same models. */
    photo(name) {
        return (this.photos[name] ??= this.shoot({ tee: () => this.tee(), shoe: () => this.shoe(), bag: () => this.bag(), chair: () => this.chair() }[name]()));
    }

    shoot(model, size = 320) {
        const { renderer } = this;
        const scene = new Scene();
        const key = new DirectionalLight('#fff', 2.6);
        key.position.set(-2, 3, 4);
        model.rotation.set(0.12, -0.42, 0);
        scene.add(model, key);
        scene.environment = this.environment;
        const camera = new PerspectiveCamera(20, 1, 0.1, 20);
        camera.position.z = 3.7;
        const target = new WebGLRenderTarget(size, size, { samples: 4 });
        const pixels = new Uint8Array(size * size * 4);
        const before = renderer.getRenderTarget();
        renderer.setRenderTarget(target);
        renderer.setClearColor(0, 0);
        renderer.clear();
        renderer.render(scene, camera);
        renderer.readRenderTargetPixels(target, 0, 0, size, size, pixels);
        renderer.setRenderTarget(before);
        target.dispose();
        const { canvas, pen } = this.canvas(size, size, 1);
        const image = pen.c.createImageData(size, size);
        for (let i = 0; i < pixels.length; i += 4) {
            const from = (size - 1 - Math.floor(i / 4 / size)) * size * 4 + (i % (size * 4));
            const alpha = pixels[from + 3] / 255 || 1;
            for (let n = 0; n < 3; n += 1) image.data[i + n] = 255 * clamp((pixels[from + n] / 255 / alpha)) ** (1 / 2.2);
            image.data[i + 3] = pixels[from + 3];
        }
        pen.c.putImageData(image, 0, 0);
        return canvas;
    }
}

export const disc = (r) => new CircleGeometry(r, 40);
