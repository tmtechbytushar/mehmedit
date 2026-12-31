/* The hero film: a real 3D studio with one camera and one set per service.
   The page keeps the drawn SVG scenes underneath; they are what visitors see when this cannot run. */
import { NoToneMapping, PCFShadowMap, PerspectiveCamera, Scene, Vector2, Vector3, WebGLRenderer } from 'three';
import { Kit } from './kit.js';
import { lens } from './lens.js';
import { clamp, go, mix, path } from './motion.js';
import { sets } from './sets.js';
import { room, studio } from './studio.js';

const LENGTH = 8; // the sets are written on an eight-second clock…
const PACE = 7.8 / 9.8; // …and played over ten, in step with the three progress lines (stage.css)
const TRAVEL = 1.25;
const APART = 9.5;
const WARM = 5; // a camera layer nothing is filmed on; new sets are rehearsed there
const FRAME = 1.5; // every set is composed for this shape and always fits inside it
/* Between the heavy parts of opening, the page gets a moment to answer taps and scrolling. */
const rest = () => new Promise((done) => { setTimeout(done); });
const swing = (x) => x ** 3 * (x * (6 * x - 15) + 10);

/* The camera follows its marks the way a heavy head does: each position is an average over a moment before and after. */
const WEIGHTS = [-3, -2, -1, 0, 1, 2, 3].map((n) => [n * 0.15, Math.exp(-n * n * 0.22)]);
const TOTAL = WEIGHTS.reduce((sum, [, weight]) => sum + weight, 0);
const aim = (set, t) => {
    const mark = [0, 0, 0, 0, 0, 0];
    WEIGHTS.forEach(([shift, weight]) => path(t + shift, set.shots).forEach((value, i) => { mark[i] += (value * weight) / TOTAL; }));
    return mark;
};

