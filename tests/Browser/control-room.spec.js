import { expect, test } from '@playwright/test';

const credentials = {
    email: 'control-room-e2e@sofood.test',
    password: 'SoFood-E2E-Only!2026',
};

async function signIn(page) {
    await page.goto('/admin/login');
    await page.getByLabel('Email').fill(credentials.email);
    await page.getByLabel('Password').fill(credentials.password);
    await page.getByRole('button', { name: 'Login' }).click();
    await expect(page).toHaveURL(/\/admin(?:\/dashboard)?$/);
}

test('administrator can navigate the structured control room', async ({ page }, testInfo) => {
    test.skip(!['desktop-1440', 'mobile-390'].includes(testInfo.project.name));
    await signIn(page);

    await expect(page.getByRole('main').getByText('SoFood Control Room')).toBeVisible();
    await expect(page.getByRole('heading', { name: /Good (morning|afternoon|evening)/ })).toBeVisible();
    await expect(page.getByText('Quick actions')).toBeVisible();

    await page.goto('/admin/website/homepage');
    await expect(page.getByRole('main').getByRole('heading', { name: 'Homepage' })).toBeVisible();
    await expect(page.locator('form[data-warn-unsaved] section')).toHaveCount(7);
    await expect(page.getByRole('button', { name: 'AR' }).first()).toBeVisible();

    await page.goto('/admin/translations');
    await expect(page.getByRole('heading', { name: /Translation/i })).toBeVisible();

    await page.goto('/admin/contact-location');
    await expect(page.locator('iframe[src*="openstreetmap.org"]')).toBeVisible();

    await page.goto('/admin/seo');
    await expect(page.getByRole('main').getByRole('heading', { name: 'SEO control room' })).toBeVisible();

    await page.goto('/admin/posts/create');
    const articleBody = page.locator('textarea[name="content[fr]"]');
    await articleBody.fill('Formatted article text');
    await articleBody.evaluate((element) => element.select());
    await page.getByRole('button', { name: 'Bold' }).first().click();
    await expect(articleBody).toHaveValue('<strong>Formatted article text</strong>');
});

test('invalid control room credentials are rejected', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'desktop-1440');
    await page.goto('/admin/login');
    await page.getByLabel('Email').fill('nobody@sofood.test');
    await page.getByLabel('Password').fill('Definitely-Wrong!2026');
    await page.getByRole('button', { name: 'Login' }).click();
    await expect(page).toHaveURL(/\/admin\/login$/);
    await expect(page.locator('.alert-error')).toBeVisible();
});

test('homepage content follows draft preview publish workflow', async ({ page }, testInfo) => {
    test.skip(testInfo.project.name !== 'desktop-1440');
    await signIn(page);
    await page.goto('/admin/website/homepage');

    const title = 'Le goût du naturel, piloté par le Control Room';
    const titleField = page.locator('input[name="content[hero_copy][title][fr]"]');
    const statusField = page.locator('select[name="status[hero_copy]"]');
    await titleField.fill(title);
    await statusField.selectOption('draft');
    await page.getByRole('button', { name: 'Save page content' }).click();
    await expect(page.getByText('Homepage content updated.')).toBeVisible();

    const previewPromise = page.waitForEvent('popup');
    await page.getByRole('link', { name: 'Preview FR' }).click();
    const preview = await previewPromise;
    await preview.waitForLoadState('domcontentloaded');
    await expect(preview.getByRole('heading', { level: 1 })).toContainText(title);
    await preview.close();

    await statusField.selectOption('published');
    await page.getByRole('button', { name: 'Save page content' }).click();
    await expect(page.getByText('Homepage content updated.')).toBeVisible();

    await page.goto('/?lang=fr');
    await expect(page.getByRole('heading', { level: 1 })).toContainText(title);
});
