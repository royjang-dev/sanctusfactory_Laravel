// Prepares a picture for the site.
//   npm run add-image -- "C:\Photos\award.jpg" news/award-2027
// writes public/media/news/award-2027.webp (and a small copy) and prints the address to put in the JSON file.
import { mkdir } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { saveImage } from './images.mjs';

const [source, name] = process.argv.slice(2);
if (!source || !/^[a-z0-9-]+(\/[a-z0-9-]+)*$/.test(name ?? '')) {
    console.error('Usage: npm run add-image -- <picture> <folder/name>   (name: small letters, digits and "-")');
    process.exit(1);
}
const target = join('public/media', name);
await mkdir(dirname(target), { recursive: true });
await saveImage(source, target);
console.log(`Done. Use this address in the JSON file:\n/media/${name}.webp`);
