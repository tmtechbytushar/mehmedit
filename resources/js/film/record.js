/* Phones do not run the 3D film: they play a recording of it (reel.js), made with every effect of the big screen.
   No page loads this file. `node resources/js/film/record.mjs` says how to make a new recording. */
import { open } from './index.js';

const FPS = 60;
const SECONDS = 10;

export async function record(stage, { to, size: [w, h], only = null, supersample = 1.5 }) {
    const holder = stage.querySelector('.scenes');
    Object.assign(holder.style, { position: 'fixed', inset: '0 auto auto 0', width: `${w}px`, height: `${h}px`, maxHeight: 'none', margin: 0, zIndex: 99 });
    const film = await open(stage, { clock: () => 0, playing: () => true, record: supersample });
    const names = [...holder.querySelectorAll('[data-scene]')].map((element) => element.dataset.scene);
    const paper = new OffscreenCanvas(w, h).getContext('2d', { willReadFrequently: true });
    paper.imageSmoothingQuality = 'high';
    const report = { done: 0, of: names.length, failed: null };
    window.recording = report;
    for (const [index, name] of names.entries()) {
        if (!only || only.includes(name)) {
            // The first scene opens the film; every other one arrives from the scene before it
            const batch = [];
            for (let n = 0; n < FPS * SECONDS; n += 1) {
                paper.drawImage(film.picture(index, index - 1, n / FPS, index * SECONDS + n / FPS), 0, 0, w, h);
                batch.push(paper.getImageData(0, 0, w, h).data);
                if (batch.length === 12 || n === FPS * SECONDS - 1) {
                    const answer = await fetch(`${to}/${name}`, { method: 'POST', body: new Blob(batch.splice(0)) });
                    if (!answer.ok) throw new Error(await answer.text());
                }
                report.frame = n;
            }
            await fetch(`${to}/${name}/end`, { method: 'POST' });
        }
        report.done += 1;
    }
    await fetch(`${to}/words`, { method: 'POST', body: stage.dataset.film });
    film.close();
    report.finished = true;
}
