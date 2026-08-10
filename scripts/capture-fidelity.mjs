import { chromium } from '@playwright/test';
import fs from 'node:fs/promises';
import path from 'node:path';

const prototypeBase = process.env.SF_PROTOTYPE_URL || 'http://127.0.0.1:8013/ui_kits/website/index.html';
const productionBase = process.env.SF_PRODUCTION_URL || 'http://127.0.0.1:8012';
const outputRoot = path.resolve('storage/app/fidelity');
const locale = process.env.SF_LOCALE || 'fr';
const viewportWidths = (process.env.SF_VIEWPORTS || '390,768,1024,1280,1440')
    .split(',')
    .map(Number)
    .filter(Boolean);
const requestedPages = new Set((process.env.SF_PAGES || '').split(',').filter(Boolean));

const pages = [
    { name: 'home', production: '/' },
    { name: 'products', production: '/products', prototype: ['#/products'] },
    { name: 'product-detail', production: '/products/naturelles', prototype: ['#/product-naturelles'] },
    { name: 'about', production: '/about', prototype: ['#/about'] },
    { name: 'partners', production: '/partners', prototype: ['#/partners'] },
    { name: 'blog', production: '/blog', prototype: ['#/blog'] },
    { name: 'article', production: '/blog/noix-de-cajou-naturelles-la-purete-a-letat-brut', prototype: ['#/blog', '#/article-noix-de-cajou-naturelles-la-purete-a-letat-brut'] },
    { name: 'contact', production: '/contact', prototype: ['#/contact'] },
    { name: 'distributor', production: '/partners/become-distributor' },
    { name: 'export', production: '/export-distribution', prototype: ['#/export'] },
    { name: 'legal', production: '/privacy-policy' },
].filter((entry) => requestedPages.size === 0 || requestedPages.has(entry.name));

const selectors = {
    root: 'html',
    body: 'body',
    announcement: '.sf-announce',
    header: '.sf-header__inner',
    logo: '.sf-header img',
    navigation: '.sf-header__link',
    heroTitle: 'main h1',
    sectionTitle: '.sf-section-heading__title',
    button: '.sf-btn',
    card: '.sf-card',
    input: '.sf-input',
    footer: '.sf-footer',
};

async function inspect(page) {
    return page.evaluate((entries) => {
        const properties = [
            'fontFamily', 'fontSize', 'fontWeight', 'lineHeight', 'letterSpacing',
            'color', 'backgroundColor', 'width', 'maxWidth', 'height', 'minHeight',
            'paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft', 'gap',
            'borderRadius', 'borderColor', 'boxShadow',
        ];
        const result = {
            viewport: { width: innerWidth, height: innerHeight },
            document: { width: document.documentElement.scrollWidth, height: document.documentElement.scrollHeight },
            fonts: Array.from(document.fonts).map((font) => ({ family: font.family, weight: font.weight, status: font.status })),
            tokens: {},
            elements: {},
        };
        const rootStyle = getComputedStyle(document.documentElement);
        for (const token of [
            '--brand-forest', '--brand-fresh-green', '--sf-gold-500', '--background-primary',
            '--text-primary', '--border-subtle', '--container-max', '--gutter-desktop',
            '--section-y-desktop', '--radius-card', '--control-height-md', '--font-sans', '--font-display',
        ]) result.tokens[token] = rootStyle.getPropertyValue(token).trim();
        for (const [name, selector] of Object.entries(entries)) {
            const element = document.querySelector(selector);
            if (!element) continue;
            const style = getComputedStyle(element);
            result.elements[name] = Object.fromEntries(properties.map((property) => [property, style[property]]));
        }
        return result;
    }, selectors);
}

async function loadLazyMedia(page) {
    await page.evaluate(async () => {
        const step = Math.max(500, Math.floor(innerHeight * 0.8));
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            scrollTo(0, y);
            await new Promise((resolve) => setTimeout(resolve, 60));
        }
        const images = Array.from(document.images);
        for (const image of images.filter((element) => !element.complete || element.naturalWidth === 0)) {
            image.scrollIntoView({ block: 'center' });
            await new Promise((resolve) => setTimeout(resolve, 80));
        }
        await Promise.race([
            Promise.all(images.map((image) => image.decode().catch(() => undefined))),
            new Promise((resolve) => setTimeout(resolve, 3000)),
        ]);
        if (document.activeElement instanceof HTMLElement) document.activeElement.blur();
        scrollTo(0, 0);
        await new Promise((resolve) => setTimeout(resolve, 120));
    });
}

async function openPrototype(page, routeSteps = []) {
    page.on('pageerror', (error) => process.stderr.write(`[prototype page error] ${error.message}\n`));
    page.on('requestfailed', (request) => process.stderr.write(`[prototype request failed] ${request.url()} ${request.failure()?.errorText || ''}\n`));
    await page.route('**/ui_kits/website/index.html', async (route) => {
        const response = await route.fetch();
        const body = (await response.text()).replace(/\s+integrity="[^"]+"/g, '');
        await route.fulfill({ response, body });
    });
    await page.goto(prototypeBase, { waitUntil: 'networkidle' });
    await page.waitForFunction(() => window.Home && document.querySelector('.sf-header'));
    for (const href of routeSteps) {
        const link = page.locator(`a[href="${href}"]`).first();
        await link.waitFor({ state: 'attached' });
        // The Site Kit keeps the desktop navigation mounted at narrow widths.
        // A DOM click exercises its React route handler without depending on visibility.
        await link.evaluate((element) => element.click());
        await page.waitForTimeout(200);
    }
    if (locale !== 'fr') {
        const label = locale === 'ar' ? 'العربية' : 'EN';
        const option = page.getByText(label, { exact: true }).first();
        await option.waitFor({ state: 'attached' });
        await option.evaluate((element) => element.click());
        await page.waitForTimeout(200);
    }
    await page.evaluate(async () => { await document.fonts.ready; });
}

async function openProduction(page, route) {
    await page.goto(`${productionBase}${route}?lang=${locale}`, { waitUntil: 'networkidle' });
    await page.evaluate(async () => { await document.fonts.ready; });
}

await fs.mkdir(outputRoot, { recursive: true });
const browser = await chromium.launch();

try {
    for (const width of viewportWidths) {
        const viewport = { width, height: width <= 390 ? 844 : width <= 768 ? 1024 : 1000 };
        for (const entry of pages) {
            for (const target of ['prototype', 'production']) {
                if (target === 'prototype' && !entry.prototype && entry.name !== 'home') continue;
                const localizedTarget = locale === 'fr' ? target : `${target}-${locale}`;
                const directory = path.join(outputRoot, localizedTarget, String(width));
                await fs.mkdir(directory, { recursive: true });
                const context = await browser.newContext({ viewport });
                const page = await context.newPage();
                if (target === 'prototype') await openPrototype(page, entry.prototype || []);
                else await openProduction(page, entry.production);
                await loadLazyMedia(page);
                await page.screenshot({
                    path: path.join(directory, `${entry.name}.png`),
                    fullPage: true,
                    // Fixed focus/sticky UI can be duplicated by Chromium's tiled full-page capture.
                    style: '.sf-skip-link{display:none!important}.sf-header{position:relative!important}',
                });
                const computed = await inspect(page);
                await fs.writeFile(path.join(directory, `${entry.name}.json`), `${JSON.stringify(computed, null, 2)}\n`);
                await context.close();
            }
        }
    }
} finally {
    await browser.close();
}
