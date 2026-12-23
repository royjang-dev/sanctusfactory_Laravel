// Header state, mobile menu, search toggle, banner slider, scroll reveal, video player, publication filters, announcements.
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

// Publications: switch between years, journals and conferences and filter by topic. The choice is kept in the
// address (?type=J&tag=...), so a filtered list can be shared.
const list = document.querySelector('[data-publications]');
if (list) {
    const items = [...list.querySelectorAll('[data-pub]')];
    const read = () => {
        const params = new URLSearchParams(location.search);
        const type = ['J', 'C'].includes(params.get('type')) ? params.get('type') : 'Y';
        return { type, tag: params.get('tag') ?? '' };
    };
    const apply = ({ type, tag }) => {
        const chip = [...document.querySelectorAll('[data-tag]')].find((b) => b.dataset.tag.toLowerCase() === tag.toLowerCase());
        const wanted = tag ? (chip?.dataset.tags.split('|') ?? [tag.toLowerCase()]) : null;
        const shown = items.filter((li) => {
            const tags = li.dataset.tags.split('|');
            const ok = (type === 'Y' || li.dataset.pub === type) && (!wanted || wanted.some((t) => tags.includes(t)));
            li.hidden = !ok;
            return ok;
        });
        const left = { C: 0, J: 0 };
        shown.forEach((li) => { left[li.dataset.pub] += 1; });
        shown.forEach((li) => { li.querySelector('[data-number]').textContent = li.dataset.pub + left[li.dataset.pub]--; });
        list.querySelectorAll('[data-year]').forEach((g) => { g.hidden = !g.querySelector('[data-pub]:not([hidden])'); });
        document.querySelector('[data-count]').textContent = shown.length;
        document.querySelectorAll('[data-type]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.type === type)));
        document.querySelectorAll('[data-tag]').forEach((b) => b.setAttribute('aria-pressed', String(b === chip || (!tag && !b.dataset.tag))));
    };
    const go = (change) => {
        const next = { ...read(), ...change };
        const params = new URLSearchParams();
        if (next.type !== 'Y') params.set('type', next.type);
        if (next.tag) params.set('tag', next.tag);
        history.replaceState(null, '', params.size ? `?${params}` : location.pathname);
        apply(next);
    };
    document.querySelectorAll('[data-type]').forEach((b) => b.addEventListener('click', () => go({ type: b.dataset.type })));
    document.querySelectorAll('[data-tag]').forEach((b) => b.addEventListener('click', () => go({ tag: b.dataset.tag })));
    if (location.search) apply(read());
}

// Home page announcements: shown between their two dates until the visitor closes them.
const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
document.querySelectorAll('[data-popup]').forEach((popup) => {
    const key = `popup-${popup.dataset.popup}`;
    if (today < popup.dataset.from || today > popup.dataset.until || localStorage.getItem(key) === today) return;
    popup.hidden = false;
    popup.querySelector('[data-popup-close]').addEventListener('click', () => { popup.hidden = true; localStorage.setItem(key, today); });
});
