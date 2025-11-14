describe("Audio Insight - Cypress E2E Tests (Edge, Port 5502)", () => {
  const BASE_URL = "http://127.0.0.1:5502";

  it("should open homepage and verify title", () => {
    cy.visit(`${BASE_URL}/home.html`);
    cy.title().should("include", "Audiometer");
  });

  it("should navigate to quiz page", () => {
    cy.visit(`${BASE_URL}/home.html`);
    // Click the "Take a Hearing Test" link
    cy.contains("Take a Hearing Test").click();
    cy.url().should("include", "htest.html");
  });

  it("should fill and submit quiz", () => {
    cy.visit(`${BASE_URL}/quiz.html`);
    cy.get("input[type='radio']").first().check();
    cy.get("button[type='submit'], #submitBtn").click();
    cy.get("#result").should("be.visible").and("not.be.empty");
    cy.get("#result").screenshot("quiz-result"); // saves screenshot to cypress/screenshots
  });

  it("should open result analysis page and verify heading", () => {
    cy.visit(`${BASE_URL}/resultanalys.html`);
    cy.get("h2").invoke("text").then((text) => {
      expect(text.toLowerCase()).to.match(/analyze|result|test/);
    });
  });
});
