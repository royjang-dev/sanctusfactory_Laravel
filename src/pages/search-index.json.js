import alumni from '../data/alumni.json';
import associates from '../data/research-associate-professor.json';
import lectures from '../data/lectures.json';
import members from '../data/members.json';
import professor from '../data/professor.json';
import projects from '../data/projects.json';
import research from '../data/research.json';
import software from '../data/software.json';
import videos from '../data/demo-videos.json';
import visiting from '../data/visiting-students.json';
import { boards } from '../lib/boards.js';
import { publicationPages } from '../lib/publications.js';
import { plain } from '../lib/text.js';

const join = (...parts) => parts.flat().filter(Boolean).join(' · ');
const people = (groups, address) => groups.flatMap((g) => g.people.map((p) => ({ group: 'People', title: p.name, url: address, text: join(p.note, g.group, p.researchInterest, p.thesis, p.affiliation) })));
const posts = (board, group) => board.posts.map((p) => ({ group, title: p.title, url: `${board.base}${p.id}/`, text: plain(p.html) }));

/** Everything the search page looks through. */
export const GET = () => {
    const publications = Object.entries(publicationPages).flatMap(([list, page]) =>
        list === 'domestic-conferences' ? [] : page.sections.flatMap((s) => s.groups).flatMap((g) => g.items)
            .map(({ pub }) => ({ group: 'Publications', title: pub.title, url: pub.links?.PDF ?? `/publications/${list}/`, text: join(pub.authors, pub.venue, pub.tags) })));
    const entries = [
        ...posts(boards.news, 'News'),
        ...posts(boards.papers, 'Papers News'),
        ...publications,
        { group: 'People', title: professor.name, url: '/family/', text: join(professor.nameKorean, plain(professor.html), plain(professor.bio.html)) },
        ...people(members, '/family/members/'), ...people(associates, '/family/research-associate-professor/'),
        ...people(visiting, '/family/visiting-students/'), ...people(alumni, '/family/alumni/'),
        ...research.flatMap((a) => a.topics.map((t) => ({ group: 'Research', title: t.title, url: t.html ? `/research/topics/${t.slug}/` : `/research/#${a.id}`, text: plain(t.html) }))),
        ...projects.map((p) => ({ group: 'Projects', title: p.title, url: '/research/projects/', text: p.description ?? '' })),
        ...software.map((s) => ({ group: 'Software', title: s.title, url: '/research/software/', text: join(s.authors, s.venue) })),
        ...videos.map((v) => ({ group: 'Demo Videos', title: v.title, url: '/research/demo-videos/', text: '' })),
        ...lectures.flatMap((g) => g.courses.map((c) => ({ group: 'Lectures', title: `${c.name} ${c.code}`, url: '/lectures/', text: c.terms.join(', ') }))),
        ...posts(boards.activity, 'Activity'),
    ];
    return new Response(JSON.stringify(entries), { headers: { 'Content-Type': 'application/json' } });
};