/* `record` is the number of pixels per CSS pixel for a recording: always the full lens, and no loop. See record.js. */
export async function open(stage, { clock, playing, record = 0 }) {
    const holder = stage.querySelector('.scenes');
    const names = [...holder.querySelectorAll('[data-scene]')].map((element) => element.dataset.scene);
    const words = JSON.parse(stage.dataset.film);
    if (!names.every((name) => sets[name])) return null;

    const small = !record && matchMedia('(max-width: 48rem), (pointer: coarse)').matches;
    const canvas = document.createElement('canvas');
    // The picture is smoothed inside the lens, so the canvas itself needs no antialiasing.
    const context = canvas.getContext('webgl2', { antialias: false, alpha: false, powerPreference: 'high-performance', failIfMajorPerformanceCaveat: true });
    if (!context || !context.getExtension('EXT_color_buffer_float')) return null;
    const sample = Object.values(words).flat(3).filter((word) => typeof word === 'string').join('');
    await Promise.all(['400', '600', '700', '800', 'semi-expanded 700'].map((style) => document.fonts.load(`${style} 20px Anek`, `${sample}aA1`)));

    const renderer = new WebGLRenderer({ canvas, context });
    renderer.debug.checkShaderErrors = import.meta.env.DEV; // asking for errors makes the graphics card stop and wait
    renderer.toneMapping = NoToneMapping; // the lens does this
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = PCFShadowMap;
    renderer.setClearColor(0, 0);

    const scene = new Scene();
    await rest();
    scene.environment = room(renderer);
    await rest();
    const camera = new PerspectiveCamera(28, FRAME, 0.5, 60);
    camera.layers.enable(1);
    const space = studio(scene, camera, small);
    await rest();
    const glass = lens(renderer, small);
    await rest();
    const kit = new Kit(renderer, scene.environment, small);
    for (const name of ['tee', 'shoe', 'bag']) {
        await rest();
        kit.photo(name);
    }

    /* The first time something is drawn the graphics card has to learn it, which can take a tenth of a second.
       So everything in a new set is drawn once in advance, a few pieces at a time, where nobody sees it. */
    const dock = glass.film.clone();
    dock.setSize(4, 4);
    const probe = camera.clone();
    probe.layers.set(WARM);
    scene.traverse((one) => { if (one.isLight) one.layers.enable(WARM); });
    const rehearse = (group, pieces) => {
        const away = !group.parent;
        if (away) scene.add(group);
        const kept = [];
        const keep = (object, name, value) => { kept.push([object, name, object[name]]); object[name] = value; };
        pieces.forEach((piece) => {
            piece.layers.enable(WARM);
            keep(piece, 'frustumCulled', false);
            for (let one = piece; one; one = one.parent) if (!one.visible) keep(one, 'visible', true);
        });
        renderer.setRenderTarget(dock);
        renderer.shadowMap.autoUpdate = false;
        renderer.render(scene, probe);
        renderer.shadowMap.autoUpdate = true;
        renderer.setRenderTarget(null);
        pieces.forEach((piece) => piece.layers.disable(WARM));
        kept.reverse().forEach(([object, name, value]) => { object[name] = value; });
        if (away) group.removeFromParent();
    };

    /* A set is built in small pieces, one per idle moment, so the scene that is playing never stops for it. */
    const built = new Map();
    const works = new Map();
    const work = (index) => {
        if (!works.has(index)) works.set(index, (function* build() {
            const set = yield* sets[names[index]](kit, words);
            set.group.visible = false;
            yield;
            set.update(LENGTH);
            built.set(index, set);
            return set;
        })());
        return works.get(index);
    };
    const get = (index) => {
        while (!built.has(index)) work(index).next();
        return built.get(index);
    };
    let preparing = 0;
    const ready = new Set();
    let busy = false; // while a set is being built, late frames say nothing about the device
    const prepare = (index) => {
        cancelAnimationFrame(preparing);
        if (ready.has(index)) return;
        let [textures, pieces, compiled] = [null, [], false];
        busy = true;
        const step = () => {
            if (closed) return;
            if (!built.has(index)) work(index).next();
            else if (!textures) {
                const { group } = built.get(index);
                textures = [];
                group.traverse((one) => {
                    if (one.material?.map) textures.push(one.material.map);
                    if (one.geometry) pieces.push(one);
                });
                // Compiled for the film, not for the page: the two need different programs.
                renderer.setRenderTarget(glass.film);
                renderer.compileAsync(group, camera, scene).catch(() => {}).then(() => { compiled = true; });
                renderer.setRenderTarget(null);
            } else if (textures.length) renderer.initTexture(textures.pop());
            else if (pieces.length) { if (compiled) rehearse(built.get(index).group, pieces.splice(0, 3)); }
            else { ready.add(index); busy = false; return; }
            // Light pieces follow each other closely; after a heavy one the film gets time to breathe
            const began = performance.now();
            let wait = 2;
            const pause = (time) => {
                if (wait === 2 && time - began > 22) wait = 9;
                wait -= 1;
                preparing = requestAnimationFrame(wait > 0 ? pause : step);
            };
            preparing = requestAnimationFrame(pause);
        };
        step();
    };

    let current = -1;
    let previous = -1;
    let left = LENGTH; // the moment the previous scene was left at
    let now = LENGTH;
    // On ordinary screens the film is made larger than shown, which gives cleaner edges
    let quality = record || Math.min(small ? devicePixelRatio : Math.max(1.25, devicePixelRatio), small ? 1.5 : 2);
    let life = 0;
    const pointer = new Vector2();
    const lean = new Vector2();
    const from = new Vector3();
    const look = new Vector3();

    const resize = () => {
        const { width, height } = holder.getBoundingClientRect();
        if (!width || !height) return;
        renderer.setPixelRatio(quality);
        renderer.setSize(width, height, false);
        glass.size(canvas.width, canvas.height);
        camera.aspect = width / height;
        const tall = Math.tan((28 * Math.PI) / 360) * Math.max(1, FRAME / camera.aspect);
        camera.fov = (Math.atan(tall) * 360) / Math.PI;
        camera.updateProjectionMatrix();
        space.scale(height * quality);
    };

    const draw = (passed = 0) => {
        if (current < 0) return;
        const t = playing() ? clamp(clock() * PACE, 0, LENGTH) : LENGTH;
        now = t;
        const set = get(current);
        const before = previous >= 0 ? get(previous) : null;
        const travel = before && playing() ? go(t, 0, TRAVEL, swing) : 1;
        const way = current > previous ? 1 : -1;

        // Only what is on stage is part of the scene: hidden sets would still cost time in every frame
        built.forEach((other) => {
            const seen = other === set || (other === before && travel < 1);
            other.group.visible = seen;
            if (!seen) other.group.removeFromParent();
            else if (!other.group.parent) scene.add(other.group);
        });
        set.update(t, life);
        set.group.position.x = way * APART * (1 - travel);
        set.group.rotation.y = -way * 0.5 * (1 - travel);

        const shot = aim(set, t);
        from.set(shot[0], shot[1], shot[2]);
        look.set(shot[3], shot[4], shot[5]);
        if (before && travel < 1) {
            before.group.position.x = -way * APART * travel;
            before.group.rotation.y = way * 0.5 * travel;
            before.update(left, life);
            const end = aim(before, left);
            from.set(...[0, 1, 2].map((i) => mix(end[i], shot[i], travel)));
            look.set(...[3, 4, 5].map((i) => mix(end[i], shot[i], travel)));
        }
        space.light({ before, set, travel, way, life, t });

        lean.lerp(pointer, 1 - Math.exp(-passed * 2.2));
        camera.position.set(from.x + lean.x * 0.55 + Math.sin(life * 0.5) * 0.045, from.y - lean.y * 0.3 + Math.sin(life * 0.37) * 0.035, from.z + Math.sin(life * 0.29) * 0.05);
        camera.lookAt(look);
        const turning = Math.sin(travel * Math.PI) * (travel < 1 ? way : 0);
        camera.rotation.z += turning * 0.02;
        glass.shoot(scene, camera, { rush: turning * 0.045, time: life, sharp: camera.position.distanceTo(look), passed });
    };

    /* The loop runs only while the film can be seen; slow devices get fewer pixels, then a simpler lens, then no reflection, then the drawn scenes. */
    let frame = 0;
    let last = 0;
    let slow = [];
    let closed = false;
    const loop = (now) => {
        frame = requestAnimationFrame(loop);
        const step = last ? now - last : 16;
        last = now;
        if (step < 200) {
            life += step / 1000;
            if (!busy) slow.push(step);
        }
        draw(Math.min(step, 50) / 1000);
        if (slow.length < 70) return;
        const usual = slow.sort((a, b) => a - b)[35];
        // One late frame in eight is already visible as a stutter
        const late = slow[61];
        slow = [];
        if (late < 25) return;
        if (quality > 1) { quality = Math.max(1, quality * 0.75); resize(); }
        else if (glass.rich()) glass.plain();
        else if (space.shiny()) space.matte();
        else if (quality > 0.75) { quality = 0.75; resize(); }
        else if (usual > 48) film.close();
    };
    let visible = true;
    const refresh = () => {
        cancelAnimationFrame(frame);
        frame = last = 0;
        slow = [];
        if (closed || !visible || record) return;
        if (playing()) frame = requestAnimationFrame(loop);
        else draw();
    };

    let later = 0;
    const film = {
        show(index) {
            if (closed || index === current) return;
            previous = current;
            left = now;
            current = index;
            refresh();
            clearTimeout(later);
            later = setTimeout(() => prepare((index + 1) % names.length), 1800);
        },
        refresh,
        /** One picture of a recording: the scene, the one before it (-1 for none) and the seconds since each began. */
        picture(index, before, seconds, alive) {
            [current, previous, left, life] = [index, before, 9.8 * PACE, alive];
            clock = () => seconds;
            draw(1 / 60);
            return canvas;
        },
        close() {
            closed = true;
            cancelAnimationFrame(frame);
            stage.classList.remove('has-film');
            canvas.remove();
            glass.dispose();
            dock.dispose();
            renderer.dispose();
            stage.dispatchEvent(new Event('film:closed'));
        },
    };

    canvas.addEventListener('webglcontextlost', () => film.close());
    if (matchMedia('(hover: hover)').matches) {
        holder.addEventListener('pointermove', (event) => {
            const box = holder.getBoundingClientRect();
            pointer.set(((event.clientX - box.left) / box.width) * 2 - 1, ((event.clientY - box.top) / box.height) * 2 - 1);
        });
        holder.addEventListener('pointerleave', () => pointer.set(0, 0));
    }
    new ResizeObserver(() => { resize(); if (!frame) draw(); }).observe(holder);
    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; refresh(); }).observe(holder);

    while (!built.has(0)) {
        await rest();
        work(0).next();
    }
    await rest();
    get(0).group.visible = true;
    scene.add(get(0).group);
    resize();
    renderer.setRenderTarget(glass.film);
    await renderer.compileAsync(scene, camera).catch(() => {});
    renderer.setRenderTarget(null);
    await rest();
    holder.append(canvas);
    return film;
}
