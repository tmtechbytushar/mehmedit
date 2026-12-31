/* Draws the interfaces that appear on screens and cards. */
export const C = {
    ink: '#10201a', muted: '#52635b', quiet: '#8a9d93', line: '#d8e2dc', panel: '#eef4f0', white: '#ffffff',
    bottle: '#0b4a36', accent: '#0b6347', deep: '#07301f', mint: '#8fdcb9', warm: '#e2a354', red: '#d9705f',
};

export const ICON = {
    search: 'M10.500 4a6.500 6.500 0 1 0 0 13 6.500 6.500 0 0 0 0-13zM15.500 15.500 21 21',
    bolt: 'M13.500 2 4.500 13.500h6L9 22l9.500-12h-6.500z',
    person: 'M12 12.200a4.600 4.600 0 1 0 0-9.200 4.600 4.600 0 0 0 0 9.200zM3.500 22c0-5 3.800-7.700 8.500-7.700s8.500 2.700 8.500 7.700z',
    heart: 'M12 21C5 15.800 2 12.300 2 8.300 2 5.200 4.400 3 7.200 3 9.200 3 11 4 12 5.800 13 4 14.800 3 16.800 3 19.600 3 22 5.200 22 8.300c0 4-3 7.500-10 12.700z',
    lock: 'M6 10h12v10H6zM8.500 10V7a3.500 3.500 0 0 1 7 0v3',
    send: 'M3 11 21 3l-7 18-3-7.500z',
    play: 'M8 5v14l11-7z',
    bag: 'M5 8h14l1.500 13h-17zM9 8V6.500a3 3 0 0 1 6 0V8h-1.600V6.500a1.400 1.400 0 0 0-2.800 0V8z',
    chat: 'M6 4h12a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3h-7l-5 4v-4a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3z',
    bell: 'M12 3a6 6 0 0 0-6 6v5l-2 3.500h16L18 14V9a6 6 0 0 0-6-6zM9.500 19h5a2.500 2.500 0 0 1-5 0z',
    home: 'M12 3 3 11h2.500v9h13v-9H21z',
};

const FONT = "Anek, 'Noto Sans Bengali', 'Nirmala UI', sans-serif";

export class Pen {
    constructor(context) { this.c = context; }

    box(x, y, w, h, r, fill, { stroke, width = 2, shadow } = {}) {
        const { c } = this;
        c.save();
        c.beginPath();
        c.roundRect(x, y, w, h, Math.min(r, w / 2, h / 2));
        if (shadow) { c.shadowColor = `rgb(7 48 31 / ${shadow})`; c.shadowBlur = 40; c.shadowOffsetY = 14; }
        if (fill) { c.fillStyle = fill; c.fill(); }
        c.shadowColor = 'transparent';
        if (stroke) { c.strokeStyle = stroke; c.lineWidth = width; c.stroke(); }
        c.restore();
    }

    fade(x, y, w, h, stops, across = 0.35) {
        const gradient = this.c.createLinearGradient(x, y, x + w * across, y + h);
        stops.forEach((color, i) => gradient.addColorStop(i / (stops.length - 1), color));
        return gradient;
    }

    font(size, weight = 600, wide = false) {
        this.c.font = `${weight} ${wide ? 'semi-expanded ' : ''}${size}px ${FONT}`;
    }

    width(text, size, weight, wide) {
        this.font(size, weight, wide);
        return this.c.measureText(text).width;
    }

    /** `y` is the baseline. `max` shrinks a long translation instead of letting it run over. */
    text(text, x, y, size, { weight = 600, fill = C.ink, align = 'left', max = 0, wide = false } = {}) {
        const { c } = this;
        if (max) size *= Math.min(1, max / this.width(text, size, weight, wide));
        this.font(size, weight, wide);
        c.textAlign = align;
        c.fillStyle = fill;
        c.fillText(text, x, y);
    }

    dot(x, y, r, fill, stroke, width = 3) {
        const { c } = this;
        c.beginPath();
        c.arc(x, y, r, 0, Math.PI * 2);
        if (fill) { c.fillStyle = fill; c.fill(); }
        if (stroke) { c.strokeStyle = stroke; c.lineWidth = width; c.stroke(); }
    }

    /** A tick that is drawn on as `k` goes from 0 to 1. */
    tick(x, y, size, color = C.white, k = 1) {
        const { c } = this;
        c.save();
        c.lineCap = c.lineJoin = 'round';
        c.lineWidth = size * 0.26;
        c.strokeStyle = color;
        c.setLineDash([size * 2, size * 2]);
        c.lineDashOffset = size * 2 * (1 - k);
        c.beginPath();
        c.moveTo(x - size * 0.5, y + size * 0.02);
        c.lineTo(x - size * 0.12, y + size * 0.4);
        c.lineTo(x + size * 0.55, y - size * 0.4);
        if (k > 0) c.stroke();
        c.restore();
    }

    icon(name, x, y, size, fill, stroke) {
        const { c } = this;
        const shape = new Path2D(ICON[name]);
        c.save();
        c.translate(x, y);
        c.scale(size / 24, size / 24);
        c.lineCap = c.lineJoin = 'round';
        if (fill) { c.fillStyle = fill; c.fill(shape); }
        if (stroke) { c.strokeStyle = stroke; c.lineWidth = 2.4; c.stroke(shape); }
        c.restore();
    }

    photo(image, x, y, w, h, r, stops = ['#12674b', '#07301f']) {
        const { c } = this;
        c.save();
        c.beginPath();
        c.roundRect(x, y, w, h, r);
        c.clip();
        c.fillStyle = this.fade(x, y, w, h, stops);
        c.fillRect(x, y, w, h);
        const light = c.createRadialGradient(x + w * 0.35, y + h * 0.2, 0, x + w * 0.35, y + h * 0.2, Math.max(w, h) * 0.8);
        light.addColorStop(0, 'rgb(255 255 255 / .22)');
        light.addColorStop(1, 'rgb(255 255 255 / 0)');
        c.fillStyle = light;
        c.fillRect(x, y, w, h);
        const side = Math.min(w, h) * 1.02;
        c.drawImage(image, x + (w - side) / 2, y + (h - side) / 2, side, side);
        c.restore();
    }
}
