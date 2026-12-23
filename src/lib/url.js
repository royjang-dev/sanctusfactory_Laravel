const base = import.meta.env.BASE_URL.replace(/\/$/, '');

/** Adds the site's base path to an internal address ("/news/" -> "/u-aim/news/"). Other links pass through. */
export const url = (path) => (path && path.startsWith('/') && !path.startsWith('//') ? base + path : path);

/** The same for every link and image inside a piece of HTML. */
export const html = (text) => (text ?? '').replace(/(\s(?:href|src)=")\/(?!\/)/g, `$1${base}/`);

export const isExternal = (link) => /^https?:\/\//.test(link ?? '');

/** Attributes for a link that may lead to another site. */
export const linkTo = (link) => (isExternal(link) ? { href: link, target: '_blank', rel: 'noopener' } : { href: url(link) });
