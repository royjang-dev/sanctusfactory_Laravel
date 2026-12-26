// Animated header logo. Over a light plotting grid a bow is drawn, the arrow flies along a curve and hits the target,
// which bursts into random letters (A to Z). The burst opens the page, the letters link up like a network and then
// stream into the header, where the U-AIM logo forms. Plays when the home page opens, on the first page of a visit,
// and when the logo is clicked. Drawn on a canvas over the page; clicks and scrolling go through it.
//
// This file is placed inside every page by lib/logo-intro.js and runs before the rest of the page is loaded. The page
// loads behind the animation; if it needs longer than that, the bow stays drawn until the page is ready.
// `works` comes from lib/logo-intro.js: the newest publications and projects, shown as a watermark.
//
// Shapes are in the pixels of public/img/logo.png (725 x 295), so the last frame matches the image exactly.
// If the logo image changes, update LOGO, RINGS, GLYPHS and the arrow shapes.
const COLORS = { red: '#c00000', green: '#548235', blue: '#0070c0', black: '#000000' };
const SLATE = '#64748b';
const LOGO = { width: 725, x: 160, y: 135.5 }; // image width and centre of the target
const RINGS = [['red', 114, 25.5], ['green', 63.5, 25]]; // colour, radius, line width
const GLYPHS = [[312, 94], [414, 49], [463, 103], [577, 27], [621, 104]]; // U - A I M: x and width in the image
const GLYPH_Y = 76;
const GLYPH_H = 115;

const SHOT_SCALE = 0.75; // the arrow is a little smaller next to the bow and target
const NOCK = 165 * SHOT_SCALE; // from the middle of the arrow to the string
const TIP = 194.5 * SHOT_SCALE; // from the middle of the arrow to its tip
const GRIP = 262; // positions along the axis of the bow
const STRING_REST = 165;
const STRING_DRAWN = 15;
const AIM = -Math.PI / 4; // the bow and the launch point up to the right, like the arrow in the logo
const LANDING = Math.PI / 6;
const DRIFT = 220; // how far the watermark rows can move, in screen pixels
const LONGEST_WAIT = 8000; // for a page that does not finish loading

// Milliseconds from the start.
const T = {
    draw: 160, drawn: 740, release: 860, impact: 1380, burst: 1440, gather: 2130,
    rings: 2480, glyphs: 2620, arrow: 2980, landed: 3100, swap: 3500, end: 3520,
};

const clamp = (v) => Math.min(1, Math.max(0, v));
const part = (t, from, to) => clamp((t - from) / (to - from));
const mix = (a, b, p) => a + (b - a) * p;
const easeInOut = (p) => (p < 0.5 ? 4 * p ** 3 : 1 - (-2 * p + 2) ** 3 / 2);
const easeOut = (p) => 1 - (1 - p) ** 3;
const easeOutBack = (p) => 1 + 2.4 * (p - 1) ** 3 + 1.4 * (p - 1) ** 2;
const random = (min, max) => min + Math.random() * (max - min);
const pick = (list) => list[Math.floor(Math.random() * list.length)];

/** Where the shot takes place on a screen of this size. `scale` turns logo pixels into screen pixels. */
function plan(width, height) {
    const h = Math.min(height, 900);
    const scale = Math.min(0.9, Math.max(0.4, width / 1300), h / 620);
    const from = { x: Math.max(62, width * 0.2), y: h * 0.64 }; // middle of the arrow at the release
    const targetX = Math.min(width - 66, width * 0.75);
    const range = targetX - TIP * scale * Math.cos(LANDING) - from.x;
    const drop = (range * (Math.tan(LANDING) - Math.tan(AIM))) / 2;
    // A parabola that starts in the direction the arrow points and comes down on the target.
    const path = (p) => ({
        x: from.x + range * p,
        y: from.y + range * Math.tan(AIM) * p + drop * p * p,
        angle: Math.atan(Math.tan(AIM) + (2 * drop * p) / range),
    });
    const end = path(1);
    const target = { x: targetX, y: end.y + TIP * scale * Math.sin(LANDING) };
    const reach = (STRING_DRAWN + NOCK) * scale;
    const bow = { x: from.x - reach * Math.cos(AIM), y: from.y - reach * Math.sin(AIM) };
    return { width, height, scale, path, target, bow };
}

