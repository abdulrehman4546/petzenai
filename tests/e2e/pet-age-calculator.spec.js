const { test, expect } = require('@playwright/test');

test('pet age calculator uses the AVMA cat and medium dog chart', async ({ page }) => {
  await page.goto('tools/pet-age-calculator/', { waitUntil: 'domcontentloaded' });
  const species = page.getByLabel('Pet type');
  const age = page.getByLabel('Age in completed years');
  const submit = page.getByRole('button', { name: 'Look Up Age' });
  const result = page.locator('#ht-result');

  await expect(species.locator('option')).toHaveCount(2);
  await species.selectOption('cat');
  await age.fill('8');
  await submit.click();
  await expect(result).toContainText('About 48 human years');

  await species.selectOption('dog');
  await expect(result).toBeEmpty();
  await submit.click();
  await expect(result).toContainText('About 51 human years');

  await age.fill('16');
  await submit.click();
  await expect(result).toContainText('About 87 human years');
  await expect(page.getByRole('link', { name: 'AVMA pet-age chart' })).toBeVisible();
});

test('pet age calculator rejects ages outside the source chart', async ({ page }) => {
  await page.goto('tools/pet-age-calculator/', { waitUntil: 'domcontentloaded' });
  const age = page.getByLabel('Age in completed years');
  const submit = page.getByRole('button', { name: 'Look Up Age' });
  const result = page.locator('#ht-result');

  for (const value of ['', '0', '7.5', '17']) {
    await age.fill(value);
    await submit.click();
    await expect(result).toHaveText('Enter a whole age from 1 to 16 years.');
    await expect(age).toHaveAttribute('aria-invalid', 'true');
  }

  await age.fill('1');
  await submit.click();
  await expect(result).toContainText('About 15 human years');
  await expect(age).not.toHaveAttribute('aria-invalid');
});
