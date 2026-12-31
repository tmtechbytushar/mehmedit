/* The lens: corners gather shade, what is out of focus goes soft, fast moves blur, highlights bloom,
   and the picture gets its final colour. */
import { DepthTexture, HalfFloatType, Matrix4, ShaderMaterial, UnsignedIntType, Vector2, WebGLRenderTarget } from 'three';
import { FullScreenQuad } from 'three/addons/postprocessing/Pass.js';

const pass = (uniforms, fragmentShader) => new FullScreenQuad(new ShaderMaterial({
    uniforms: Object.fromEntries(Object.entries(uniforms).map(([name, value]) => [name, { value }])),
    vertexShader: 'varying vec2 at; void main() { at = uv; gl_Position = vec4(position.xy, 1., 1.); }',
    fragmentShader, depthTest: false, depthWrite: false, toneMapped: false,
}));

const GRAIN = 'float grain(vec2 p) { return fract(52.9829189 * fract(dot(p, vec2(.06711056, .00583715)))); }';
/** Distance from the camera, in metres of the set. */
const DEPTH = `uniform highp sampler2D depth; uniform vec2 range;
    float far(vec2 p) { return range.x * range.y / (range.y - textureLod(depth, p, 0.).r * (range.y - range.x)); }`;

export const lens = (renderer, small) => {
    const target = (samples = 0, depthBuffer = samples > 0) => new WebGLRenderTarget(1, 1, { type: HalfFloatType, samples, depthBuffer });
    const film = target(small ? 2 : 4);
    const near = [target(), target()];
    const wide = [target(), target()];
    const shade = [target(), target()];
    const [focal, soft] = [target(), target()];
    // Phones keep the simple lens: their batteries and memory are better spent on an even pace.
    let rich = !small;
    if (rich) film.depthTexture = new DepthTexture(1, 1, UnsignedIntType);

    /* Ambient occlusion: how much of the room each point can see */
    const corners = pass({ depth: film.depthTexture, range: new Vector2(), slope: new Vector2(), pixel: new Vector2() }, `varying vec2 at; uniform vec2 slope, pixel; ${DEPTH} ${GRAIN}
        vec3 place(vec2 p) { float d = far(p); return vec3((p * 2. - 1.) * slope * d, -d); }
        void main() {
            vec3 p = place(at);
            if (-p.z > 21.) { gl_FragColor = vec4(1., -p.z, 0., 1.); return; }
            vec3 r = place(at + vec2(pixel.x, 0.)) - p, l = p - place(at - vec2(pixel.x, 0.));
            vec3 u = place(at + vec2(0., pixel.y)) - p, d = p - place(at - vec2(0., pixel.y));
            vec3 normal = normalize(cross(abs(r.z) < abs(l.z) ? r : l, abs(u.z) < abs(d.z) ? u : d));
            float turn = grain(gl_FragCoord.xy) * 6.2832, reach = .62, sum = 0.;
            for (int i = 0; i < 11; i++) {
                float k = (float(i) + .5) / 11.;
                float a = turn + float(i) * 2.39996;
                vec3 v = place(at + vec2(cos(a), sin(a)) * k * reach * .5 / (slope * -p.z)) - p;
                float vv = dot(v, v);
                float f = max(0., reach * reach - vv);
                sum += f * f * f * max(0., (dot(v, normal) - .012 - .0016 * -p.z) / (vv + .004));
            }
            float open = max(0., 1. - sum * 1.5 / (pow(reach, 6.) * 11.) * reach);
            gl_FragColor = vec4(open, -p.z, 0., 1.);
        }`);
    const calm = pass({ from: null, step: new Vector2() }, `varying vec2 at; uniform sampler2D from; uniform vec2 step;
        void main() {
            vec2 mid = textureLod(from, at, 0.).rg; float sum = mid.r, all = 1.;
            for (int i = -3; i <= 3; i++) {
                if (i == 0) continue;
                vec2 one = textureLod(from, at + step * float(i), 0.).rg;
                float w = exp(-float(i * i) * .12) * max(0., 1. - abs(one.g - mid.g) * 5.);
                sum += one.r * w; all += w;
            }
            gl_FragColor = vec4(sum / all, mid.g, 0., 1.);
        }`);

    /* Depth of field, in two steps. First: how far out of focus is each point (below zero: nearer than what is sharp)?
       A pixel on the outline of something nearer counts as sharp, or its colour would sprinkle over the wall behind. */
    const measure = pass({ from: film.texture, depth: film.depthTexture, range: new Vector2(), sharp: 10, pixel: new Vector2() }, `varying vec2 at; uniform sampler2D from; uniform float sharp; uniform vec2 pixel; ${DEPTH}
        float loose(float d) { return d > sharp ? smoothstep(2., 10.5, d - sharp) * .85 : -smoothstep(2.6, 5., sharp - d); }
        void main() {
            float here = far(at), own = loose(here);
            for (int x = -1; x <= 1; x++) for (int y = -1; y <= 1; y++) {
                float d = far(at + vec2(x, y) * pixel * 1.3);
                if (d < here - .3 && own > 0.) own = min(own, max(0., loose(d)));
            }
            gl_FragColor = vec4(min(textureLod(from, at, 0.).rgb, vec3(5.)), own);
        }`);
    // Then every point takes its colour from as wide a circle as it is out of focus
    const focus = pass({ from: focal.texture, ratio: 1.5 }, `varying vec2 at; uniform sampler2D from; uniform float ratio; ${GRAIN}
        void main() {
            vec4 mid = textureLod(from, at, 0.);
            float own = abs(mid.a), all = 1., most = own;
            vec3 sum = mid.rgb;
            float turn = grain(gl_FragCoord.xy) * 6.2832;
            for (int i = 0; i < 18; i++) {
                float k = sqrt((float(i) + .5) / 18.), a = turn + float(i) * 2.39996;
                vec4 one = textureLod(from, at + vec2(cos(a) / ratio, sin(a)) * k * .0105, 0.);
                float other = abs(one.a), front = step(one.a, -.001);
                float w = smoothstep(k - .25, k + .05, max(min(own, other), other * front)) * step(.05, other);
                sum += one.rgb * w; all += w;
                most = max(most, other * w * front * .8);
            }
            gl_FragColor = vec4(sum / all, most);
        }`);

    const bright = pass({ from: null, step: new Vector2() }, `varying vec2 at; uniform sampler2D from; uniform vec2 step;
        void main() {
            vec3 c = vec3(0.);
            for (int x = -1; x <= 1; x += 2) for (int y = -1; y <= 1; y += 2) c += min(textureLod(from, at + vec2(x, y) * step, 0.).rgb, vec3(6.));
            c *= .25;
            float top = max(c.r, max(c.g, c.b));
            gl_FragColor = vec4(c * smoothstep(1.08, 1.9, top), 1.);
        }`);
    const blur = pass({ from: null, step: new Vector2() }, `varying vec2 at; uniform sampler2D from; uniform vec2 step;
        void main() {
            vec3 c = textureLod(from, at, 0.).rgb * .227;
            c += (textureLod(from, at + step * 1.385, 0.).rgb + textureLod(from, at - step * 1.385, 0.).rgb) * .316;
            c += (textureLod(from, at + step * 3.231, 0.).rgb + textureLod(from, at - step * 3.231, 0.).rgb) * .0705;
            gl_FragColor = vec4(c, 1.);
        }`);
    const develop = (full) => pass({
        from: film.texture, near: near[0].texture, wide: wide[0].texture, rush: 0, time: 0, ratio: 1.5,
        ...(full && { shade: shade[0].texture, soft: soft.texture, depth: film.depthTexture, range: new Vector2(), back: new Matrix4(), shutter: 0 }),
    }, `${full ? '#define FULL' : ''}
        varying vec2 at;
        uniform sampler2D from, near, wide; uniform float rush, time, ratio; ${GRAIN}
        #ifdef FULL
            uniform sampler2D shade, soft; uniform mat4 back; uniform float shutter; ${DEPTH}
            vec3 develop(vec2 p, float loose) {
                vec3 c = textureLod(from, p, 0.).rgb;
                vec4 blurred = textureLod(soft, p, 0.);
                c = mix(c, blurred.rgb, smoothstep(.06, .4, blurred.a) * loose);
                // Lamps and lit screens fill their own corners
                float open = mix(textureLod(shade, p, 0.).r, 1., smoothstep(.7, 1.6, max(c.r, max(c.g, c.b))) * .7);
                return c * mix(vec3(.03, .085, .07) * 1.6 + open * .75, vec3(1.), open);
            }
            vec3 seen(vec2 p) { return develop(p, 1.); }
            // The smoothed outline of a thing belongs to the thing, not to the soft wall behind it
            float inside(vec2 p) {
                vec2 dot1 = vec2(dFdx(p.x), dFdy(p.y));
                float here = far(p), close = here;
                for (int x = -1; x <= 1; x++) for (int y = -1; y <= 1; y++) close = min(close, far(p + vec2(x, y) * dot1));
                return 1. - smoothstep(.3, .6, here - close);
            }
        #else
            vec3 seen(vec2 p) { return textureLod(from, p, 0.).rgb; }
        #endif
        void main() {
            vec2 smear = vec2(rush, 0.);
            vec2 out2 = at - .5;
            #ifdef FULL
                // Where this point was when the shutter opened
                if (shutter > 0.) {
                    vec4 was = back * vec4(at * 2. - 1., textureLod(depth, at, 0.).r * 2. - 1., 1.);
                    vec2 path = (at - (was.xy / was.w * .5 + .5)) * shutter;
                    float run = length(path);
                    smear += path * min(1., .03 / max(run, 1e-5)) * smoothstep(.0008, .0024, run);
                }
            #endif
            #ifdef FULL
                vec3 c = develop(at, inside(at));
                // A lone spark on a metal edge is noise, not light
                vec3 round = max(max(textureLod(from, at + vec2(dFdx(at.x), 0.), 0.).rgb, textureLod(from, at - vec2(dFdx(at.x), 0.), 0.).rgb), max(textureLod(from, at + vec2(0., dFdy(at.y)), 0.).rgb, textureLod(from, at - vec2(0., dFdy(at.y)), 0.).rgb));
                c = min(c, round * 1.05 + .04);
            #else
                vec3 c = seen(at);
            #endif
            if (dot(smear, smear) > 6e-7) {
                float lead = grain(gl_FragCoord.xy) - .5;
                float all = 1.;
                #ifdef FULL
                    float here = far(at);
                #endif
                for (int i = 1; i <= 14; i++) {
                    vec2 p = at + (float(i) + lead - 7.5) / 14. * smear;
                    float w = 1.;
                    #ifdef FULL
                        // Between scenes everything streaks; otherwise a still wall does not pick up what stands before it
                        w = max(step(here - .4, far(p)), smoothstep(.002, .012, abs(rush)));
                    #endif
                    c += seen(p) * w; all += w;
                }
                c /= all;
            }
            #ifdef FULL
                // Real glass bends red and blue a hair apart towards the edge
                vec2 split = out2 * dot(out2, out2) * .0042;
                c.r += textureLod(from, at + split, 0.).r - textureLod(from, at, 0.).r;
                c.b += textureLod(from, at - split, 0.).b - textureLod(from, at, 0.).b;
                c = max(c, 0.);
            #endif
            c += textureLod(near, at, 0.).rgb * .32 + textureLod(wide, at, 0.).rgb * vec3(.46, .42, .39);
            // Whites roll off softly and keep their hue
            float top = max(c.r, max(c.g, c.b));
            if (top > .8) { float held = .8 + .2 * (1. - exp((.8 - top) / .2)); c = mix(vec3(held), c * held / top, exp((.8 - top) * .35)); }
            c = linearToOutputTexel(vec4(c, 1.)).rgb;
            float grey = dot(c, vec3(.3, .59, .11));
            c = mix(vec3(grey), c, 1.05);
            c = mix(c, c * c * (3. - 2. * c), .3);
            vec2 p = out2 * vec2(min(ratio, 1.6) / 1.5, 1.);
            c *= 1. - smoothstep(.32, .95, length(p)) * .5;
            float speck = fract(sin(dot(gl_FragCoord.xy + fract(time) * 61., vec2(12.9898, 78.233))) * 43758.5453) - .5;
            c += speck * mix(.02, .009, grey);
            gl_FragColor = vec4(c, 1.);
        }`);
    const simple = develop(false);
    const full = rich ? develop(true) : null;

    const run = (quad, from, to, x, y) => {
        quad.material.uniforms.from.value = from.texture;
        quad.material.uniforms.step.value.set(x / from.width, y / from.height);
        renderer.setRenderTarget(to);
        quad.render(renderer);
    };
    const [now, back] = [new Matrix4(), new Matrix4()];
    let was = null;
    return {
        size(w, h) {
            film.setSize(w, h);
            const part = (targets, n) => targets.forEach((one) => one.setSize(Math.ceil(w / n), Math.ceil(h / n)));
            part(near, 4);
            part(wide, 12);
            part([...shade, focal, soft], rich ? 2 : 64);
            [simple, full].forEach((quad) => { if (quad) quad.material.uniforms.ratio.value = w / h; });
            focus.material.uniforms.ratio.value = w / h;
        },
        /** `sharp` is the distance the lens is focused on, `passed` the seconds since the last picture. */
        shoot(scene, camera, { rush, time, sharp, passed }) {
            renderer.setRenderTarget(film);
            renderer.render(scene, camera);
            const grade = rich ? full : simple;
            const { uniforms } = grade.material;
            if (rich) {
                [corners, measure, full].forEach((quad) => quad.material.uniforms.range.value.set(camera.near, camera.far));
                const tall = Math.tan((camera.fov * Math.PI) / 360);
                corners.material.uniforms.slope.value.set(tall * camera.aspect, tall);
                corners.material.uniforms.pixel.value.set(1 / shade[0].width, 1 / shade[0].height);
                renderer.setRenderTarget(shade[0]);
                corners.render(renderer);
                run(calm, shade[0], shade[1], 1, 0);
                run(calm, shade[1], shade[0], 0, 1);
                measure.material.uniforms.sharp.value = sharp;
                measure.material.uniforms.pixel.value.set(1 / soft.width, 1 / soft.height);
                renderer.setRenderTarget(focal);
                measure.render(renderer);
                renderer.setRenderTarget(soft);
                focus.render(renderer);
                now.multiplyMatrices(camera.projectionMatrix, camera.matrixWorldInverse);
                uniforms.back.value.multiplyMatrices(was ?? now, back.copy(now).invert());
                // Half a turn of a 60 Hz shutter, whatever the pace of the screen
                uniforms.shutter.value = was && passed > 0 ? Math.min(1, 0.0085 / passed) : 0;
                was = (was ?? new Matrix4()).copy(now);
            }
            run(bright, film, near[0], 1, 1);
            run(blur, near[0], near[1], 1.2, 0);
            run(blur, near[1], near[0], 0, 1.2);
            run(blur, near[0], wide[0], 1.5, 0);
            for (let i = 0; i < 2; i += 1) {
                run(blur, wide[0], wide[1], 1.3, 0);
                run(blur, wide[1], wide[0], 0, 1.3);
            }
            renderer.setRenderTarget(null);
            uniforms.rush.value = rush;
            uniforms.time.value = time;
            grade.render(renderer);
        },
        film,
        /** For slow devices: no soft corners, no focus. */
        plain() { rich = false; },
        rich: () => rich,
        dispose: () => [film, ...near, ...wide, ...shade, focal, soft].forEach((one) => one.dispose()),
    };
};
