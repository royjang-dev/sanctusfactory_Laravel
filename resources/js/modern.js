// Modern theme: header state, mobile menu, search toggle, banner slider, scroll reveal.
const header = document.querySelector('[data-header]');
const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 8);
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

document.querySelectorAll('[data-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.toggle);
        if (!target) return;
        const open = target.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', String(open));
        if (open) target.querySelector('input')?.focus();
    });
});

// Banner slider: [data-slider] > [data-slide]*, optional [data-prev]/[data-next]/[data-dots].
document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const announce = (i) => slider.dispatchEvent(new CustomEvent('slide', { detail: { index: i } }));
    if (slides.length < 2) return;
    const dots = slider.querySelector('[data-dots]');
    let index = 0;
    let timer;
    const show = (i) => {
        index = (i + slides.length) % slides.length;
        slides.forEach((s, k) => {
            s.classList.toggle('opacity-100', k === index);
            s.classList.toggle('opacity-0', k !== index);
            s.setAttribute('aria-hidden', String(k !== index));
        });
        dots?.querySelectorAll('button').forEach((d, k) => d.classList.toggle('is-active', k === index));
        announce(index);
    };
    const restart = () => { clearInterval(timer); timer = setInterval(() => show(index + 1), 8000); };
    slides.forEach((_, k) => {
        if (!dots) return;
        const b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', `Slide ${k + 1}`);
        b.addEventListener('click', () => { show(k); restart(); });
        dots.appendChild(b);
    });
    slider.querySelector('[data-prev]')?.addEventListener('click', () => { show(index - 1); restart(); });
    slider.querySelector('[data-next]')?.addEventListener('click', () => { show(index + 1); restart(); });
    show(0);
    restart();
});

// Fade sections in as they scroll into view.
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    }), { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.reveal').forEach((el) => io.observe(el));
} else {
    document.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
}

// Video boards: play YouTube videos in a lightbox instead of leaving the page.
const videoDialog = document.querySelector('[data-video-dialog]');
if (videoDialog && typeof videoDialog.showModal === 'function') {
    const frame = videoDialog.querySelector('[data-video-frame]');
    const caption = videoDialog.querySelector('[data-video-caption]');
    const close = () => videoDialog.close();
    videoDialog.addEventListener('close', () => { frame.replaceChildren(); });
    videoDialog.addEventListener('click', (e) => { if (e.target === videoDialog) close(); });
    videoDialog.querySelector('[data-video-close]').addEventListener('click', close);
    document.querySelectorAll('[data-video]').forEach((card) => {
        card.addEventListener('click', (e) => {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
            e.preventDefault();
            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(card.dataset.video)}?autoplay=1&rel=0`;
            iframe.title = card.dataset.videoTitle || 'Video';
            iframe.className = 'h-full w-full';
            iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; fullscreen';
            iframe.allowFullscreen = true;
            frame.replaceChildren(iframe);
            caption.textContent = card.dataset.videoTitle || '';
            videoDialog.showModal();
        });
    });
}

// Home banner: replay the "lock-on" corners whenever a new photo comes in.
document.querySelectorAll('[data-aim]').forEach((section) => {
    const lock = section.querySelector('.aim-lock');
    if (!lock) return;
    setTimeout(() => lock.classList.remove('is-aiming'), 300);
    section.addEventListener('slide', () => {
        lock.classList.add('is-aiming');
        requestAnimationFrame(() => requestAnimationFrame(() => lock.classList.remove('is-aiming')));
    });
});

// Trim plain white/black bars that are part of a banner photo, so the photo itself fills the frame.
const trimBars = (img) => {
    const w = 200, h = Math.max(1, Math.round(200 * img.naturalHeight / img.naturalWidth));
    const c = document.createElement('canvas');
    c.width = w; c.height = h;
    const ctx = c.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(img, 0, 0, w, h);
    let d;
    try { d = ctx.getImageData(0, 0, w, h).data; } catch (e) { return; }
    const ref = [d[0], d[1], d[2]];
    const plain = (x, y) => { const i = (y * w + x) * 4; return d[i + 3] < 20 || Math.abs(d[i] - ref[0]) + Math.abs(d[i + 1] - ref[1]) + Math.abs(d[i + 2] - ref[2]) < 36; };
    const col = (x) => { for (let y = 0; y < h; y += 2) if (!plain(x, y)) return false; return true; };
    const row = (y) => { for (let x = 0; x < w; x += 2) if (!plain(x, y)) return false; return true; };
    let l = 0, r = w - 1, t = 0, b = h - 1;
    while (l < r && col(l)) l++;
    while (r > l && col(r)) r--;
    while (t < b && row(t)) t++;
    while (b > t && row(b)) b--;
    if (l + (w - 1 - r) + t + (h - 1 - b) < 4 || r - l < w * 0.3 || b - t < h * 0.3) return;
    const sx = img.naturalWidth / w, sy = img.naturalHeight / h;
    const out = document.createElement('canvas');
    out.width = Math.round((r - l - 1) * sx);
    out.height = Math.round((b - t - 1) * sy);
    out.getContext('2d').drawImage(img, (l + 1) * sx, (t + 1) * sy, out.width, out.height, 0, 0, out.width, out.height);
    const url = out.toDataURL('image/jpeg', 0.9);
    img.closest('[data-thumb]')?.querySelectorAll('.thumb-img').forEach((el) => { el.src = url; });
};
document.querySelectorAll('img[data-trim]').forEach((img) => {
    img.loading = 'eager';
    if (img.complete && img.naturalWidth) trimBars(img); else img.addEventListener('load', () => trimBars(img), { once: true });
});
