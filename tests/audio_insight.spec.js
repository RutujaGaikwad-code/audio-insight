import { test, expect } from "@playwright/test";
const BASE_URL = "http://127.0.0.1:5502";

test.describe("Audio Insight - Playwright Tests", () => {

  test("open homepage", async ({ page }) => {
    await page.goto(`${BASE_URL}/home.html`);
    await expect(page).toHaveTitle(/Audiometer/i);
  });

  test("navigate to quiz page", async ({ page }) => {
    await page.goto(`${BASE_URL}/home.html`);
    await page.click("text=Take a Hearing Test");
    await expect(page).toHaveURL(/htest.html/);
  });

  test("complete quiz", async ({ page }) => {
    await page.goto(`${BASE_URL}/quiz.html`);
    await page.locator("input[type='radio']").first().check();
    await page.click("button[type='submit']");
    await expect(page.locator("#result")).toBeVisible();
  });

  test("check result analysis", async ({ page }) => {
    await page.goto(`${BASE_URL}/resultanalys.html`);
    const text = await page.locator("h2").innerText();
    expect(text.toLowerCase()).toContain("analyze");
  });
});
