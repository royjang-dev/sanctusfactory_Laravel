// Animated header logo: a bow is drawn, the arrow flies along a curve, the target bursts into random letters (A to Z),
// and the U-AIM logo forms again. Plays when the home page opens, on the first page of a visit, and when the
// logo is clicked. Drawn on a canvas over the header; the normal logo image is hidden only while it plays.
//
// Shapes are in the pixels of public/img/logo.png (725 x 295), so the last frame matches the image exactly.
// If the logo image changes, update LOGO, ARROW and GLYPHS.
const COLORS = { red: '#c00000', green: '#548235', blue: '#0070c0', black: '#000000' };
const LOGO = { width: 725, x: 160, y: 135.5 }; // image width and centre of the target
const RINGS = [['red', 114, 25.5], ['green', 63.5, 25]]; // colour, radius, line width
const GLYPHS = [[312, 94], [414, 49], [463, 103], [577, 27], [621, 104]]; // U - A I M: x and width in the image
const GLYPH_Y = 76;
const GLYPH_H = 115;

const TARGET_X = 740; // the target during the shot
const TARGET_Y = 166;
const SHOT_SCALE = 0.75; // the arrow is a little smaller while it is shot
const NOCK = 165 * SHOT_SCALE; // from the middle of the arrow to the string
const TIP = 194.5 * SHOT_SCALE; // from the middle of the arrow to its tip

// The bow is drawn along its own x axis, which points up to the right like the arrow in the logo.
const AIM = -Math.PI / 4;
const BOW = { x: -1, y: 301 }; // start of that axis
const GRIP = 262; // positions along the axis
const STRING_REST = 165;
const STRING_DRAWN = 15;

// Flight of the middle of the arrow: a parabola that starts in the direction the arrow points and comes down on the target.
const LANDING = Math.PI / 6;
const FROM = { x: BOW.x + (STRING_DRAWN + NOCK) * Math.cos(AIM), y: BOW.y + (STRING_DRAWN + NOCK) * Math.sin(AIM) };
const RANGE = TARGET_X - TIP * Math.cos(LANDING) - FROM.x;
const DROP = (RANGE * (Math.tan(LANDING) - Math.tan(AIM))) / 2;
const path = (p) => ({
    x: FROM.x + RANGE * p,
    y: FROM.y + RANGE * Math.tan(AIM) * p + DROP * p * p,
    angle: Math.atan(Math.tan(AIM) + (2 * DROP * p) / RANGE),
});

// Milliseconds from the start.
const T = { draw: 250, drawn: 1000, release: 1150, impact: 1750, target: 2450, arrow: 2880, landed: 3080, swap: 3350, end: 3700 };

const clamp = (v) => Math.min(1, Math.max(0, v));
const part = (t, from, to) => clamp((t - from) / (to - from));
const mix = (a, b, p) => a + (b - a) * p;
const easeInOut = (p) => (p < 0.5 ? 4 * p ** 3 : 1 - (-2 * p + 2) ** 3 / 2);
const easeOut = (p) => 1 - (1 - p) ** 3;
const random = (min, max) => min + Math.random() * (max - min);
const pick = (list) => list[Math.floor(Math.random() * list.length)];

/** One flying letter: where it starts (logo pixels) and how it moves (screen pixels per second). */
function flight(x, y, speed) {
    // Away from the centre of the target, mostly down into the page because the header is at the top.
    const angle = Math.atan2(y - TARGET_Y, x - TARGET_X) + random(-0.5, 0.5);
    const v = random(0.35, 1) * speed;
    return {
        x, y,
        vx: Math.cos(angle) * v + speed * 0.12,
        vy: Math.sin(angle) * v + (Math.sin(angle) < 0 ? speed * 0.25 : 0),
        turn: random(-0.35, 0.35),
        spin: random(-1.6, 1.6),
    };
}

function burst(scale, small) {
    const speed = small ? 460 : 660;
    const colors = [...Array(11).fill('red'), ...Array(8).fill('green'), ...Array(4).fill('blue'), ...Array(8).fill('black')];
    const letters = colors.map((color) => {
        const angle = random(0, Math.PI * 2);
        const radius = { red: 114, green: 63, blue: 15, black: random(20, 120) }[color];
        return {
            ...flight(TARGET_X + Math.cos(angle) * radius, TARGET_Y + Math.sin(angle) * radius, speed),
            char: String.fromCharCode(65 + Math.floor(random(0, 26))),
            style: pick(['', 'italic']),
            color: COLORS[color],
            size: random(14, small ? 22 : 27),
            life: random(1000, 1800),
        };
    });
    const glyphs = GLYPHS.map(() => flight(TARGET_X + pick([-60, 60]), TARGET_Y + random(20, 90), speed * 0.6));
    return { letters, glyphs, scale };
}

