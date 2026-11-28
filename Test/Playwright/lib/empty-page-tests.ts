import {
    test,
    expect,
    configureTheme,
    openEmptyPage,
    EMPTY_PAGE_PATH,
    EMPTY_PAGE_SHORT_PATH,
} from './empty-page';

/**
 * Shared test cases for Luma and Hyva, so both themes are covered with the very same assertions
 */
export function defineEmptyPageTests(theme: string) {
    test.beforeEach(async function ({page}) {
        await configureTheme(page, theme);
    });

    test('renders the page with the empty page layout', async function ({page}) {
        await openEmptyPage(page);

        await expect(page.locator('body')).toHaveClass(/\bpage-layout-empty\b/);
        await expect(page.locator('body')).toHaveClass(/\byireo_empty-index-index\b/);
        await expect(page.locator('#maincontent')).toHaveCount(1);
    });

    test('is not indexed by search engines', async function ({page}) {
        await openEmptyPage(page);

        const robots = page.locator('meta[name="robots"]');
        await expect(robots).toHaveCount(1);
        await expect(robots).toHaveAttribute('content', 'NOINDEX,NOFOLLOW');
    });

    test('does not render header, navigation and footer', async function ({page}) {
        await openEmptyPage(page);

        for (const selector of [
            'header',
            'footer',
            '.page-header',
            '.page-footer',
            '#header',
            '.nav-sections',
            '.minicart-wrapper',
            '#search',
        ]) {
            await expect(page.locator(selector), `Element "${selector}"`).toHaveCount(0);
        }
    });

    test('still loads the theme stylesheets without errors', async function ({page, pageErrors}) {
        const failedRequests: string[] = [];
        page.on('response', response => {
            if (response.status() >= 400) {
                failedRequests.push(response.status() + ' ' + response.url());
            }
        });

        await openEmptyPage(page);

        const stylesheets = await page.locator('link[rel="stylesheet"]').evaluateAll(
            (links: HTMLLinkElement[]) => links.map(link => link.href)
        );
        expect(stylesheets.length, 'Stylesheets').toBeGreaterThan(0);

        for (const stylesheet of stylesheets) {
            const response = await page.request.get(stylesheet);
            expect(response.status(), `Status of ${stylesheet}`).toBe(200);
        }

        expect(failedRequests).toEqual([]);
        expect(pageErrors).toEqual([]);
    });

    test('renders the same page via the short URL', async function ({page}) {
        await openEmptyPage(page, EMPTY_PAGE_SHORT_PATH);

        await expect(page.locator('body')).toHaveClass(/\byireo_empty-index-index\b/);
        await expect(page.locator('body')).toHaveClass(/\bpage-layout-empty\b/);
    });

    test('does not render the page for a POST request', async function ({page}) {
        const response = await page.request.post(EMPTY_PAGE_PATH, {maxRedirects: 0});

        expect([302, 404]).toContain(response.status());
        expect(await response.text()).not.toContain('yireo_empty-index-index');
    });
}
