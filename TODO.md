# TODO: Complete Web Testing Tools Setup for Audio Insight Project

## 1. Install Dependencies
- [x] Install Selenium dependencies: `npm install selenium-webdriver mocha chai chromedriver --save-dev`
- [x] Install Cypress: `npm install cypress --save-dev`
- [x] Install Playwright: `npm init playwright@latest` (choose JavaScript, install browsers)

## 2. Update package.json
- [x] Add scripts for running tests: test:selenium, test:cypress, test:playwright

## 3. Create Test Files
- [x] Create `tests/selenium_audio_test.mjs` with adapted logic for home.html, quiz.html, resultanalys.html
- [x] Create `cypress/e2e/audio_insight.cy.js` with adapted logic
- [x] Create `tests/audio_insight.spec.js` for Playwright
- [x] Update `playwright.config.js` with baseURL

## 4. Run Tests
- [x] Start Live Server at http://127.0.0.1:5502
- [x] Run Selenium: `npm run test:selenium` (updated for Edge, fixed selectors)
- [x] Run Cypress: `npm run cypress:open` (interactive) or `npm run test:cypress` (headless)
- [x] Run Playwright: `npx playwright test`

## 5. Verify and Document
- [x] Capture screenshots of test runs (Cypress screenshots in cypress/screenshots/)
- [x] Generate Playwright HTML report and screenshots
- [ ] Compare tools in observation table
- [ ] Submit assignment report
