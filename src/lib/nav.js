import site from '../data/site.json';

/** Main menu: label, address, key (used to highlight the current page) and submenu. */
export const nav = [
    { label: 'Family', url: '/family/', key: 'family', children: [
        { label: 'Professor', url: '/family/', key: 'family.professor' },
        { label: 'Members', url: '/family/members/', key: 'family.members' },
        { label: 'Research Associate Professor', url: '/family/research-associate-professor/', key: 'family.research-associate-professor' },
        { label: 'Visiting Students', url: '/family/visiting-students/', key: 'family.visiting-students' },
        { label: 'Alumni', url: '/family/alumni/', key: 'family.alumni' },
        { label: 'Activity', url: '/family/activity/', key: 'family.activity' },
    ] },
    { label: 'Research', url: '/research/', key: 'research', children: [
        { label: 'Research Areas', url: '/research/', key: 'research.areas' },
        { label: 'Projects', url: '/research/projects/', key: 'research.projects' },
        { label: 'Demo Videos', url: '/research/demo-videos/', key: 'research.demo-videos' },
        { label: 'Related Links', url: '/research/related-links/', key: 'research.related-links' },
        { label: 'Software', url: '/research/software/', key: 'research.software' },
    ] },
    { label: 'Publications', url: '/publications/international/', key: 'publications', children: [
        { label: 'Conferences/Journals', url: '/publications/international/', key: 'publications.international', also: ['publications.domestic'] },
        { label: 'Top-tier (H5 index > 200) Conference', url: '/publications/top-tier/', key: 'publications.top-tier', also: ['publications.domestic-conferences'] },
        { label: 'Patents', url: '/publications/patents/', key: 'publications.patents', also: ['publications.domestic-patents'] },
        { label: 'Book Chapters', url: '/publications/book-chapters/', key: 'publications.book-chapters' },
        { label: 'Softwares', url: '/publications/softwares/', key: 'publications.softwares' },
        { label: 'Papers News', url: '/publications/papers/', key: 'publications.papers' },
    ] },
    { label: 'News', url: '/news/', key: 'news' },
    { label: 'Lectures', url: '/lectures/', key: 'lectures' },
    // Not clickable until "intranetUrl" in site.json has the address of the lab server.
    { label: 'Intranet', url: site.intranetUrl || null, key: 'intranet' },
];

export const isActive = (current, item) =>
    [item.key, ...(item.also ?? [])].some((k) => current === k || current?.startsWith(`${k}.`));