/** A letter drawn once and reused, because drawing text every frame is slow. */
const sprites = new Map();
function sprite(char, color, serif) {
    const key = char + color + serif;
    if (!sprites.has(key)) {
        const s = document.createElement('canvas');
        s.width = 128; s.height = 128;
        const c = s.getContext('2d');
        c.font = serif ? 'italic 100px Georgia, "Times New Roman", serif' : '800 92px "Pretendard Variable", Pretendard, Arial, sans-serif';
        c.textAlign = 'center';
        c.textBaseline = 'middle';
        c.fillStyle = COLORS[color];
        c.fillText(char, 64, 68);
        sprites.set(key, s);
    }
    return sprites.get(key);
}

/** The letters of the burst: a start on the target, a flight in 3D and a place in the logo to stream to. */
function burst(stage) {
    const small = stage.width < 640;
    const reach = Math.hypot(stage.width, Math.min(stage.height, 900)) * (small ? 0.4 : 0.35);
    return Array.from({ length: small ? 80 : 130 }, (_, i) => {
        const color = pick(['red', 'red', 'red', 'green', 'green', 'blue', 'black', 'black', 'black']);
        const angle = random(0, Math.PI * 2);
        const radius = { red: 114, green: 63, blue: 15, black: random(10, 110) }[color];
        const [gx, gw] = GLYPHS[i % GLYPHS.length];
        const home = color === 'black'
            ? { x: gx + random(0, gw), y: GLYPH_Y + random(0, GLYPH_H) }
            : { x: LOGO.x + Math.cos(angle) * radius, y: LOGO.y + Math.sin(angle) * radius };
        return {
            image: sprite(String.fromCharCode(65 + Math.floor(random(0, 26))), color, Math.random() < 0.45),
            color: COLORS[color],
            x: Math.cos(angle) * radius * stage.scale,
            y: Math.sin(angle) * radius * stage.scale,
            dx: Math.cos(angle) * reach * random(0.15, 1),
            dy: Math.sin(angle) * reach * random(0.15, 1) - reach * 0.08,
            depth: random(-0.8, 0.66), // above 0 it flies towards the viewer
            size: random(23, 42) * (small ? 0.8 : 1),
            turn: random(-0.5, 0.5),
            spin: random(-2.4, 2.4),
            home,
            leave: T.gather + random(0, 430),
            swirl: random(0.12, 0.42),
        };
    });
}

/** Position, size and opacity of a letter at time t. */
function place(f, t, stage, logo) {
    const s = Math.max(0, t - T.burst) / 1000;
    const out = 1 - Math.exp(-3.6 * s); // fast start, then drifting
    const near = 1 / (1 - f.depth * out);
    const x = stage.target.x + (f.x + f.dx * out) * near;
    const y = stage.target.y + (f.y + f.dy * out) * near + 60 * s * s;
    const p = part(t, f.leave, f.leave + 560) ** 2.2;
    const hx = logo.left + f.home.x * logo.scale;
    const hy = logo.top + f.home.y * logo.scale;
    const bend = Math.sin(Math.PI * p) * f.swirl;
    return {
        x: mix(x, hx, p) - (hy - y) * bend,
        y: mix(y, hy, p) + (hx - x) * bend,
        size: mix(f.size * near, 7, p),
        alpha: (near > 1.8 ? 1.8 / near : Math.min(1, 0.35 + near * 0.65)) * (1 - part(p, 0.85, 1)),
        angle: f.turn + f.spin * out + p * 5 * f.swirl,
        flip: Math.cos(Math.sin(s * f.spin * 1.6) * 1.1),
        p,
    };
}

// The arrow points right along x, with its middle at 0.
function arrowBack(c) { // feathers and shaft, up to the middle
    c.beginPath();
    c.moveTo(-194.5, -30); c.lineTo(-147.5, -30); c.lineTo(-132, -14.5); c.lineTo(3, -14.5);
    c.quadraticCurveTo(14, 0, 3, 15.2);
    c.lineTo(-132, 15.2); c.lineTo(-147.5, 30); c.lineTo(-194.5, 30); c.lineTo(-165, 0);
    c.fill();
}
function arrowFront(c, from = 0) { // shaft and head, from the middle to the tip
    c.fillRect(from, -14.5, 160 - from, 29.5);
    c.beginPath();
    c.moveTo(157, -29); c.lineTo(194.5, 0); c.lineTo(157, 29);
    c.fill();
}

