/* The room every scene is filmed in: a fluted wall, a polished floor, softboxes for the reflections and a little dust. */
import {
    AdditiveBlending, BackSide, BoxGeometry, BufferAttribute, BufferGeometry, Color, DirectionalLight, Mesh, MeshBasicMaterial,
    PlaneGeometry, PMREMGenerator, Points, Scene, ShaderChunk, ShaderMaterial, ShadowMaterial,
} from 'three';
import { Reflector } from 'three/addons/objects/Reflector.js';
import { dice, mix } from './motion.js';

/* A large lamp throws a soft shadow. Three takes five samples of it, which is not enough for one this soft. */
const SOFT = 14;
ShaderChunk.shadowmap_pars_fragment = ShaderChunk.shadowmap_pars_fragment.replace(
    /shadow = \(\s*texture\( shadowMap, vec3\( shadowCoord\.xy \+ vogelDiskSample\( 0, 5, phi \)[\s\S]*?\) \* 0\.2;/,
    `shadow = 0.; for ( int i = 0; i < ${SOFT}; i ++ ) shadow += texture( shadowMap, vec3( shadowCoord.xy + vogelDiskSample( i, ${SOFT}, phi ) * radius, shadowCoord.z ) ); shadow /= ${SOFT}.;`,
);

// A glint may be bright, but not so bright that one sample of it turns a smooth edge into steps.
ShaderChunk.opaque_fragment += '\n#ifdef STANDARD\ngl_FragColor.rgb = min(gl_FragColor.rgb, vec3(2.4));\n#endif';

const DAY = ['#2fae80', '#e0a04a'];

/** What the metal and glass reflect: a dark room with softboxes. */
export const room = (renderer) => {
    const scene = new Scene();
    scene.add(new Mesh(new BoxGeometry(20, 12, 20), new MeshBasicMaterial({ color: '#56625c', side: BackSide })));
    const lamp = (color, power, w, h, x, y, z) => {
        const mesh = new Mesh(new PlaneGeometry(w, h), new MeshBasicMaterial({ color: new Color(color).multiplyScalar(power), side: 2 }));
        mesh.position.set(x, y, z);
        mesh.lookAt(0, 0, 0);
        scene.add(mesh);
    };
    lamp('#ffffff', 11, 10, 3.4, 0, 5.6, 2);
    lamp('#f5fffb', 12, 1.8, 8, -8, 1.5, 4);
    lamp('#a5ecd0', 8, 1.4, 8, 8.5, 1, -1);
    lamp('#ffd9a0', 7, 3, 1.2, 6, 3.5, 7);
    lamp('#ffffff', 2.4, 9, 0.8, 0, -0.6, 9.5);
    lamp('#e9fff5', 0.95, 15, 3.6, 0, 3.6, -9); // the sheen on flat metal
    const generator = new PMREMGenerator(renderer);
    const { texture } = generator.fromScene(scene, 0.03);
    generator.dispose();
    return texture;
};

/* Light thrown on wall and floor. All colours are linear; the lens turns them into what the screen shows. */
const LIGHT = `
    uniform vec3 one, two; uniform float time, night, shift;
    float pool(float x, float at, float wide) { float d = (x - at) / wide; return exp(-d * d); }
    float lampA() { return -4.6 + sin(time * .21) * .7 - shift * 3.; }
    float lampB() { return 6.4 + sin(time * .17 + 2.) * .8 - shift * 4.; }`;

const wall = (light) => {
    const mesh = new Mesh(new PlaneGeometry(80, 30), new ShaderMaterial({
        uniforms: light,
        vertexShader: 'varying vec3 at; void main() { at = (modelMatrix * vec4(position, 1.)).xyz; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.); }',
        fragmentShader: `varying vec3 at; ${LIGHT}
            vec3 lit(vec3 colour, float from, float wide, vec3 normal) {
                vec3 to = normalize(vec3(from - at.x, 11. - at.y, 4.2));
                float fall = exp(-max(0., 8.5 - at.y) * .17) * smoothstep(17., 6., at.y);
                return colour * pool(at.x, from, wide * (1.6 - at.y * .07)) * fall * max(0., dot(to, normal));
            }
            void main() {
                float rib = fract(at.x / .46) * 2. - 1.;
                float soft = fwidth(at.x) * 3.;
                vec3 normal = normalize(vec3(rib * .92, 0., sqrt(max(.04, 1. - rib * rib * .84))));
                float groove = 1. - .5 * smoothstep(.78 - soft, 1., abs(rib));
                vec3 c = vec3(.0016, .0085, .0064) + vec3(.001, .006, .0045) * smoothstep(0., 7., at.y);
                c += (lit(one, lampA(), 4.2, normal) * mix(.46, .2, night) + lit(two, lampB(), 2.6, normal) * mix(.2, .1, night)) * groove;
                c *= .72 + .28 * groove;
                c += (one * pool(at.x, lampA() * .5, 8.) + two * .5 * pool(at.x, lampB(), 6.)) * exp(-at.y * 2.4) * mix(.17, .08, night);
                gl_FragColor = vec4(c, 1.);
                #include <colorspace_fragment>
            }`,
    }));
    mesh.position.set(0, 15, -9.5);
    mesh.renderOrder = -10;
    return mesh;
};

const floor = (light, size) => {
    const mesh = new Reflector(new PlaneGeometry(80, 40), {
        textureWidth: size, textureHeight: Math.round(size / 1.5), clipBias: 0.002, multisample: size > 400 ? 4 : 0,
        shader: {
            name: 'Polish',
            uniforms: { color: { value: null }, tDiffuse: { value: null }, textureMatrix: { value: null }, one: { value: null }, two: { value: null }, time: { value: 0 }, night: { value: 0 }, shift: { value: 0 }, pulse: { value: 0 }, mirror: { value: 1 } },
            vertexShader: 'uniform mat4 textureMatrix; varying vec4 at; varying vec3 place; void main() { at = textureMatrix * vec4(position, 1.); place = (modelMatrix * vec4(position, 1.)).xyz; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.); }',
            fragmentShader: `uniform sampler2D tDiffuse; uniform float pulse, mirror; varying vec4 at; varying vec3 place; ${LIGHT}
                float lot(vec2 p) { return fract(sin(dot(p, vec2(41.3, 289.1))) * 4758.5453); }
                float noise(vec2 p) { vec2 i = floor(p), f = fract(p); f = f * f * (3. - 2. * f); return mix(mix(lot(i), lot(i + vec2(1., 0.)), f.x), mix(lot(i + vec2(0., 1.)), lot(i + 1.), f.x), f.y); }
                void main() {
                    vec3 seen = vec3(0.);
                    if (mirror > 0.) {
                        vec2 uv = at.xy / at.w; float total = 0., spread = 1.25 - .45 * smoothstep(-3., 4., place.z);
                        for (int x = -2; x <= 2; x++) for (int y = -3; y <= 3; y++) {
                            float w = exp(-float(x * x) * .3 - float(y * y) * .16);
                            seen += min(texture2D(tDiffuse, uv + vec2(float(x) * .0034, float(y) * .0062) * spread).rgb, vec3(1.6)) * w; total += w;
                        }
                        seen /= total;
                    }
                    vec3 eye = normalize(cameraPosition - place);
                    float glance = .16 + .5 * pow(1. - max(0., eye.y), 3.);
                    vec3 c = vec3(.0016, .0075, .0056);
                    // Stone is never one even colour
                    float vein = noise(place.xz * .9) * .6 + noise(place.xz * 2.7 + 7.) * .4;
                    c *= .7 + vein * .8; glance *= .86 + vein * .28;
                    float depth = exp(-pow((place.z + 1.) / 6., 2.));
                    c += (one * pool(place.x, -1.2, 5.5) * .085 + two * pool(place.x, 5.5, 4.) * .04) * depth * mix(1., .5, night);
                    c += seen * glance;
                    float r = length((place.xz - vec2(0., -.3)) * vec2(.76, 1.));
                    float line = exp(-pow((r - 4.7) / max(.018, fwidth(r) * .8), 2.));
                    float turn = fract(atan(place.z + .3, place.x * .76) / 6.2832 + time * .03);
                    c += mix(one, vec3(1.), .35) * line * (.18 + 1.6 * pow(turn, 6.) + pulse * 1.4);
                    c += one * exp(-abs(r - 4.7) * 2.4) * (.03 + pulse * .1);
                    gl_FragColor = vec4(c, 1.);
                    #include <colorspace_fragment>
                }`,
        },
    });
    // Share the light with the wall
    Object.assign(mesh.material.uniforms, light);
    mesh.rotation.x = -Math.PI / 2;
    mesh.renderOrder = -5;
    mesh.layers.set(1);
    return mesh;
};

const dust = (count) => {
    const roll = dice(11);
    const geometry = new BufferGeometry();
    geometry.setAttribute('position', new BufferAttribute(new Float32Array(Array.from({ length: count }, () => [(roll() - 0.5) * 17, roll() * 6.5, roll() * 11 - 5]).flat()), 3));
    geometry.setAttribute('seed', new BufferAttribute(new Float32Array(Array.from({ length: count }, roll)), 1));
    const points = new Points(geometry, new ShaderMaterial({
        uniforms: { time: { value: 0 }, scale: { value: 1 } },
        vertexShader: `attribute float seed; uniform float time, scale; varying float a;
            void main() {
                vec3 p = position;
                p.x += sin(time * .22 + seed * 40.) * .5; p.y = mod(p.y + time * (.05 + seed * .09), 6.5); p.z += cos(time * .17 + seed * 30.) * .4;
                vec4 view = modelViewMatrix * vec4(p, 1.);
                float far = abs(-view.z - 10.) / 7.;
                a = (.05 + .3 * seed * seed) * (.55 + .45 * sin(time * (.6 + seed) + seed * 50.)) / (1. + far * far * 9.);
                gl_PointSize = scale * (1.1 + seed * 1.5 + far * far * 13.) * 9. / -view.z;
                gl_Position = projectionMatrix * view;
            }`,
        fragmentShader: 'varying float a; void main() { float d = length(gl_PointCoord - .5) * 2.; gl_FragColor = vec4(vec3(.72, .94, .82), a * smoothstep(1., .35, d)); }',
        transparent: true, depthWrite: false, blending: AdditiveBlending,
    }));
    points.layers.set(1);
    points.frustumCulled = false;
    return points;
};

export const studio = (scene, camera, small) => {
    const light = { one: { value: new Color(DAY[0]) }, two: { value: new Color(DAY[1]) }, time: { value: 0 }, night: { value: 0 }, shift: { value: 0 } };
    const key = new DirectionalLight('#fff6e8', 2.4);
    key.position.set(-4.5, 8.5, 7.5);
    key.castShadow = true;
    key.shadow.mapSize.setScalar(small ? 1024 : 2048);
    Object.assign(key.shadow.camera, { left: -8, right: 8, top: 8, bottom: -5, near: 1, far: 26 });
    key.shadow.radius = small ? 6 : 15;
    key.shadow.bias = -0.0012;
    key.shadow.normalBias = 0.04;
    const rim = new DirectionalLight('#8ff0c8', 2.6);
    rim.position.set(6, 4.5, -6);
    const kick = new DirectionalLight('#ffd6a0', 1.1);
    kick.position.set(-7, 2.5, -4);
    const shade = new Mesh(new PlaneGeometry(60, 40), new ShadowMaterial({ opacity: 0.5, color: '#000805' }));
    shade.rotation.x = -Math.PI / 2;
    shade.position.y = 0.002;
    shade.receiveShadow = true;
    shade.layers.set(1);
    shade.renderOrder = -4;
    const [back, ground, air] = [wall(light), floor(light, small ? 384 : 720), dust(small ? 30 : 70)];
    ground.getReflectionCamera(camera).layers.set(0);
    scene.add(back, ground, shade, air, key, rim, kick);

    const [a, b, rimmed] = [new Color(), new Color(), new Color()];
    const [day, moon] = [new Color('#fff6e8'), new Color('#b8dcff')];
    const mirror = ground.onBeforeRender;
    return {
        /** Blend from one set's mood to the next as the camera travels between them. */
        light({ before, set, travel, way, life, t }) {
            const [from, to] = [before?.mood ?? DAY, set.mood ?? DAY];
            light.one.value.copy(a.set(from[0]).lerp(b.set(to[0]), travel));
            light.two.value.copy(a.set(from[1]).lerp(b.set(to[1]), travel));
            const night = mix((before ?? set).night ?? 0, set.night ?? 0, travel);
            light.night.value = night;
            light.time.value = life;
            light.shift.value = Math.sin(travel * Math.PI) * way;
            ground.material.uniforms.pulse.value = Math.exp(-(((t - 1) / 0.5) ** 2));
            key.intensity = mix(2.4, 1.25, night);
            key.color.copy(day).lerp(moon, night * 0.7);
            rim.color.copy(light.one.value).lerp(rimmed.set('#e8fff6'), 0.45);
            scene.environmentIntensity = mix(0.64, 0.44, night);
            air.material.uniforms.time.value = life;
        },
        scale(pixels) { air.material.uniforms.scale.value = pixels / 520; },
        /** For slow devices: the floor stays, its reflection goes. */
        matte() {
            ground.onBeforeRender = () => {};
            ground.material.uniforms.mirror.value = 0;
        },
        shiny: () => ground.onBeforeRender === mirror,
    };
};

