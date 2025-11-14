const { defineConfig } = require('cypress')

module.exports = defineConfig({
  e2e: {
    baseUrl: 'http://127.0.0.1:5502',
    supportFile: 'cypress/support/e2e.js',
    specPattern: 'cypress/e2e/**/*.cy.{js,ts}',
    setupNodeEvents(on, config) {
      // you can add plugins or event listeners here if needed
      return config
    }
  },
  video: false,      // disable video unless you want it
  screenshotsFolder: 'cypress/screenshots'
})
