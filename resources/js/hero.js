/* Hero: one scene per service, then the partners. Caption, drawing, steps and dots are layers that move together.
   The 3D film replaces the drawings as soon as it is ready; without it the drawings play on their own. */
export function hero(stage, still) {
    const layers = [...stage.querySelectorAll('[data-layer]')].map((layer) => [...layer.children]);
    const dots = [...stage.querySelectorAll('.stage-bar li button')];
    const steps = stage.querySelector('.steps');
    let current = 0;
    let film = null;
    let clock = null;

    const show = (index) => {
        layers.flat().forEach((element) => element.classList.remove('play'));
        void stage.offsetWidth; // restart the animations when the same scene is chosen again
        layers.forEach((layer) => layer.forEach((element, i) => ['is-on', 'play'].forEach((name) => element.classList.toggle(name, i === index))));
        dots.forEach((dot, i) => (i === index ? dot.setAttribute('aria-current', 'true') : dot.removeAttribute('aria-current')));
        current = index;
        clock = null;
        if (film) film.show(index);
        // The drawings were timed for eight seconds; the scene lasts ten.
        else stage.querySelector('.scene.play')?.getAnimations({ subtree: true }).forEach((move) => { move.playbackRate = 0.8; });
    };
    stage.addEventListener('film:closed', () => { film = null; show(current); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));

    // The last step's progress line is the clock: film, drawings and steps all pause together.
    const isClock = (name, element) => name === 'fill' && element.matches('.play li:last-child');
    const time = () => {
        clock ??= steps.getAnimations({ subtree: true }).find(({ animationName, effect }) => isClock(animationName, effect.target));
        return (clock?.currentTime ?? 0) / 1000;
    };
    steps.addEventListener('animationend', (event) => {
        if (!isClock(event.animationName, event.target)) return;
        setTimeout(() => { if (!still() && event.target.closest('.play')) show((current + 1) % dots.length); }, 200);
    });
    new IntersectionObserver(([entry]) => stage.classList.toggle('is-waiting', !entry.isIntersecting)).observe(stage);

    if (still() || navigator.connection?.saveData ) {
        show(0);
        return;
    }

    // Hold the curtain briefly so the film can open the page; on a slow line the drawings start instead.
    stage.classList.add('is-loading');
    const start = () => {
        if (!stage.classList.contains('is-loading')) return;
        stage.classList.remove('is-loading');
        show(current);
    };
    const patience = setTimeout(start, 3500);
    // Phones play a recording of the film; everything else draws it live.
    const recorded = stage.dataset.reel && matchMedia('(max-width: 48rem), (pointer: coarse)').matches;
    (recorded ? import('./film/reel.js') : import('./film/index.js'))
        .then(({ open }) => open(stage, { clock: time, playing: () => !still() }))
        .then((ready) => {
            if (!ready) return;
            film = ready;
            clearTimeout(patience);
            stage.classList.add('has-film');
            stage.classList.remove('is-loading');
            show(current);
            new MutationObserver(() => { clock = null; film?.refresh(); }).observe(document.documentElement, { attributeFilter: ['data-motion'] });
        })
        .catch((error) => { if (import.meta.env.DEV) console.error(error); })
        .finally(start);
}