/** Offset in screen pixels after `ms`: fast start, slowed by air, pulled down. */
function offset(f, ms) {
    const s = ms / 1000;
    const drag = (1 - Math.exp(-3.2 * s)) / 3.2;
    return { x: f.vx * drag, y: f.vy * drag + 130 * s * s, angle: f.turn + f.spin * drag };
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

function drawBow(c, pull, stringX, holding) {
    const tipX = mix(172, 118, pull);
    const tipY = mix(140, 116, pull);
    c.lineCap = 'round';
    c.lineJoin = 'round';
    c.strokeStyle = '#64748b';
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

/** Bow, arrow in flight and the target waiting on the right. */
function drawShot(c, t) {
    const appear = part(t, 0, 260);

    if (t < T.impact) {
        c.save();
        c.translate(TARGET_X, TARGET_Y);
        const size = easeOut(appear);
        c.scale(size, size);
        target(c);
        c.restore();
    }

    if (t >= T.release && t < T.impact + 500) {
        const p = part(t, T.release, T.impact);
        // The path so far, as a thin dashed curve that fades after the hit.
        c.save();
        c.globalAlpha = 0.7 * (1 - part(t, T.impact, T.impact + 500));
        c.strokeStyle = '#64748b';
        c.lineWidth = 6;
        c.setLineDash([16, 16]);
        c.beginPath();
        c.moveTo(FROM.x, FROM.y);
        for (let i = 1; i <= 40; i += 1) { const at = path((p * i) / 40); c.lineTo(at.x, at.y); }
        c.stroke();
        c.restore();
        if (p < 1) {
            const at = path(p);
            c.save();
            c.translate(at.x, at.y);
            c.rotate(at.angle);
            c.scale(SHOT_SCALE, SHOT_SCALE);
            c.fillStyle = COLORS.black;
            arrowBack(c); arrowFront(c);
            c.restore();
        }
    }

    const leave = part(t, T.impact + 40, T.impact + 330);
    if (leave < 1) {
        const pulled = easeInOut(part(t, T.draw, T.drawn));
        const since = t - T.release;
        const loose = since >= 0;
        // After the release the string snaps back and trembles.
        const pull = loose ? Math.exp(-since / 22) : pulled;
        const tremble = loose ? Math.sin(since / 9) * 12 * Math.exp(-since / 90) : 0;
        const strain = !loose && t > T.drawn ? Math.sin(t / 11) : 0;
        c.save();
        c.globalAlpha = appear * (1 - leave);
        c.translate(BOW.x, BOW.y);
        c.rotate(AIM);
        c.translate(mix(-30, 0, easeOut(appear)) - 15 * leave + strain, 0);
        drawBow(c, pull, mix(STRING_REST, STRING_DRAWN, pull) + tremble, !loose);
        c.restore();
    }
}

/** Shock wave and the logo parts coming together at their final places. */
function drawLogo(c, t, image, flights) {
    const wave = part(t, T.impact, T.impact + 420);
    if (wave > 0 && wave < 1) {
        c.save();
        c.translate(TARGET_X, TARGET_Y);
        c.globalAlpha = 0.8 * (1 - wave) ** 2;
        const size = 1 + 0.5 * (1 - (1 - wave) ** 3);
        c.scale(size, size);
        target(c);
        c.restore();
    }

    if (t >= T.impact) {
        GLYPHS.forEach(([x, width], i) => {
            const f = flights.glyphs[i];
            const age = t - T.impact;
            const o = offset(f, age);
            const p = easeInOut(part(t, T.impact + 380 + i * 70, T.impact + 1000 + i * 70));
            c.save();
            c.globalAlpha = part(age, 0, 60);
            c.translate(mix(f.x + o.x / flights.scale, x + width / 2, p), mix(f.y + o.y / flights.scale, GLYPH_Y + GLYPH_H / 2, p));
            c.rotate(o.angle * (1 - p));
            c.drawImage(image, x, GLYPH_Y, width, GLYPH_H, -width / 2, -GLYPH_H / 2, width, GLYPH_H);
            c.restore();
        });
    }

    if (t < T.target) return;
    const arrive = part(t, T.arrow, T.landed);
    const hit = t - T.landed;
    const knock = hit > 0 ? Math.sin(hit / 18) * 4 * Math.exp(-hit / 70) : 0;
    c.save();
    c.translate(LOGO.x, LOGO.y);
    c.rotate(-Math.PI / 4);
    c.translate(knock, 0);
    if (arrive === 1) { // the head comes out behind the target
        c.fillStyle = COLORS.black;
        arrowFront(c, 126);
    }
    const size = easeOut(part(t, T.target, T.target + 420));
    c.save();
    c.scale(size, size);
    target(c);
    c.restore();
    if (arrive > 0) {
        c.translate(-260 * (1 - arrive), 0);
        c.globalAlpha = arrive;
        if (arrive === 1) { // the logo has a white edge under the shaft
            c.fillStyle = '#fff';
            c.fillRect(-132, 14, 105, 15.5);
        }
        c.fillStyle = COLORS.black;
        arrowBack(c);
    }
    c.restore();
}

function drawLetters(c, t, left, top, flights) {
    const age = t - T.impact;
    if (age < 0) return;
    c.textAlign = 'center';
    c.textBaseline = 'middle';
    flights.letters.forEach((f) => {
        if (age >= f.life) return;
        const o = offset(f, age);
        c.save();
        c.globalAlpha = 1 - part(age, f.life * 0.6, f.life);
        c.translate(left + f.x * flights.scale + o.x, top + f.y * flights.scale + o.y);
        c.rotate(o.angle);
        c.scale(mix(0.4, 1, part(age, 0, 140)), mix(0.4, 1, part(age, 0, 140)));
        c.font = `${f.style} ${f.size}px Georgia, 'Times New Roman', serif`;
        c.fillStyle = f.color;
        c.fillText(f.char, 0, 0);
        c.restore();
    });
}

const link = document.querySelector('[data-logo]');
const image = link?.querySelector('img');
const root = document.documentElement;
const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
let stop = null; // ends the animation that is playing

function play() {
    stop?.();
    const canvas = document.createElement('canvas');
    const c = canvas.getContext('2d');
    if (!c) { root.classList.remove('logo-intro'); return; }
    const width = root.clientWidth;
    const height = Math.min(window.innerHeight, 460);
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    canvas.className = 'logo-canvas';
    canvas.style.width = `${width}px`;
    canvas.style.height = `${height}px`;
    canvas.setAttribute('aria-hidden', 'true');
    document.body.append(canvas);

    image.style.opacity = '0';
    image.style.animation = 'none';
    root.classList.remove('logo-intro');

    const flights = burst(image.getBoundingClientRect().width / LOGO.width, width < 640);
    let frame;
    let start;
    stop = () => {
        cancelAnimationFrame(frame);
        canvas.remove();
        image.style.opacity = '';
        image.style.animation = '';
        stop = null;
    };
    const tick = (now) => {
        start ??= now;
        const t = now - start;
        if (t >= T.end) { stop(); return; }
        const box = image.getBoundingClientRect();
        const scale = box.width / LOGO.width;
        c.setTransform(dpr, 0, 0, dpr, 0, 0);
        c.clearRect(0, 0, width, height);
        if (t < T.swap) {
            c.save();
            c.translate(box.left, box.top);
            c.scale(scale, scale);
            drawShot(c, t);
            drawLogo(c, t, image, flights);
            c.restore();
        } else {
            image.style.opacity = '';
        }
        drawLetters(c, t, box.left, box.top, flights);
        frame = requestAnimationFrame(tick);
    };
    frame = requestAnimationFrame(tick);
}

if (link && image) {
    // The head of the page adds "logo-intro" when the animation should play on load (see Base.astro).
    if (root.classList.contains('logo-intro')) {
        const begin = () => image.decode().then(play, () => root.classList.remove('logo-intro'));
        if (document.hidden) document.addEventListener('visibilitychange', begin, { once: true });
        else begin();
    }
    // On the home page a click replays it in place. On other pages the link opens the home page, where it plays.
    link.addEventListener('click', (e) => {
        if (!('home' in root.dataset) || calm.matches || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        e.preventDefault();
        window.scrollTo({ top: 0 });
        play();
    });
}
