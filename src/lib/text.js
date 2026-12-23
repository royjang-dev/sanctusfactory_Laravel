const entities = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ' };

/** Plain text of a piece of HTML. */
export const plain = (html) =>
    (html ?? '')
        .replace(/<[^>]+>/g, ' ')
        .replace(/&#(\d+);/g, (_, n) => String.fromCodePoint(Number(n)))
        .replace(/&(\w+);/g, (m, n) => entities[n] ?? m)
        .replace(/\s+/g, ' ')
        .trim();

export const excerpt = (html, length = 200) => {
    const text = plain(html);
    return text.length > length ? text.slice(0, length).trimEnd() + '…' : text;
};

const day = (date, options) => new Date(`${date}T00:00:00Z`).toLocaleDateString('en-US', { timeZone: 'UTC', ...options });
export const shortDate = (date) => day(date, { year: 'numeric', month: 'short', day: 'numeric' });
export const longDate = (date) => day(date, { year: 'numeric', month: 'long', day: 'numeric' });

export const initials = (name) =>
    name.split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0].toUpperCase()).join('');
