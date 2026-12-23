import { existsSync } from 'node:fs';
import { join } from 'node:path';

/** The small version of a picture for cards ("/media/news/1.webp" -> "/media/news/1-sm.webp"), if there is one. */
export const small = (path) => {
    if (!path?.startsWith('/')) return path;
    const candidate = path.replace(/\.webp$/, '-sm.webp');
    return candidate !== path && existsSync(join(process.cwd(), 'public', candidate)) ? candidate : path;
};
