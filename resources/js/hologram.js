// Home banner "hologram": each banner photo is turned into a cloud of glowing
// points with depth taken from its brightness, drawn with plain WebGL (no
// libraries, so it stays small and works on Gabia's static hosting). Between
// slides the points fly into a slowly spinning sphere and re-form as the next
// photo. The pointer tilts the cloud in 3D. If WebGL is missing or the visitor
// prefers reduced motion, nothing here runs and the normal photo slider stays.

const VERT = `
attribute vec2 aGrid;      // grid position, -0.5..0.5
attribute vec4 aCol;       // photo colour + alpha (0 outside the photo)
attribute vec3 aSphere;    // position on the sphere
attribute float aRnd;
uniform vec2 uSize;        // photo size in world units
uniform float uDepth, uTime, uMorph, uAspect, uPx, uCam, uOffset;
uniform vec2 uRot;
varying vec4 vCol;

vec3 rotY(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(c * p.x + s * p.z, p.y, -s * p.x + c * p.z); }
vec3 rotX(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(p.x, c * p.y - s * p.z, s * p.y + c * p.z); }

void main() {
    float lum = dot(aCol.rgb, vec3(0.299, 0.587, 0.114));
    vec3 img = vec3(aGrid * uSize, (lum - 0.5) * uDepth);
    img.z += 0.035 * sin(img.x * 3.0 + uTime * 1.1) * cos(img.y * 2.4 + uTime * 0.7);

    vec3 sph = rotY(aSphere, uTime * 0.25);
    float m = smoothstep(0.0, 1.0, clamp(uMorph * 1.25 - aRnd * 0.25, 0.0, 1.0));
    vec3 p = mix(img, sph, m);
    float fly = sin(m * 3.14159);
    p += fly * 0.22 * vec3(sin(aRnd * 41.0 + uTime), cos(aRnd * 29.0 + uTime * 1.3), sin(aRnd * 17.0 + uTime * 0.8));

    p = rotX(rotY(p, uRot.x), uRot.y);
    float k = uCam / (uCam - p.z);
    gl_Position = vec4((p.x * k + uOffset) / uAspect, p.y * k, 0.0, 1.0);
    gl_PointSize = uPx * k * mix(1.0, 0.75, m);

    // Hologram tint: photo colour pulled toward blue/cyan, with a scan band sweeping down.
    vec3 holo = mix(vec3(0.35, 0.30, 0.95), vec3(0.30, 0.95, 1.0), smoothstep(0.15, 0.85, lum));
    vec3 photo = mix(aCol.rgb, holo, 0.38) * (0.75 + 0.8 * lum);
    vec3 dots = mix(mix(vec3(0.55, 0.42, 1.0), vec3(0.25, 0.85, 0.85), step(0.5, fract(aRnd * 7.0))), vec3(0.35, 0.6, 1.0), step(0.8, aRnd));
    float sweep = mod(uTime * 0.35, 2.6) - 1.3;
    float band = exp(-pow((img.y / max(uSize.y, 0.001) * 2.0 + sweep) * 6.0, 2.0)) * (1.0 - m);
    float flicker = 0.92 + 0.08 * sin(uTime * 9.0 + aRnd * 60.0);
    vCol = vec4((mix(photo, dots, m) + band * 0.5) * flicker, mix(aCol.a, 1.0, m));
}`;

const FRAG = `
precision mediump float;
varying vec4 vCol;
void main() {
    float d = length(gl_PointCoord - 0.5);
    float a = smoothstep(0.5, 0.2, d) * vCol.a;
    if (a < 0.01) discard;
    gl_FragColor = vec4(vCol.rgb * a, a);
}`;

const ease = (t) => (t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

function compile(gl, type, src) {
    const s = gl.createShader(type);
    gl.shaderSource(s, src);
    gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(s));
    return s;
}

// Find the photo inside plain-colour borders (some banners are pillarboxed
// with white or black bars), so the bars don't become flat glowing panels.
function contentBox(img) {
    const w = 240, h = Math.max(1, Math.round(240 * img.naturalHeight / img.naturalWidth));
    const c = document.createElement('canvas');
    c.width = w; c.height = h;
    const ctx = c.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(img, 0, 0, w, h);
    const d = ctx.getImageData(0, 0, w, h).data;
    const at = (x, y) => { const i = (y * w + x) * 4; return [d[i], d[i + 1], d[i + 2], d[i + 3]]; };
    const ref = at(0, 0);
    const plain = (px) => px[3] < 20 || Math.abs(px[0] - ref[0]) + Math.abs(px[1] - ref[1]) + Math.abs(px[2] - ref[2]) < 36;
    const colPlain = (x) => { for (let y = 0; y < h; y += 2) if (!plain(at(x, y))) return false; return true; };
    const rowPlain = (y) => { for (let x = 0; x < w; x += 2) if (!plain(at(x, y))) return false; return true; };
    let l = 0, r = w - 1, t = 0, b = h - 1;
    while (l < r && colPlain(l)) l++;
    while (r > l && colPlain(r)) r--;
    while (t < b && rowPlain(t)) t++;
    while (b > t && rowPlain(b)) b--;
    if ((r - l) < w * 0.3 || (b - t) < h * 0.3) return { x: 0, y: 0, w: img.naturalWidth, h: img.naturalHeight };
    const sx = img.naturalWidth / w, sy = img.naturalHeight / h;
    return { x: l * sx, y: t * sy, w: (r - l + 1) * sx, h: (b - t + 1) * sy };
}

