/* Timing. Everything in the film is a pure function of the scene clock, so any moment can be drawn on its own. */
export const clamp = (x, low = 0, high = 1) => Math.min(high, Math.max(low, x));
export const mix = (a, b, k) => a + (b - a) * k;

export const out = (x) => 1 - (1 - x) ** 4;
export const inOut = (x) => (x < 0.5 ? 8 * x ** 4 : 1 - (-2 * x + 2) ** 4 / 2);
export const inOutSoft = (x) => x * x * (3 - 2 * x);

/** 0 → 1 between start and start + length. */
export const go = (t, start, length, ease = out) => ease(clamp((t - start) / length));

/** A damped spring that leaves 0 at `start`, overshoots a little and settles on 1. */
export const spring = (t, start, speed = 9, damping = 0.62) => {
    const x = t - start;
    if (x <= 0) return 0;
    const wave = speed * Math.sqrt(1 - damping * damping);
    return 1 - Math.exp(-damping * speed * x) * (Math.cos(wave * x) + ((damping * speed) / wave) * Math.sin(wave * x));
};

/** Down and up again, for a pressed button. */
export const press = (t, at) => Math.sin(Math.PI * clamp((t - at) / 0.32));

/** A smooth curve through [time, ...values] keys: no jerk at the keys and no overshoot between them. */
export const path = (t, keys) => {
    if (t <= keys[0][0]) return keys[0].slice(1);
    const last = keys.length - 1;
    if (t >= keys[last][0]) return keys[last].slice(1);
    let i = 0;
    while (t > keys[i + 1][0]) i += 1;
    const span = keys[i + 1][0] - keys[i][0];
    const x = (t - keys[i][0]) / span;
    const tangent = (n, v) => {
        if (n === 0 || n === last) return 0;
        const before = (keys[n][v] - keys[n - 1][v]) / (keys[n][0] - keys[n - 1][0]);
        const after = (keys[n + 1][v] - keys[n][v]) / (keys[n + 1][0] - keys[n][0]);
        return before * after <= 0 ? 0 : (2 * before * after) / (before + after);
    };
    return keys[i].slice(1).map((from, n) => {
        const v = n + 1;
        const to = keys[i + 1][v];
        return (2 * x ** 3 - 3 * x ** 2 + 1) * from + (x ** 3 - 2 * x ** 2 + x) * span * tangent(i, v)
            + (3 * x ** 2 - 2 * x ** 3) * to + (x ** 3 - x ** 2) * span * tangent(i + 1, v);
    });
};

/** The same "random" numbers on every visit. */
export const dice = (seed) => () => {
    seed = (seed * 16807) % 2147483647;
    return (seed - 1) / 2147483646;
};