function target(c) {
    RINGS.forEach(([color, radius, width]) => {
        c.strokeStyle = COLORS[color];
        c.lineWidth = width;
        c.beginPath(); c.arc(0, 0, radius, 0, Math.PI * 2); c.stroke();
    });
    c.fillStyle = COLORS.blue;
    c.beginPath(); c.arc(0, 0, 25.5, 0, Math.PI * 2); c.fill();
}

/** The rings again, drawn on like an arc in a plot: p from 0 to 1. */
function sweepTarget(c, p) {
    RINGS.forEach(([color, radius, width], i) => {
        const q = easeInOut(part(p, i * 0.15, 0.75 + i * 0.15));
        if (!q) return;
        c.strokeStyle = COLORS[color];
        c.lineWidth = width;
        c.beginPath(); c.arc(0, 0, radius, -Math.PI / 2, -Math.PI / 2 + q * Math.PI * 2); c.stroke();
    });
    c.fillStyle = COLORS.blue;
    c.beginPath(); c.arc(0, 0, 25.5 * Math.max(0, easeOutBack(part(p, 0.5, 1))), 0, Math.PI * 2); c.fill();
}

function drawBow(c, pull, stringX, holding) {
    const tipX = mix(172, 118, pull);
    const tipY = mix(140, 116, pull);
    c.lineCap = 'round';
    c.lineJoin = 'round';
    c.strokeStyle = SLATE;
    c.lineWidth = 5;
    c.beginPath(); c.moveTo(tipX, -tipY); c.lineTo(stringX, 0); c.lineTo(tipX, tipY); c.stroke();
    c.strokeStyle = '#334155';
    c.lineWidth = 12;
    [-1, 1].forEach((side) => {
        c.beginPath();
        c.moveTo(GRIP, 0);
        c.bezierCurveTo(GRIP + 12, side * 60, tipX + 62, side * (tipY - 32), tipX, side * tipY);
        c.stroke();
    });
    c.lineWidth = 19;
    c.beginPath(); c.moveTo(GRIP + 1, -20); c.lineTo(GRIP + 1, 20); c.stroke();
    if (holding) {
        c.save();
        c.translate(stringX + NOCK, 0);
        c.scale(SHOT_SCALE, SHOT_SCALE);
        c.fillStyle = COLORS.black;
        arrowBack(c); arrowFront(c);
        c.restore();
    }
}

/** Rows of recent publications and projects, drawn once: [rows that drift left, rows that drift right]. */
function watermark({ width, height }) {
    const small = width < 640;
    const row = small ? 40 : 56;
    const size = small ? 15 : 21;
    const density = Math.min(window.devicePixelRatio || 1, 1.5);
    const layers = [0, 1].map(() => {
        const layer = document.createElement('canvas');
        layer.width = (width + DRIFT) * density;
        layer.height = height * density;
        const c = layer.getContext('2d');
        c.scale(density, density);
        c.textBaseline = 'middle';
        return c;
    });
    let next = 0;
    for (let i = 0; i * row < height; i += 1) {
        const c = layers[i % 2];
        const y = (i + 0.5) * row;
        let x = i % 2 ? DRIFT - 60 - (i % 3) * 40 : 20 + (i % 3) * 50;
        while (x < width + DRIFT) {
            const [label, title] = works[next % works.length];
            next += 1;
            c.font = `700 ${size * 0.66}px system-ui, sans-serif`;
            c.fillStyle = 'rgba(84, 130, 53, .42)';
            c.fillText(label, x, y);
            x += c.measureText(label).width + size * 0.6;
            c.font = `italic ${size}px Georgia, "Times New Roman", serif`;
            c.fillStyle = 'rgba(30, 41, 59, .2)';
            c.fillText(title, x, y);
            x += c.measureText(title).width + size * 2.6;
        }
    }
    return layers.map((c) => c.canvas);
}

