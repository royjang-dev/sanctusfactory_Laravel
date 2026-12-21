// Modern theme: sticky header shadow, mobile menu, search overlay.
const header = document.querySelector('[data-header]');
const onScroll = () => header?.classList.toggle('shadow-md', window.scrollY > 8);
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

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.getElementById('site-search')?.classList.add('hidden');
});
