import research from '../data/research.json';
import { boards } from '../lib/boards.js';
import { nav } from '../lib/nav.js';
import { publicationPages } from '../lib/publications.js';
import { url } from '../lib/url.js';

export const GET = ({ site }) => {
    const paths = new Set([
        '/', '/family/bio/',
        ...nav.flatMap((item) => [item.url, ...(item.children ?? []).map((c) => c.url)]).filter((u) => u?.startsWith('/')),
        ...Object.keys(publicationPages).map((list) => `/publications/${list}/`),
        ...research.flatMap((a) => a.topics.filter((t) => t.html).map((t) => `/research/topics/${t.slug}/`)),
        ...Object.values(boards).flatMap((b) => b.posts.map((p) => `${b.base}${p.id}/`)),
    ]);
    const body = [...paths].map((p) => `<url><loc>${new URL(url(p), site)}</loc></url>`).join('\n');
    return new Response(`<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${body}\n</urlset>\n`, { headers: { 'Content-Type': 'application/xml' } });
};