/** Light sheet with a dot grid and the watermark behind the shot. From the burst on, a growing circle opens the page. */
function drawSheet(c, t, stage, marks, age) {
    const open = easeOut(part(t, T.burst, T.burst + 760));
    if (open === 1) return;
    const { width, height, target: at } = stage;
    const radius = open * Math.hypot(Math.max(at.x, width - at.x), Math.max(at.y, height - at.y));
    c.save();
    c.beginPath();
    c.rect(0, 0, width, height);
    if (radius > 0) c.arc(at.x, at.y, radius, 0, Math.PI * 2);
    c.clip('evenodd');
    c.fillStyle = '#f7faf6';
    c.fillRect(0, 0, width, height);
    c.fillStyle = '#cbd5c8';
    const step = 32;
    for (let x = (at.x % step); x < width; x += step) {
        for (let y = (at.y % step); y < height; y += step) c.fillRect(x - 0.8, y - 0.8, 1.6, 1.6);
    }
    if (marks) {
        const moved = DRIFT * (1 - Math.exp(-age / 3500));
        c.globalAlpha = part(age, 0, 260);
        marks.forEach((layer, i) => c.drawImage(layer, i ? moved - DRIFT : -moved, 0, width + DRIFT, height));
        c.globalAlpha = 1;
    }
    c.restore();
    if (open > 0) {
        [[1, COLORS.green, 3], [0.86, COLORS.blue, 1.5], [0.68, COLORS.red, 1.5]].forEach(([size, color, line]) => {
            c.globalAlpha = 1 - open;
            c.strokeStyle = color;
            c.lineWidth = line;
            c.beginPath(); c.arc(at.x, at.y, radius * size, 0, Math.PI * 2); c.stroke();
        });
        c.globalAlpha = 1;
    }
}

function drawShot(c, t, stage, age) {
    const { scale, path, target: at, bow } = stage;
    const p = part(t, T.release, T.impact);

    if (t < T.burst) {
        // Cross lines close in on the target while the bow is drawn.
        const lock = easeInOut(part(t, T.draw, T.drawn));
        c.save();
        c.translate(at.x, at.y);
        c.scale(scale, scale);
        c.globalAlpha = 0.6 * lock;
        c.strokeStyle = SLATE;
        c.lineWidth = 1.5 / scale;
        [0, 1, 2, 3].forEach((i) => {
            c.save();
            c.rotate((i * Math.PI) / 2 + (1 - lock) * 1.2);
            c.beginPath(); c.moveTo(mix(260, 142, lock), 0); c.lineTo(mix(340, 186, lock), 0); c.stroke();
            c.restore();
        });
        c.globalAlpha = 1;
        const hit = part(t, T.impact, T.burst);
        c.scale(1 - 0.1 * hit, 1 - 0.1 * hit);
        c.fillStyle = '#f7faf6'; // keeps the watermark out of the rings
        c.globalAlpha = part(t, 0, 520);
        c.beginPath(); c.arc(0, 0, 120, 0, Math.PI * 2); c.fill();
        c.globalAlpha = 1;
        sweepTarget(c, part(t, 0, 520));
        c.restore();
    }

    if (t >= T.release && t < T.burst + 260) {
        // Flight curve with a streak that follows the arrow.
        const fade = 1 - part(t, T.burst, T.burst + 260);
        const point = (i) => path((p * i) / 48);
        c.save();
        c.lineCap = 'round';
        c.strokeStyle = SLATE;
        c.globalAlpha = 0.6 * fade;
        c.lineWidth = 1.6;
        c.setLineDash([2, 7]);
        c.beginPath();
        for (let i = 0; i <= 48; i += 1) { const a = point(i); c.lineTo(a.x, a.y); }
        c.stroke();
        c.setLineDash([]);
        c.strokeStyle = COLORS.green;
        for (let i = 24; i < 48; i += 1) {
            const a = point(i); const b = point(i + 1);
            const q = (i - 23) / 25;
            c.globalAlpha = 0.55 * q * q * fade;
            c.lineWidth = 30 * scale * q;
            c.beginPath(); c.moveTo(a.x, a.y); c.lineTo(b.x, b.y); c.stroke();
        }
        c.restore();
        if (t < T.burst) {
            const a = path(p);
            const stuck = t > T.impact ? Math.sin((t - T.impact) / 5) * 0.04 : 0;
            c.save();
            c.translate(a.x, a.y);
            c.rotate(a.angle + stuck);
            c.scale(scale * SHOT_SCALE * (1 + 0.12 * Math.sin(Math.PI * p)), scale * SHOT_SCALE);
            c.fillStyle = COLORS.black;
            arrowBack(c); arrowFront(c);
            c.restore();
        }
    }

    const leave = part(t, T.release + 260, T.burst + 60);
    if (leave < 1) {
        const appear = easeOut(part(t, 0, 260));
        const since = t - T.release;
        const loose = since >= 0;
        // After the release the string snaps back and trembles, and the bow kicks.
        const pull = loose ? Math.exp(-since / 20) : easeInOut(part(t, T.draw, T.drawn));
        const tremble = loose ? Math.sin(since / 9) * 26 * Math.exp(-since / 110) : 0;
        const kick = loose ? Math.sin(since / 45) * 26 * Math.exp(-since / 120) : 0;
        const strain = !loose && t > T.drawn ? Math.sin(age / 9) * 1.8 : 0;
        c.save();
        c.globalAlpha = appear * (1 - leave);
        c.translate(bow.x, bow.y);
        c.rotate(AIM);
        c.scale(scale, scale);
        c.translate(mix(-160, 0, appear) + strain + kick - 60 * leave, 0);
        drawBow(c, pull, mix(STRING_REST, STRING_DRAWN, pull) + tremble, !loose);
        c.restore();
    }
}

