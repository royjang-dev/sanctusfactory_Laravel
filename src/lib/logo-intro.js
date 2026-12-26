import { minifySync } from 'rolldown/utils';
import projects from '../data/projects.json';
import conferences from '../data/publications/conferences.json';
import journals from '../data/publications/journals.json';
import code from '../scripts/logo-intro.js?raw';

/** Newest work, shown faintly behind the logo animation: [label, title]. Read from the same JSON files as the pages. */
const short = (title) => (title.length > 120 ? `${title.slice(0, 117).trimEnd()}...` : title);
const papers = (list, n) => [...list].sort((a, b) => b.year - a.year).slice(0, n)
    .map((p) => [(p.badge ?? p.venue.replace(/\s*\(.*/, '')).replace(/\.$/, ''), short(p.title)]);
const year = (p) => Number.parseInt(p.from, 10) || 0;
const newestProjects = [...projects]
    .sort((a, b) => (b.status === 'current') - (a.status === 'current') || year(b) - year(a)).slice(0, 7)
    .map((p) => ['Project', short(p.title)]);

// Mixed, so every part of the screen shows conferences, journals and projects.
const lists = [papers(conferences, 14), papers(journals, 7), newestProjects];
const works = [];
while (lists.some((l) => l.length)) works.push(...lists[0].splice(0, 2), ...lists[1].splice(0, 1), ...lists[2].splice(0, 1));

/** The animation as one small script to put inside the page, so it starts without waiting for another file. */
export const logoIntro = minifySync('logo-intro.js', `((works) => {${code}})(${JSON.stringify(works)})`).code.replaceAll('</', '<\\/');
