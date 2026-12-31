/* Makes the recording of the hero film that phones play: public/film/<locale>/<scene>.mp4.
   Needed again after a change to the film or to the words in `site.stage` (a test notices the words).

   1. node resources/js/film/record.mjs            (needs ffmpeg; keeps waiting for pictures)
   2. Open the home page, "/" and then "/en", in a browser with a graphics card, the content security policy
      switched off (DevTools protocol: Page.setBypassCSP) and reduced motion emulated, and run there:
      const { record } = await import('http://127.0.0.1:8099/record.js');
      await record(document.querySelector('[data-stage]'), { to: 'http://127.0.0.1:8099/' + document.documentElement.lang, size: [900, 720] });
      `only: ['seo']` makes a single scene. */
import { spawn } from 'node:child_process';
import { mkdir, rename, writeFile } from 'node:fs/promises';
import { createServer } from 'node:http';
import { build } from 'vite';

const [W, H, FPS, PORT] = [900, 720, 60, 8099];
const bundle = await build({ configFile: false, logLevel: 'error', build: { write: false, lib: { entry: 'resources/js/film/record.js', formats: ['es'], fileName: 'record' } } });
const code = [bundle].flat()[0].output[0].code;
const running = new Map();

const start = async (locale, scene) => {
    await mkdir(`public/film/${locale}`, { recursive: true });
    const file = `public/film/${locale}/${scene}.mp4`;
    const process = spawn('ffmpeg', ['-y', '-loglevel', 'error', '-f', 'rawvideo', '-pix_fmt', 'rgba', '-s', `${W}x${H}`, '-r', String(FPS), '-i', '-',
        '-vf', 'scale=out_color_matrix=bt709:out_range=tv,format=yuv420p', '-colorspace', 'bt709', '-color_primaries', 'bt709', '-color_trc', 'bt709',
        '-c:v', 'libx264', '-preset', 'slow', '-profile:v', 'high', '-crf', '24', '-maxrate', '2200k', '-bufsize', '4400k', '-g', '120', '-movflags', '+faststart', '-f', 'mp4', `${file}.part`,
    ], { stdio: ['pipe', 'inherit', 'inherit'] });
    const finished = new Promise((done, fail) => process.on('close', (status) => (status ? fail(new Error(`ffmpeg ${status}`)) : done())));
    return { process, finished, file };
};

createServer(async (request, response) => {
    const headers = { 'Access-Control-Allow-Origin': '*', 'Access-Control-Allow-Private-Network': 'true' };
    try {
        const [, first, scene, end] = request.url.split('/');
        if (request.method === 'OPTIONS') { response.writeHead(204, headers).end(); return; }
        if (first === 'record.js') { response.writeHead(200, { ...headers, 'Content-Type': 'text/javascript' }).end(code); return; }
        if (!/^(bn|en)$/.test(first) || !/^[a-z-]+$/.test(scene)) { response.writeHead(404, headers).end(); return; }
        const key = `${first}/${scene}`;
        if (scene === 'words') {
            const parts = await request.toArray();
            await mkdir(`public/film/${first}`, { recursive: true });
            await writeFile(`public/film/${first}/words.json`, Buffer.concat(parts));
        } else if (end) {
            const { process, finished, file } = running.get(key);
            process.stdin.end();
            await finished;
            await rename(`${file}.part`, file);
            running.delete(key);
            console.log(file);
        } else {
            if (!running.has(key)) running.set(key, await start(first, scene));
            const { stdin } = running.get(key).process;
            for await (const part of request) if (!stdin.write(part)) await new Promise((go) => stdin.once('drain', go));
        }
        response.writeHead(200, headers).end('ok');
    } catch (error) {
        console.error(error);
        response.writeHead(500, headers).end(String(error));
    }
}).listen(PORT, '127.0.0.1', () => console.log(`Waiting for pictures on http://127.0.0.1:${PORT}`));
