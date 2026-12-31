import { hero } from './hero.js';

const root = document.documentElement;
const $$ = (selector, from = document) => [...from.querySelectorAll(selector)];
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const still = () => reduced.matches || root.dataset.motion === 'off';
const wait = (ms) => new Promise((done) => setTimeout(done, still() ? 0 : ms));
const save = (key, value) => { try { localStorage.setItem(key, value); } catch { /* private mode */ } };

/* Bangla letters join into clusters, so text is only ever cut between graphemes, never inside one. */
const segmenter = 'Segmenter' in Intl ? new Intl.Segmenter(document.documentElement.lang, { granularity: 'grapheme' }) : null;
const graphemes = (text) => (segmenter ? [...segmenter.segment(text)].map((s) => s.segment) : text.split(/(?<=\s)/));

const whenSeen = (element, run, threshold = 0.45) => {
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        observer.disconnect();
        run(element);
    }, { threshold });
    observer.observe(element);
};

/* Header: theme and dialogs */
$$('[data-theme-toggle]').forEach((button) => button.addEventListener('click', async () => {
    const swap = () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        save('theme', root.dataset.theme);
    };
    if (still() || !document.startViewTransition) { swap(); return; }
    // The new theme opens as a circle from the button.
    const box = button.getBoundingClientRect();
    const [x, y] = [box.left + box.width / 2, box.top + box.height / 2];
    const reach = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
    root.classList.add('is-theming');
    const change = document.startViewTransition(swap);
    change.ready.then(() => root.animate(
        { clipPath: [`circle(0 at ${x}px ${y}px)`, `circle(${reach}px at ${x}px ${y}px)`] },
        { duration: 750, easing: 'cubic-bezier(.65, 0, .15, 1)', pseudoElement: '::view-transition-new(root)' },
    )).catch(() => {});
    change.finished.finally(() => root.classList.remove('is-theming'));
}));

/* Light and tilt follow the pointer; the CSS decides what to do with the numbers */
if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
    $$('.button').forEach((button) => ['pointerenter', 'pointerleave'].forEach((name) => button.addEventListener(name, (event) => {
        const box = button.getBoundingClientRect();
        button.style.setProperty('--px', `${event.clientX - box.left}px`);
        button.style.setProperty('--py', `${event.clientY - box.top}px`);
    })));
    $$('.demo, .closing').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const box = card.getBoundingClientRect();
            const [x, y] = [event.clientX - box.left, event.clientY - box.top];
            card.style.setProperty('--px', `${x}px`);
            card.style.setProperty('--py', `${y}px`);
            if (still()) return;
            card.classList.add('is-near');
            // What stands on the card leans towards the pointer a little further than the card itself.
            card.style.setProperty('--mx', (x / box.width - 0.5).toFixed(3));
            card.style.setProperty('--my', (y / box.height - 0.5).toFixed(3));
            // Wide cards turn less, so their edges travel about as far as those of small ones.
            card.style.setProperty('--rx', `${((0.5 - y / box.height) * 1400) / Math.max(box.height, 420)}deg`);
            card.style.setProperty('--ry', `${((x / box.width - 0.5) * 2200) / Math.max(box.width, 480)}deg`);
        });
        card.addEventListener('pointerleave', () => {
            card.classList.remove('is-near');
            ['--rx', '--ry', '--mx', '--my'].forEach((name) => card.style.removeProperty(name));
        });
    });
}

$$('[data-open]').forEach((opener) => opener.addEventListener('click', (event) => {
    event.preventDefault();
    const dialog = document.getElementById(opener.dataset.open);
    dialog.showModal();
    dialog.querySelector('input[type=search]')?.focus();
}));
$$('dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close());
    // In a search box the first Escape would only clear the text.
    dialog.addEventListener('keydown', (event) => event.key === 'Escape' && dialog.close());
});

/* Live search */
$$('[data-live-search]').forEach((form) => {
    const results = form.querySelector('[data-results]');
    let timer;
    let request;
    form.elements.q.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            request?.abort();
            request = new AbortController();
            const url = `${form.action}?${new URLSearchParams({ q: form.elements.q.value })}`;
            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: request.signal });
                if (response.ok) results.innerHTML = await response.text();
            } catch { /* a newer search replaced this one, or the network dropped: Enter still works */ }
        }, 220);
    });
});

$$('[data-stage]').forEach((stage) => hero(stage, still));

/* Over the dark hero the header is part of the same room; below it, part of the page */
$$('.hero').forEach((section) => new IntersectionObserver(
    ([entry]) => document.querySelector('.site-header').classList.toggle('is-over', entry.isIntersecting),
    { rootMargin: `-${document.querySelector('.site-header').offsetHeight}px 0px 0px` },
).observe(section));

$$('[data-motion-toggle]').forEach((button) => {
    const label = () => button.setAttribute('aria-label', root.dataset.motion === 'off' ? button.dataset.play : button.dataset.pause);
    label();
    button.addEventListener('click', () => {
        root.dataset.motion = root.dataset.motion === 'off' ? 'on' : 'off';
        save('motion', root.dataset.motion);
        label();
    });
});

/* Headings rise word by word */
$$('[data-reveal]').forEach((heading) => {
    const words = heading.textContent.trim().split(/\s+/);
    heading.replaceChildren(...words.flatMap((word, i) => {
        const outer = document.createElement('span');
        const inner = document.createElement('span');
        outer.className = 'word';
        inner.textContent = word;
        inner.style.setProperty('--i', i);
        outer.append(inner);
        return i ? [' ', outer] : [outer];
    }));
    heading.classList.add('is-split');
    whenSeen(heading, () => heading.classList.add('is-shown'), 0.2);
});