/** Letters, their streaks and the lines that link neighbours for a moment. */
function drawLetters(c, t, stage, logo, letters) {
    if (t < T.burst) return;
    const now = letters.map((f) => place(f, t, stage, logo));
    const before = letters.map((f) => place(f, t - 36, stage, logo));

    const web = part(t, T.burst + 160, T.burst + 420) * (1 - part(t, T.gather + 60, T.gather + 420));
    if (web > 0) {
        const far = stage.width < 640 ? 62 : 105;
        c.strokeStyle = SLATE;
        c.lineWidth = 1;
        for (let i = 0; i < now.length; i += 1) {
            for (let k = i + 1; k < now.length; k += 1) {
                const d = Math.hypot(now[i].x - now[k].x, now[i].y - now[k].y);
                if (d < far && !now[i].p && !now[k].p) {
                    c.globalAlpha = 0.6 * web * (1 - d / far);
                    c.beginPath(); c.moveTo(now[i].x, now[i].y); c.lineTo(now[k].x, now[k].y); c.stroke();
                }
            }
        }
    }

    c.lineCap = 'round';
    now.forEach((a, i) => {
        if (a.alpha <= 0 || a.p === 1) return;
        const b = before[i];
        if (Math.hypot(a.x - b.x, a.y - b.y) > 9) {
            c.globalAlpha = 0.28 * a.alpha;
            c.strokeStyle = letters[i].color;
            c.lineWidth = Math.min(8, a.size * 0.22);
            c.beginPath(); c.moveTo(b.x, b.y); c.lineTo(a.x, a.y); c.stroke();
        }
        c.save();
        c.globalAlpha = a.alpha;
        c.translate(a.x, a.y);
        c.rotate(a.angle);
        c.scale(a.flip, 1);
        const box = a.size * 1.33;
        c.drawImage(letters[i].image, -box / 2, -box / 2, box, box);
        c.restore();
    });
    c.globalAlpha = 1;
}

/** The logo forming at its final place in the header. */
function drawLogo(c, t, image) {
    if (t < T.rings) return;
    const hit = t - T.landed;
    GLYPHS.forEach(([x, width], i) => {
        const p = part(t, T.glyphs + i * 55, T.glyphs + i * 55 + 260);
        if (!p) return;
        const hop = hit > i * 28 ? -9 * Math.sin(Math.PI * part(hit, i * 28, i * 28 + 190)) : 0; // the hit runs through the name
        const size = easeOutBack(p);
        c.save();
        c.globalAlpha = part(p, 0, 0.4);
        c.translate(x + width / 2, GLYPH_Y + GLYPH_H / 2 + hop);
        c.scale(size, size);
        c.drawImage(image, x, GLYPH_Y, width, GLYPH_H, -width / 2, -GLYPH_H / 2, width, GLYPH_H);
        c.restore();
    });

    const arrive = part(t, T.arrow, T.landed);
    const knock = hit > 0 ? Math.sin(hit / 16) * 9 * Math.exp(-hit / 65) : 0;
    c.save();
    c.translate(LOGO.x, LOGO.y);
    c.rotate(-Math.PI / 4);
    if (hit > 0 && hit < 360) {
        const wave = easeOut(hit / 360);
        c.globalAlpha = 0.7 * (1 - wave);
        c.strokeStyle = COLORS.green;
        c.lineWidth = 12 * (1 - wave);
        c.beginPath(); c.arc(0, 0, 127 + 170 * wave, 0, Math.PI * 2); c.stroke();
        c.globalAlpha = 1;
    }
    c.translate(knock, 0);
    if (arrive === 1) { // the head comes out behind the target
        c.fillStyle = COLORS.black;
        arrowFront(c, 126);
    }
    sweepTarget(c, part(t, T.rings, T.rings + 420));
    if (arrive > 0) {
        c.translate(-620 * (1 - arrive), 0);
        if (arrive === 1) { // the logo has a white edge under the shaft
            c.fillStyle = '#fff';
            c.fillRect(-132, 14, 105, 15.5);
        } else {
            c.fillStyle = COLORS.green;
            c.globalAlpha = 0.25;
            c.fillRect(-520, -9, 340, 18);
            c.globalAlpha = 1;
        }
        c.fillStyle = COLORS.black;
        arrowBack(c);
    }
    c.restore();
}

