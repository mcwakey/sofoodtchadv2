import { mkdir, readdir } from 'node:fs/promises';
import path from 'node:path';
import sharp from 'sharp';

const sourceDir = path.resolve('public/assets/photography');
const outputDir = path.join(sourceDir, 'optimized');
const widths = [480, 768, 1200, 1800];
const supported = new Set(['.jpg', '.jpeg', '.png']);

await mkdir(outputDir, { recursive: true });

for (const entry of await readdir(sourceDir, { withFileTypes: true })) {
    if (!entry.isFile() || !supported.has(path.extname(entry.name).toLowerCase())) {
        continue;
    }

    const input = path.join(sourceDir, entry.name);
    const basename = path.parse(entry.name).name;
    const metadata = await sharp(input).metadata();

    for (const width of widths.filter((candidate) => candidate <= (metadata.width ?? candidate))) {
        await sharp(input)
            .rotate()
            .resize({ width, withoutEnlargement: true })
            .webp({ quality: 82, effort: 5 })
            .toFile(path.join(outputDir, `${basename}-${width}.webp`));
    }
}