function loadImage(src) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.decoding = 'async';
        img.onload = () => resolve(img);
        img.onerror = reject;
        img.src = src;
    });
}

export function startHologram(section) {
    const canvas = section.querySelector('[data-holo]');
    const sources = [...section.querySelectorAll('[data-slide] img')].map((i) => i.currentSrc || i.src);
    if (!canvas || !sources.length) return null;

    const gl = canvas.getContext('webgl', { antialias: false, alpha: true, premultipliedAlpha: true, powerPreference: 'low-power' });
    if (!gl) return null;

    const prog = gl.createProgram();
    gl.attachShader(prog, compile(gl, gl.VERTEX_SHADER, VERT));
    gl.attachShader(prog, compile(gl, gl.FRAGMENT_SHADER, FRAG));
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return null;
    gl.useProgram(prog);

    const small = window.innerWidth < 1024;
    const cols = small ? 170 : 260;
    let rows = 0, n = 0, gridAspect = 16 / 9, colLoc = -1;
    const u = {};
    for (const name of ['uSize', 'uDepth', 'uTime', 'uMorph', 'uAspect', 'uPx', 'uCam', 'uRot', 'uOffset']) u[name] = gl.getUniformLocation(prog, name);

    const attr = (name, data, size) => {
        const buf = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buf);
        gl.bufferData(gl.ARRAY_BUFFER, data, gl.STATIC_DRAW);
        const loc = gl.getAttribLocation(prog, name);
        gl.enableVertexAttribArray(loc);
        gl.vertexAttribPointer(loc, size, gl.FLOAT, false, 0, 0);
    };

    // The point grid takes the first photo's shape; later photos are fitted into it.
    const setupGrid = (aspectOfPhoto) => {
        gridAspect = Math.min(Math.max(aspectOfPhoto, 1), 3);
        rows = Math.round(cols / gridAspect);
        n = cols * rows;
        const grid = new Float32Array(n * 2);
        const sphere = new Float32Array(n * 3);
        const rnd = new Float32Array(n);
        const golden = Math.PI * (3 - Math.sqrt(5));
        for (let i = 0; i < n; i++) {
            const c = i % cols, r = Math.floor(i / cols);
            grid[i * 2] = (c + 0.5) / cols - 0.5;
            grid[i * 2 + 1] = 0.5 - (r + 0.5) / rows;
            // Shuffle which point goes where on the sphere so the morph swirls.
            const j = (i * 7919) % n;
            const y = 1 - (j / (n - 1)) * 2;
            const rad = Math.sqrt(1 - y * y);
            const th = golden * j;
            sphere[i * 3] = Math.cos(th) * rad * 0.8;
            sphere[i * 3 + 1] = y * 0.8;
            sphere[i * 3 + 2] = Math.sin(th) * rad * 0.8;
            const h = Math.sin(i * 12.9898) * 43758.5453;
            rnd[i] = h - Math.floor(h);
        }
        attr('aGrid', grid, 2);
        attr('aSphere', sphere, 3);
        attr('aRnd', rnd, 1);
        colLoc = gl.getAttribLocation(prog, 'aCol');
        gl.enableVertexAttribArray(colLoc);
        sampler.width = cols;
        sampler.height = rows;
    };

    // Per-slide colour buffers: the photo drawn "contain" into the grid.
    const sampler = document.createElement('canvas');
    const sctx = sampler.getContext('2d', { willReadFrequently: true });
    const slides = sources.map(() => null);
    const build = async (k) => {
        if (slides[k]) return slides[k];
        const img = await loadImage(sources[k]);
        const box = contentBox(img);
        const ia = box.w / box.h;
        if (!n) setupGrid(ia);
        let w = cols, h = rows;
        if (ia > gridAspect) h = cols / ia; else w = rows * ia;
        sctx.clearRect(0, 0, cols, rows);
        sctx.drawImage(img, box.x, box.y, box.w, box.h, (cols - w) / 2, (rows - h) / 2, w, h);
        const px = sctx.getImageData(0, 0, cols, rows).data;
        const col = new Float32Array(n * 4);
        for (let i = 0; i < n * 4; i++) col[i] = px[i] / 255;
        const buf = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buf);
        gl.bufferData(gl.ARRAY_BUFFER, col, gl.STATIC_DRAW);
        slides[k] = { buf };
        return slides[k];
    };

    gl.disable(gl.DEPTH_TEST);
    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

    let aspect = 1, width = 0, height = 0;
    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = Math.max(1, Math.round(width * dpr));
        canvas.height = Math.max(1, Math.round(height * dpr));
        gl.viewport(0, 0, canvas.width, canvas.height);
        aspect = width / Math.max(height, 1);
    };
    resize();
    window.addEventListener('resize', resize);

    // Pointer tilt (eased) plus a slow idle sway.
    const tilt = { x: 0, y: 0, tx: 0, ty: 0 };
    section.addEventListener('pointermove', (e) => {
        const r = section.getBoundingClientRect();
        tilt.tx = ((e.clientX - r.left) / r.width - 0.5) * 0.7;
        tilt.ty = ((e.clientY - r.top) / r.height - 0.5) * 0.35;
    });
    section.addEventListener('pointerleave', () => { tilt.tx = 0; tilt.ty = 0; });

    let current = null;      // slide being shown
    let morph = 1;           // start as a sphere, then form the first photo
    let anim = null;         // { from, to, start, dur, then }
    let pending = 0;

    const animate = (to, dur, then) => { anim = { from: morph, to, start: performance.now(), dur, then }; };
    const goTo = async (k) => {
        pending = k;
        const slide = await build(k).catch(() => null);
        if (!slide || pending !== k) return;
        const reform = () => { current = slide; animate(0, 1500); };
        if (!current) reform(); else animate(1, 900, reform);
    };

    let running = true, raf = 0, visible = true;
    const t0 = performance.now();
    const frame = (now) => {
        raf = 0;
        if (!running) return;
        if (anim) {
            const t = Math.min(1, (now - anim.start) / anim.dur);
            morph = anim.from + (anim.to - anim.from) * ease(t);
            if (t >= 1) { const then = anim.then; anim = null; then?.(); }
        }
        tilt.x += (tilt.tx - tilt.x) * 0.05;
        tilt.y += (tilt.ty - tilt.y) * 0.05;
        const time = (now - t0) / 1000;

        // Wide screens: the cloud sits on the right, captions on the left (see modern.css).
        // Narrow screens: centred behind the captions.
        const split = width >= 1024;
        const offset = split ? aspect * 0.4 : 0;
        let sh = split ? 1.35 : 1.2, sw = sh * gridAspect;
        const maxW = aspect * 2 * (split ? 0.46 : 0.92);
        if (sw > maxW) { sw = maxW; sh = sw / gridAspect; }

        gl.clearColor(0, 0, 0, 0);
        gl.clear(gl.COLOR_BUFFER_BIT);
        if (current) {
            gl.bindBuffer(gl.ARRAY_BUFFER, current.buf);
            gl.vertexAttribPointer(colLoc, 4, gl.FLOAT, false, 0, 0);
            gl.uniform2f(u.uSize, sw, sh);
            gl.uniform1f(u.uDepth, sh * 0.28);
            gl.uniform1f(u.uTime, time);
            gl.uniform1f(u.uMorph, morph);
            gl.uniform1f(u.uAspect, aspect);
            gl.uniform1f(u.uOffset, offset);
            gl.uniform1f(u.uCam, 5.0);
            gl.uniform1f(u.uPx, (sw / cols) * (canvas.height / 2) * 1.6);
            gl.uniform2f(u.uRot, (split ? -0.28 : 0) + tilt.x + Math.sin(time * 0.3) * 0.1, 0.06 + tilt.y + Math.sin(time * 0.21) * 0.04);
            gl.drawArrays(gl.POINTS, 0, n);
        }
        if (visible && !document.hidden) raf = requestAnimationFrame(frame);
    };
    const wake = () => { if (!raf && running && visible && !document.hidden) raf = requestAnimationFrame(frame); };

    new IntersectionObserver(([e]) => { visible = e.isIntersecting; wake(); }).observe(section);
    document.addEventListener('visibilitychange', wake);
    section.addEventListener('slide', (e) => goTo(e.detail.index));

    goTo(0);
    wake();

    return {
        stop() { running = false; if (raf) cancelAnimationFrame(raf); raf = 0; },
        start() { running = true; wake(); },
    };
}
