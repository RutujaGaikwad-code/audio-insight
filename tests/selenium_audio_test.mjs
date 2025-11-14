import { Builder, By, until } from "selenium-webdriver";
import { expect } from "chai";
import "edgedriver";

describe("Audio Insight - Selenium Tests (Edge)", function () {
  this.timeout(8000000);
  let driver;
  const BASE_URL = "http://127.0.0.1:5502"; // or "http://localhost:5502"

  before(async () => {
    driver = await new Builder().forBrowser("MicrosoftEdge").build();
  });

  after(async () => {
    await driver.quit();
  });

  // ✅ 1. Homepage
  it("should open homepage and verify title", async () => {
    await driver.get(`${BASE_URL}/home.html`);
    const title = await driver.getTitle();
    expect(title.toLowerCase()).to.include("audiometer");
  });

  // ✅ 2. Navigate to Quiz
  it("should navigate to quiz page", async () => {
    await driver.get(`${BASE_URL}/home.html`);
    const quizLink = await driver.findElement(By.linkText("Take a Hearing Test"));
    await quizLink.click();
    await driver.wait(until.urlContains("htest.html"), 5000);
  });

  // ✅ 3. Take the Quiz
  it("should complete and submit quiz", async () => {
    await driver.get(`${BASE_URL}/quiz.html`);
    const question = await driver.findElements(By.css("input[type='radio']"));
    if (question.length > 0) await question[0].click();
    const submitBtn = await driver.findElement(By.css("button[type='submit'], #submitBtn"));
    await submitBtn.click();
    await driver.wait(until.elementLocated(By.id("result")), 5000);
    const resultText = await driver.findElement(By.id("result")).getText();
    expect(resultText.length).to.be.greaterThan(0);
  });

  // ✅ 4. Check Result Page
  it("should open result analysis page and verify heading", async () => {
    await driver.get(`${BASE_URL}/resultanalys.html`);
    const heading = await driver.findElement(By.css("h2")).getText();
    expect(heading.toLowerCase()).to.include("analyze");
  });
});
