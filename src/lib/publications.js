import bookChapters from '../data/publications/book-chapters.json';
import conferences from '../data/publications/conferences.json';
import domesticConferences from '../data/publications/domestic-conferences.json';
import domesticJournals from '../data/publications/domestic-journals.json';
import domesticPatents from '../data/publications/domestic-patents.json';
import journals from '../data/publications/journals.json';
import majorAi from '../data/publications/major-ai.json';
import patents from '../data/publications/patents.json';
import softwares from '../data/publications/softwares.json';

export const allPublications = [
    ...majorAi, ...conferences, ...journals, ...patents, ...domesticConferences,
    ...domesticJournals, ...domesticPatents, ...bookChapters, ...softwares,
];

/** Numbers entries "C12", "C11"... from the total down, separately for each letter. */
const numbered = (entries) => {
    const left = {};
    for (const e of entries) left[e.letter] = (left[e.letter] ?? 0) + 1;
    return entries.map((e) => ({ ...e, number: `${e.letter}${left[e.letter]--}` }));
};
const as = (list, letter) => list.map((pub) => ({ pub, letter }));
const plain = (list) => list.map((pub) => ({ pub }));

/** Groups entries under their year, newest first. */
const byYear = (entries) => {
    const sorted = entries.filter((e) => e.pub.year).sort((a, b) => b.pub.year - a.pub.year);
    const groups = new Map();
    for (const e of numbered(sorted)) groups.set(e.pub.year, [...(groups.get(e.pub.year) ?? []), e]);
    return [...groups].map(([year, items]) => ({ year, items }));
};
const one = (entries) => [{ year: null, items: entries }];

/** Publication pages: address, banner title, International/Domestic switch and sections. */
export const publicationPages = {
    international: {
        title: 'International Conferences/Journals', pair: ['international', 'domestic'], filters: true,
        sections: [{ groups: byYear([...as(conferences, 'C'), ...as(journals, 'J')]) }],
    },
    domestic: {
        title: 'Domestic Conferences/Journals', pair: ['international', 'domestic'],
        sections: [
            { heading: 'Domestic Conferences', groups: one(numbered(as(domesticConferences, 'C'))) },
            { heading: 'Domestic Journals', groups: one(numbered(as(domesticJournals, 'J'))) },
        ],
    },
    'top-tier': {
        title: 'International Conferences', pair: ['top-tier', 'domestic-conferences'],
        sections: [{ groups: byYear(majorAi.map((pub) => ({ pub, letter: pub.kind === 'journal' ? 'J' : 'C' }))) }],
    },
    'domestic-conferences': {
        title: 'Domestic Conferences', pair: ['top-tier', 'domestic-conferences'], sections: [{ groups: one(plain(domesticConferences)) }],
    },
    patents: { title: 'International Patents', pair: ['patents', 'domestic-patents'], sections: [{ groups: one(plain(patents)) }] },
    'domestic-patents': { title: 'Domestic Patents', pair: ['patents', 'domestic-patents'], sections: [{ groups: one(plain(domesticPatents)) }] },
    'book-chapters': { title: 'Book Chapters', sections: [{ groups: one(plain(bookChapters)) }] },
    softwares: { title: 'Softwares', sections: [{ groups: one(plain(softwares)) }] },
};