const root = document.documentElement;
const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
let stop = null; // ends the animation that is playing

function play() {
    stop?.();
    const canvas = document.createElement('canvas');
    const c = canvas.getContext('2d');
    if (!c) return;
    const width = root.clientWidth || window.innerWidth;
    const height = window.innerHeight;
    // Sharp on high-density screens, but never more than about 6 million pixels.
    const dpr = Math.min(window.devicePixelRatio || 1, 2, Math.sqrt(6e6 / (width * height)));
    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    // Styled here because the stylesheet may not be loaded yet.
    canvas.style.cssText = `position:fixed;left:0;top:0;z-index:60;pointer-events:none;width:${width}px;height:${height}px`;
    canvas.setAttribute('aria-hidden', 'true');
    canvas.dataset.logoCanvas = '';
    document.body.append(canvas);
    root.classList.add('logo-intro');

    const stage = plan(width, height);
    let image = null; // the logo in the header, once the page has it
    let marks = null;
    let letters = null;
    let frame;
    let start;
    let last = 0;
    let held = 0;
    stop = () => {
        cancelAnimationFrame(frame);
        canvas.remove();
        root.classList.remove('logo-intro');
        stop = null;
    };
    const ready = () => {
        if (document.readyState === 'loading') return false; // also covers the styles, see Base.astro
        image ??= document.querySelector('[data-logo] img');
        return !image || image.complete;
    };
    const draw = (t, age) => {
        const jolt = t > T.impact ? 9 * Math.exp(-(t - T.impact) / 110) : 0;
        c.setTransform(dpr, 0, 0, dpr, 0, 0);
        c.clearRect(0, 0, width, height);
        drawSheet(c, t, stage, marks, age);
        c.save();
        c.translate(Math.sin(t / 11) * jolt, Math.cos(t / 14) * jolt);
        drawShot(c, t, stage, age);
        c.restore();
        if (t < T.burst) return;
        const box = image.getBoundingClientRect();
        const logo = { left: box.left, top: box.top, scale: box.width / LOGO.width };
        if (t < T.swap) {
            c.save();
            c.translate(logo.left, logo.top);
            c.scale(logo.scale, logo.scale);
            drawLogo(c, t, image);
            c.restore();
        } else {
            root.classList.remove('logo-intro');
        }
        letters ??= burst(stage);
        drawLetters(c, t, stage, logo, letters);
    };
    const tick = (now) => {
        start ??= now;
        const age = now - start;
        let t = age - held;
        if (t >= T.release && last < T.release && age < LONGEST_WAIT && !ready()) {
            held += t - (T.release - 1); // keep the bow drawn
            t = T.release - 1;
        }
        if (t >= T.end || (t >= T.burst && !(ready() && image?.naturalWidth))) { stop(); return; }
        last = t;
        draw(t, age);
        marks ??= watermark(stage); // after the first frame, so that one comes as early as possible
        frame = requestAnimationFrame(tick);
    };
    draw(0, 0);
    frame = requestAnimationFrame(tick);
}

// On load: on the home page, and on the first page of a visit.
let first = false;
try { first = !sessionStorage.getItem('logo-intro'); sessionStorage.setItem('logo-intro', '1'); } catch { /* storage is blocked */ }
if ((first || 'home' in root.dataset) && !calm.matches) play();

// On the home page a click replays it in place. On other pages the link opens the home page, where it plays.
document.addEventListener('click', (e) => {
    if (!e.target.closest?.('[data-logo]') || !('home' in root.dataset) || calm.matches || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    window.scrollTo({ top: 0 });
    play();
});