/* The statement fills with ink as it is scrolled through */
$$('[data-fill]').forEach((paragraph) => {
    const words = paragraph.textContent.trim().split(/\s+/).map((word) => Object.assign(document.createElement('span'), { textContent: word }));
    paragraph.replaceChildren(...words.flatMap((word, i) => (i ? [' ', word] : [word])));
    let queued = false;
    let furthest = 0;
    const paint = () => {
        queued = false;
        const box = paragraph.getBoundingClientRect();
        furthest = Math.max(furthest, still() ? 1 : (innerHeight * 0.85 - box.top) / (box.height + innerHeight * 0.3));
        words.forEach((word, i) => word.classList.toggle('on', i < furthest * words.length));
    };
    const queue = () => { if (!queued) { queued = true; requestAnimationFrame(paint); } };
    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', queue);
    paint();
});

/* Types into a box that already has its final height, so nothing on the page jumps */
async function type(element, text, speed = 28) {
    const visible = document.createElement('span');
    const caret = Object.assign(document.createElement('i'), { className: 'caret' });
    const rest = document.createElement('span');
    rest.style.visibility = 'hidden';
    const parts = graphemes(text);
    element.replaceChildren(visible, caret, rest);
    for (let i = 0; i <= parts.length && !still(); i += 1) {
        visible.textContent = parts.slice(0, i).join('');
        rest.textContent = parts.slice(i).join('');
        await wait(speed);
    }
    element.textContent = text;
}

const digits = new Intl.NumberFormat(root.lang === 'bn' ? 'bn-u-nu-beng' : 'en');

const demos = {
    async builder(box) {
        const kinds = $$('b', box);
        const tools = $$('li', box);
        for (let round = 0; round < 2 && !still(); round += 1) {
            for (let i = 0; i < kinds.length; i += 1) {
                [kinds, tools].forEach((set) => set.forEach((element, n) => element.classList.toggle('on', n === i)));
                await wait(1700);
            }
        }
        [kinds, tools].forEach((set) => set.forEach((element, n) => element.classList.toggle('on', n === 0)));
    },
    async sms(box) {
        const count = box.querySelector('[data-count]');
        const text = box.querySelector('[data-type]');
        const total = Number(count.dataset.count);
        count.textContent = digits.format(0);
        await type(text, text.textContent.trim());
        box.classList.add('is-sent');
        const start = performance.now();
        for (let k = 0; k < 1 && !still();) {
            const now = await new Promise(requestAnimationFrame);
            k = Math.min(1, Math.max(0, now - start) / 1900);
            count.textContent = digits.format(Math.round(total * (1 - (1 - k) ** 4)));
        }
        count.textContent = digits.format(total);
    },
    async checks(list) {
        const rows = $$('dd', list).map((cell) => [cell, cell.textContent]);
        rows.forEach(([cell]) => { cell.textContent = list.dataset.checking; cell.classList.add('is-checking'); });
        for (const [cell, state] of rows) {
            await wait(900);
            cell.textContent = state;
            cell.classList.replace('is-checking', 'is-done');
        }
    },
    async chat(list) {
        const messages = $$('li', list).map((item) => ({ item, span: item.firstElementChild, text: item.textContent.trim() }));
        messages.forEach(({ item }) => { item.style.visibility = 'hidden'; });
        for (const { item, span, text } of messages) {
            await wait(500);
            item.style.visibility = '';
            item.classList.add('is-new');
            if (item.classList.contains('out')) await type(span, text, 20);
            else await wait(500);
        }
    },
    async writer(box) {
        const state = box.querySelector('[data-state]');
        const parts = $$('[data-type]', box).map((element) => [element, element.textContent.trim()]);
        box.classList.add('is-writing');
        state.textContent = box.dataset.draft;
        parts.slice(1).forEach(([element]) => { element.style.visibility = 'hidden'; });
        for (const [element, text] of parts) {
            element.style.visibility = '';
            await type(element, text);
        }
        await wait(600);
        box.classList.replace('is-writing', 'is-out');
        state.textContent = box.dataset.published;
    },
    async snippet(box) {
        const show = (state) => {
            box.dataset.now = state;
            $$('[data-show]', box).forEach((button) => button.setAttribute('aria-pressed', button.dataset.show === state));
        };
        let touched = false;
        $$('[data-show]', box).forEach((button) => button.addEventListener('click', () => { touched = true; show(button.dataset.show); }));
        if (still()) return;
        show('before');
        await wait(2200);
        if (!touched) show('after');
    },
    async narrow(paragraph) {
        paragraph.classList.add('is-waiting');
        for (const mark of $$('mark', paragraph)) {
            await wait(650);
            mark.classList.add('on');
        }
    },
    async hook(box) {
        const line = box.querySelector('[data-words]');
        const count = box.querySelector('[data-count]');
        const typing = type(line, line.textContent.trim(), 45);
        for (let left = 5; left >= 0; left -= 1) {
            count.textContent = digits.format(left);
            count.classList.remove('tick');
            void count.offsetWidth;
            count.classList.add('tick');
            await wait(1000);
        }
        await typing;
    },
};
$$('[data-demo]').forEach((element) => {
    if (element.dataset.demo === 'snippet' || !still()) whenSeen(element, demos[element.dataset.demo]);
});
