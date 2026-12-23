// Search page: looks for the words in search-index.json and lists the matches by section.
const results = document.querySelector('[data-results]');
const base = results.dataset.base.replace(/\/$/, '');
const keyword = (new URLSearchParams(location.search).get('keyword') ?? '').trim();
const LIMIT = 50;

const el = (tag, className, ...children) => {
    const node = document.createElement(tag);
    node.className = className;
    node.append(...children);
    return node;
};

/** The text with every match of the words in <mark>. */
const marked = (text, words) => {
    const pattern = new RegExp(`(${words.map((w) => w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})`, 'gi');
    return text.split(pattern).map((part, i) => (i % 2 ? el('mark', 'rounded bg-brand-100 px-0.5 text-brand-700', part) : part));
};

const snippet = (text, words) => {
    const at = Math.min(...words.map((w) => text.toLowerCase().indexOf(w)).filter((i) => i >= 0));
    if (!Number.isFinite(at)) return '';
    const from = Math.max(0, at - 100);
    return (from ? '…' : '') + text.slice(from, from + 260) + (text.length > from + 260 ? '…' : '');
};

const search = async () => {
    document.querySelectorAll('input[name=keyword]').forEach((input) => { input.value = keyword; });
    const words = keyword.toLowerCase().split(/\s+/);
    const response = await fetch(`${base}/search-index.json`);
    if (!response.ok) throw new Error(`Search index: ${response.status}`);
    const found = (await response.json()).filter((e) => {
        const text = `${e.title} ${e.text}`.toLowerCase();
        return words.every((w) => text.includes(w));
    });

    results.replaceChildren(el('p', 'mt-8 text-sm text-slate-500', `${found.length} result${found.length === 1 ? '' : 's'} for `, el('span', 'font-semibold text-slate-900', `“${keyword}”`)));
    if (!found.length) results.append(el('p', 'mt-8 rounded-xl bg-mist p-6 text-slate-600', 'Nothing found. Try a different word.'));

    for (const [group, items] of Map.groupBy(found, (e) => e.group)) {
        const list = el('ul', 'divide-y divide-slate-100');
        for (const item of items.slice(0, LIMIT)) {
            const link = el('a', 'group block', el('p', 'font-semibold text-slate-900 group-hover:text-brand-600', ...marked(item.title, words)));
            link.href = item.url.startsWith('/') ? base + item.url : item.url;
            const text = snippet(item.text, words);
            if (text) link.append(el('p', 'mt-1 text-sm text-slate-600', ...marked(text, words)));
            list.append(el('li', 'py-4', link));
        }
        const count = items.length > LIMIT ? `first ${LIMIT} of ${items.length}` : items.length;
        results.append(el('section', 'mt-8', el('h2', 'flex items-center justify-between border-b border-slate-200 pb-2 text-lg font-bold', group, el('span', 'text-sm font-normal text-slate-400', String(count))), list));
    }
};

if (keyword) {
    search().catch(() => results.replaceChildren(el('p', 'mt-8 rounded-xl bg-mist p-6 text-slate-600', 'Search is not available right now. Please try again.')));
}
