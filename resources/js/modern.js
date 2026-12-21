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
    };
    const restart = () => { clearInterval(timer); timer = setInterval(() => show(index + 1), 6000); };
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
