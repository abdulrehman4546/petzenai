const { test, expect } = require('@playwright/test');
const fs = require('node:fs/promises');

test('calendar reminder uses the date from the clinic', async ({ page }) => {
  await page.goto('tools/pet-vaccination-schedule/', { waitUntil: 'domcontentloaded' });
  await expect(page.getByRole('heading', { level: 1 })).toHaveText('Pet Vaccination Record Planner');
  const result = page.locator('#pz-vaccine-result');
  await page.getByRole('button', { name: 'Create reminder' }).click();
  await expect(result).toBeHidden();

  await page.getByLabel('Pet type').selectOption('Cat');
  await page.getByLabel('Clinic’s follow-up date').fill('2028-02-29');
  await page.getByRole('button', { name: 'Create reminder' }).click();
  await expect(result).toContainText('Cat vaccine follow-up');
  const download = page.waitForEvent('download');
  await page.getByRole('button', { name: 'Download calendar reminder' }).click();
  const calendar = await fs.readFile(await (await download).path(), 'utf8');
  expect(calendar).toContain('DTSTART;VALUE=DATE:20280229');
  expect(calendar).toContain('SUMMARY:Cat vaccine follow-up');

  await page.getByLabel('Clinic’s follow-up date').fill('2028-03-01');
  await expect(result).toBeHidden();
  await expect(page.getByText('Up to date', { exact: true })).toHaveCount(0);
});
