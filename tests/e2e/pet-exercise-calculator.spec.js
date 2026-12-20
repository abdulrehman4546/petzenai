const { test, expect } = require('@playwright/test');

test('exercise planner totals a routine that the owner already uses', async ({ page }) => {
  await page.goto('tools/pet-exercise-calculator/', { waitUntil: 'domcontentloaded' });

  await expect(page.getByRole('heading', { level: 1, name: 'Pet Exercise Planner' })).toBeVisible();
  await page.getByLabel('Minutes per session').fill('15');
  await page.getByLabel('Sessions per active day').fill('2');
  await page.getByLabel('How many days to plan').fill('4');
  await page.getByRole('button', { name: 'Build my schedule' }).click();

  await expect(page.locator('#ht-total-minutes')).toHaveText('120');
  await expect(page.locator('#ht-display-total-sessions')).toHaveText('8');
  await expect(page.getByRole('heading', { name: 'Dog walk checklist' })).toBeVisible();

  await page.getByLabel('Pet', { exact: true }).selectOption('cat');
  await expect(page.locator('#ht-exercise-plan')).toBeHidden();
  await page.getByRole('button', { name: 'Build my schedule' }).click();
  await expect(page.getByRole('heading', { name: 'Cat play checklist' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Dog walk checklist' })).toBeHidden();
});

test('health restrictions suppress any previously displayed activity totals', async ({ page }) => {
  await page.goto('tools/pet-exercise-calculator/', { waitUntil: 'domcontentloaded' });

  await page.getByLabel('Minutes per session').fill('15');
  await page.getByLabel('Sessions per active day').fill('2');
  await page.getByLabel('How many days to plan').fill('4');
  await page.getByRole('button', { name: 'Build my schedule' }).click();
  await expect(page.locator('#ht-exercise-plan')).toBeVisible();

  for (const status of ['recovering', 'concern']) {
    await page.getByLabel('Activity restrictions').selectOption(status);
    await expect(page.getByRole('heading', { name: 'Ask your veterinarian before planning exercise' })).toBeVisible();
    await expect(page.getByLabel('Minutes per session')).toBeDisabled();
    await expect(page.getByRole('button', { name: 'Build my schedule' })).toBeDisabled();
    await expect(page.locator('#ht-exercise-plan')).toBeHidden();
  }
});
