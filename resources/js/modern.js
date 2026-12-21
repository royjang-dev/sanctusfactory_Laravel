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

// Home banner hologram (resources/js/hologram.js), loaded only where it's used.
// Skipped for reduced motion or data saver; the photo slider is the fallback.
const holoSection = document.querySelector('[data-holo-section]');
const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData;
if (holoSection && !calm) {
    import('./hologram.js').then(({ startHologram }) => {
        let holo = null;
        try { holo = startHologram(holoSection); } catch (e) { holo = null; }
        if (!holo) return;
        const toggle = holoSection.querySelector('[data-holo-toggle]');
        const set = (on) => {
            holoSection.classList.toggle('holo-active', on);
            on ? holo.start() : holo.stop();
            if (toggle) {
                toggle.setAttribute('aria-pressed', String(on));
                toggle.querySelector('[data-holo-label]').textContent = on ? 'Photo view' : '3D view';
            }
            try { localStorage.setItem('uaim-holo', on ? '1' : '0'); } catch (e) { /* private mode */ }
        };
        let saved = null;
        try { saved = localStorage.getItem('uaim-holo'); } catch (e) { /* private mode */ }
        toggle?.classList.remove('hidden');
        toggle?.addEventListener('click', () => set(!holoSection.classList.contains('holo-active')));
        set(saved !== '0');
    });
}
