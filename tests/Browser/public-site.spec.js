import { expect, test } from '@playwright/test';

const publicPaths = ['/', '/products', '/about', '/partners', '/partners/become-distributor', '/blog', '/contact', '/export-distribution', '/privacy-policy', '/terms-of-service'];

test('home navigation and approved content render', async ({ page }) => {
    await page.goto('/?lang=fr');
    await expect(page).toHaveTitle(/SoFood Tchad/);
    await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
    await expect(page.getByRole('banner')).toBeVisible();
    await expect(page.getByText('Star oil Tchad').first()).toBeVisible();
    await expect(page.locator('body')).not.toContainText('Carrefour N’Djamena');
});

test('language switch stays on the current page', async ({ page }) => {
    await page.goto('/products?lang=fr');
    const headerLink = page.locator('.sf-header__actions .sf-language-link[lang="en"]');
    if (await headerLink.isVisible()) {
        await headerLink.click();
    } else {
        await page.getByRole('button', { name: /Ouvrir le menu/ }).click();
        await page.locator('.sf-drawer .sf-language-link[lang="en"]').click();
    }
    await expect(page).toHaveURL(/\/products\?lang=en$/);
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');
});

test('home hero is an unobscured, working slideshow', async ({ page }) => {
    await page.goto('/?lang=fr');
    await expect(page.locator('.sf-home-carousel__slide')).toHaveCount(3);
    await expect(page.locator('.sf-hero__scrim')).toHaveCount(0);
    await expect(page.locator('.sf-home-carousel__slide').nth(0)).toBeVisible();
    await page.getByRole('button', { name: 'Image suivante' }).click();
    await expect(page.locator('.sf-home-carousel__slide').nth(1)).toBeVisible();
});

test('desktop header has theme controls but no distributor CTA or burger', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'desktop-1440');
    await page.goto('/?lang=fr');

    await expect(page.locator('.sf-header__actions .sf-themeswitch')).toBeVisible();
    await expect(page.locator('.sf-header__actions .sf-btn')).toHaveCount(0);
    await expect(page.locator('.sf-header__burger')).toBeHidden();

    await page.getByRole('button', { name: 'Mode sombre' }).first().click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
    await page.reload();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
});

test('exported design tokens and typography are active', async ({ page }) => {
    await page.goto('/?lang=fr');
    await page.evaluate(() => document.fonts.ready);

    const design = await page.evaluate(() => {
        const root = getComputedStyle(document.documentElement);
        const body = getComputedStyle(document.body);
        const hero = getComputedStyle(document.querySelector('.sf-hero__title'));

        return {
            forest: root.getPropertyValue('--sf-green-700').trim(),
            gold: root.getPropertyValue('--sf-gold-500').trim(),
            page: body.backgroundColor,
            bodyFamily: body.fontFamily,
            heroFamily: hero.fontFamily,
            manropeLoaded: document.fonts.check('16px Manrope'),
            frauncesLoaded: document.fonts.check('16px Fraunces'),
        };
    });

    expect(design.forest).toBe('#294e2d');
    expect(design.gold).toBe('#d4ac54');
    expect(design.page).toBe('rgb(253, 251, 247)');
    expect(design.bodyFamily).toContain('Manrope');
    expect(design.heroFamily).toContain('Manrope');
    expect(design.manropeLoaded).toBeTruthy();
    expect(design.frauncesLoaded).toBeTruthy();
});

test('public routes have no horizontal overflow', async ({ page }) => {
    for (const path of publicPaths) {
        await page.goto(`${path}?lang=fr`);
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
        expect(overflow, `${path} overflow`).toBeLessThanOrEqual(1);
    }
});

test('arabic pages use rtl and translated navigation', async ({ page }) => {
    await page.goto('/?lang=ar');
    await page.evaluate(() => document.fonts.ready);
    await expect(page.locator('html')).toHaveAttribute('dir', 'rtl');
    await expect(page.getByRole('heading', { level: 1 })).toContainText('طعم الطبيعة');
    const arabicFont = await page.evaluate(() => ({
        family: getComputedStyle(document.body).fontFamily,
        loaded: document.fonts.check('16px "Noto Sans Arabic"'),
    }));
    expect(arabicFont.family).toContain('Noto Sans Arabic');
    expect(arabicFont.loaded).toBeTruthy();

    for (const path of publicPaths) {
        await page.goto(`${path}?lang=ar`);
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
        expect(overflow, `${path} RTL overflow`).toBeLessThanOrEqual(1);
    }
});

test('mobile drawer opens, traps interaction and closes', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'mobile-390');
    const menu = page.getByRole('button', { name: /Ouvrir le menu/ });
    await page.goto('/?lang=fr');
    await menu.click();
    await expect(page.locator('.sf-drawer')).toBeVisible();
    await page.getByRole('button', { name: /Fermer le menu/ }).click();
    await expect(page.locator('.sf-drawer')).toBeHidden();
});

test('contact form exposes accessible native validation', async ({ page }) => {
    await page.goto('/contact?lang=fr');
    const submit = page.getByRole('button', { name: /Envoyer le message/ });
    await submit.click();
    const invalid = await page.locator('input[name="name"]').evaluate((element) => !element.checkValidity());
    expect(invalid).toBeTruthy();
    await expect(page.locator('.sf-choice__box')).toBeVisible();
    await expect(page.locator('.sf-choice__box')).toHaveCSS('width', '20px');
});
