const { chromium } = require('playwright');
(async () => {
  const browser = await chromium.launch({ headless: true, executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe' });
  const page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
  const results = {};

  await page.goto('http://127.0.0.1:8000/admin/dashboard', { waitUntil: 'networkidle' });
  const dashboardChart = page.locator('.chart-hover').first();
  results.dashboardCharts = await page.locator('.chart-hover').count();
  if (results.dashboardCharts) {
    await dashboardChart.hover();
    results.dashboardTooltip = await page.locator('.chart-tooltip').textContent();
  }
  results.dashboardAi = await page.locator('#admin-ai-insights li').count();
  await page.screenshot({ path: 'tmp/browser/dashboard.png', fullPage: true });

  await page.goto('http://127.0.0.1:8000/admin/analytics', { waitUntil: 'networkidle' });
  results.analyticsCharts = await page.locator('.chart-hover').count();
  if (results.analyticsCharts) {
    await page.locator('.chart-hover').first().hover();
    results.analyticsTooltip = await page.locator('.chart-tooltip').textContent();
  }
  results.analyticsAi = await page.locator('#analytics-ai-insights > div').count();
  await page.screenshot({ path: 'tmp/browser/analytics.png', fullPage: true });

  await page.goto('http://127.0.0.1:8000/admin/manajemen-produk', { waitUntil: 'networkidle' });
  await page.locator('#open-product-modal').click();
  results.productModalVisible = await page.locator('#product-modal').evaluate(el => !el.classList.contains('hidden'));
  await page.locator('#close-product-modal').click();
  await page.locator('[data-category-filter="padat"]').click();
  results.visiblePadatRows = await page.locator('.product-row:visible').count();
  results.productRows = await page.locator('.product-row').count();
  results.excelLink = await page.locator('a[href*="export/excel"]').count();
  results.pdfLink = await page.locator('a[href*="export/pdf"]').count();
  await page.screenshot({ path: 'tmp/browser/products.png', fullPage: true });

  console.log(JSON.stringify(results));
  await browser.close();
})().catch(error => { console.error(error); process.exit(1); });