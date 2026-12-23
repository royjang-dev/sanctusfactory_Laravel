import { stat } from 'node:fs/promises';
import sharp from 'sharp';

/**
 * Saves a picture as WebP in two sizes: <target>.webp (at most 1600 px wide) for pages and <target>-sm.webp
 * (640 px) for cards. GIF animations keep moving. Returns the bytes written.
 */
export async function saveImage(source, target) {
    const animated = ((await sharp(source).metadata()).pages ?? 1) > 1;
    const open = () => (animated ? sharp(source, { animated: true, limitInputPixels: false }) : sharp(source).rotate());
    const sizes = animated ? [['', 960, 60], ['-sm', 480, 50]] : [['', 1600, 80], ['-sm', 640, 75]];
    let bytes = 0;
    for (const [suffix, width, quality] of sizes) {
        const file = `${target}${suffix}.webp`;
        await open().resize({ width, withoutEnlargement: true }).webp({ quality }).toFile(file);
        bytes += (await stat(file)).size;
    }
    return bytes;
}
