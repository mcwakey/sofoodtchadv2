import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
    testDir: './tests/Browser',
    timeout: 90_000,
    fullyParallel: true,
    workers: 3,
    reporter: 'line',
    use: {
        baseURL: 'http://127.0.0.1:8011',
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
    },
    projects: [
        { name: 'desktop-1440', use: { ...devices['Desktop Chrome'], viewport: { width: 1440, height: 1000 } } },
        { name: 'desktop-1280', use: { ...devices['Desktop Chrome'], viewport: { width: 1280, height: 1000 } } },
        { name: 'tablet-1024', use: { ...devices['Desktop Chrome'], viewport: { width: 1024, height: 1000 } } },
        { name: 'tablet-768', use: { ...devices['Desktop Chrome'], viewport: { width: 768, height: 1024 } } },
        { name: 'mobile-390', use: { ...devices['Pixel 5'], viewport: { width: 390, height: 844 } } },
    ],
    webServer: {
        command: 'powershell -NoProfile -ExecutionPolicy Bypass -File scripts/serve-e2e.ps1',
        url: 'http://127.0.0.1:8011',
        reuseExistingServer: false,
        timeout: 30_000,
    },
});
