/* The hero film on phones: a recording of the 3D film (record.js), one short video per scene. A phone plays it on its
   video chip, so it keeps its pace and shows every effect of the big screen. Same interface as index.js.
   A scene starts only when all of it has arrived, so the film never stops halfway; a line too slow for that gets the drawings. */
const END = 9.75;
const PATIENCE = 8000;

export async function open(stage, { clock, playing }) {
    const holder = stage.querySelector('.scenes');
    const files = JSON.parse(stage.dataset.reel);
    const names = [...holder.querySelectorAll('[data-scene]')].map((element) => element.dataset.scene);
    if (!names.every((name) => files[name])) return null;

    // Two screens: one plays while the other gets the next scene ready
    let [front, back] = [0, 1].map(() => {
        const video = document.createElement('video');
        Object.assign(video, { muted: true, playsInline: true, preload: 'auto', tabIndex: -1, disableRemotePlayback: true });
        video.setAttribute('muted', '');
        return video;
    });
    const empty = (video) => { if (video.src) URL.revokeObjectURL(video.src); };

    let closed = false;
    let visible = true;
    let current = -1;
    let later = 0;
    let coming = null; // the scene on its way to the back screen

    const load = (index) => {
        if (back.scene === index) return Promise.resolve();
        if (coming?.index === index) return coming.arrived;
        coming?.stop();
        const control = new AbortController();
        const arrived = fetch(files[names[index]], { signal: control.signal }).then(async (answer) => {
            if (!answer.ok) throw new Error(`${answer.status}`);
            const file = await answer.blob();
            if (closed || control.signal.aborted) throw new DOMException('Another scene was chosen', 'AbortError');
            empty(back);
            back.src = URL.createObjectURL(file);
            back.scene = index;
        }).finally(() => { if (coming?.arrived === arrived) coming = null; });
        arrived.catch(() => {});
        coming = { index, arrived, stop: () => control.abort() };
        return arrived;
    };
    const patience = () => new Promise((_, fail) => { setTimeout(fail, PATIENCE, new Error('slow')); });
    const painted = (video) => new Promise((done) => {
        video.requestVideoFrameCallback?.(() => done());
        setTimeout(done, 200);
    });
    // Only a phone that refuses to play (battery saver) or cannot read the file ends the film; a pause or a newer scene does not
    const start = (video) => video.play().catch((error) => {
        if (['NotAllowedError', 'NotSupportedError'].includes(error.name)) reel.close();
    });
    /** While the picture is on its way, the captions and steps wait for it. */
    const hold = (on) => stage.classList.toggle('is-buffering', on);

    const reel = {
        async show(index) {
            if (closed || index === current) return;
            const follows = index === current + 1; // its recording begins with the picture the last one ended on
            current = index;
            clearTimeout(later);
            hold(true);
            if (front.scene !== index) {
                front.pause();
                try { await Promise.race([load(index), patience()]); } catch {
                    if (index === current) reel.close();
                    return;
                }
                if (closed || index !== current) return;
            }
            const next = front.scene === index ? front : back;
            if (playing()) {
                if (next.currentTime) next.currentTime = 0;
                await start(next);
            } else {
                await new Promise((done) => { next.addEventListener('seeked', done, { once: true }); next.currentTime = END; });
            }
            await painted(next);
            if (closed || index !== current) return;
            if (next === back) {
                [front, back] = [back, front];
                front.classList.toggle('is-cut', follows);
                front.classList.add('is-front');
                back.classList.remove('is-front');
                back.pause();
            }
            hold(false);
            if (!visible) front.pause();
            later = setTimeout(() => load((index + 1) % names.length).catch(() => {}), 1000);
        },
        /** After a pause: go on where the steps are. */
        refresh() {
            if (closed || front.scene !== current) return;
            if (!playing()) { front.pause(); front.currentTime = END; return; }
            if (!visible || document.hidden) { front.pause(); return; }
            const now = clock();
            if (Math.abs(front.currentTime - now) > 0.25) front.currentTime = Math.min(now, END);
            start(front);
        },
        close() {
            if (closed) return;
            hold(false);
            closed = true;
            clearTimeout(later);
            coming?.stop();
            [front, back].forEach((video) => { video.pause(); empty(video); video.remove(); });
            stage.classList.remove('has-film');
            stage.dispatchEvent(new Event('film:closed'));
        },
    };

    try {
        await Promise.race([load(0), patience()]);
        [front, back] = [back, front];
        front.classList.add('is-front');
        holder.append(back, front);
        await front.play();
        front.pause();
    } catch {
        closed = true;
        coming?.stop();
        [front, back].forEach((video) => { empty(video); video.remove(); });
        return null;
    }

    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; reel.refresh(); }).observe(holder);
    document.addEventListener('visibilitychange', () => reel.refresh());
    return reel;
}
