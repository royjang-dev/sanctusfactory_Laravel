// Checks every internal link, image and script of the built site (run "npm run build" first).
import { existsSync, readdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';

const dist = 'dist';
const files = readdirSync(dist, { recursive: true }).map(String).filter((f) => f.endsWith('.html'));
const base = readFileSync(join(dist, 'index.html'), 'utf8').match(/<a href="([^"]*)" class="shrink-0" aria-label="U-AIM home"/)[1].replace(/\/$/, '');
const pages = new Map();
const read = (file) => pages.get(file) ?? pages.set(file, readFileSync(file, 'utf8')).get(file);
const problems = new Map();
let checked = 0;

for (const file of files) {
    for (const [, link] of read(join(dist, file)).matchAll(/\s(?:href|src)="([^"]*)"/g)) {
        if (/^(https?:|mailto:|tel:|data:|\/\/)/.test(link)) continue;
        checked += 1;
        const [path, hash] = link.replaceAll('&amp;', '&').split('#');
        let target = join(dist, file);
        let ok = true;
        if (path) {
            ok = path.startsWith(`${base}/`);
            target = join(dist, decodeURIComponent(path.slice(base.length).split('?')[0]));
            if (target.endsWith('/') || target === dist) target = join(target, 'index.html');
            ok &&= existsSync(target);
        }
        if (ok && hash && target.endsWith('.html')) ok = read(target).includes(`id="${hash}"`);
        if (!ok) problems.set(link, [...(problems.get(link) ?? []), file]);
    }
}
for (const [link, where] of problems) console.log(`${link}\n    on ${where[0]}${where.length > 1 ? ` and ${where.length - 1} more` : ''}`);
console.log(`${files.length} pages, ${checked} internal links and files checked, ${problems.size} broken.`);
process.exit(problems.size ? 1 : 0);
