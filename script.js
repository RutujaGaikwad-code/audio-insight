// Define API key and URL
const API_KEY = "ad8cac9695a949e183696697faed0a88";
const url = "https://newsapi.org/v2/everything?q=hearing+loss+OR+hearing+impairment+OR+deafness+OR+hearing+aids&";

// Load initial news based on "hearing problem" when the page loads
window.addEventListener("load", () => fetchNews("hearing"));

// Reload the current page
function reload() {
    window.location.reload();
}

// Fetches news based on the query, and filters it for the last 8 days
async function fetchNews(query) {
    try {
        // Calculate date 8 days ago and today in YYYY-MM-DD format
        const toDate = new Date();
        const fromDate = new Date();
        fromDate.setDate(fromDate.getDate() - 8);

        const toDateString = toDate.toISOString().split('T')[0];
        const fromDateString = fromDate.toISOString().split('T')[0];

        // Log constructed URL for debugging
        const requestUrl = `${url}${query}&from=${fromDateString}&to=${toDateString}&pageSize=8&apiKey=${API_KEY}`;
        console.log("Fetching news from:", requestUrl);

        const res = await fetch(requestUrl);
        const data = await res.json();

        // Handle errors in the API response
        if (!res.ok || data.status !== "ok") {
            console.error("Error fetching news:", data);
            return;
        }

        // Bind fetched articles to HTML
        bindData(data.articles);
    } catch (error) {
        console.error("Error fetching or processing news:", error);
    }
}

// Binds the fetched data to the HTML elements
function bindData(articles) {
    const cardsContainer = document.getElementById("cards-container");
    const newsCardTemplate = document.getElementById("template-news-card");

    // Clear previous articles
    cardsContainer.innerHTML = "";

    // Render each article
    articles.forEach((article) => {
        if (!article.urlToImage) return; // Skip articles without images

        const cardClone = newsCardTemplate.content.cloneNode(true);
        fillDataInCard(cardClone, article);
        cardsContainer.appendChild(cardClone);
    });

    if (articles.length === 0) {
        cardsContainer.innerHTML = "<p>No news articles found for the selected query.</p>";
    }
}

// Helper function to fill data in a card template
function fillDataInCard(cardClone, article) {
    const newsImg = cardClone.querySelector("#news-img");
    const newsTitle = cardClone.querySelector("#news-title");
    const newsDesc = cardClone.querySelector("#news-desc");
    const newsSource = cardClone.querySelector("#news-source");

    newsImg.src = article.urlToImage;
    newsTitle.innerHTML = article.title;
    newsDesc.innerHTML = article.description;

    const date = new Date(article.publishedAt).toLocaleString("en-US", {
        timeZone: "Asia/Jakarta",
    });

    newsSource.innerHTML = `${article.source.name} · ${date}`;

    cardClone.firstElementChild.addEventListener("click", () => {
        window.open(article.url, "_blank");
    });
}

// Navigation item click handler to load news based on clicked item
let curSelectedNav = null;
function onNavItemClick(id) {
    fetchNews(id);
    const navItem = document.getElementById(id);
    curSelectedNav?.classList.remove("active");
    curSelectedNav = navItem;
    curSelectedNav.classList.add("active");
}

const searchButton = document.getElementById("search-button");
const searchText = document.getElementById("search-text");

// Event listener for the search button
searchButton.addEventListener("click", () => {
    const query = searchText.value.trim(); // Trim whitespace
    if (!query) {
        alert("Please enter a search query.");
        return;
    }
    fetchNews(query);
    curSelectedNav?.classList.remove("active");
    curSelectedNav = null;
});

// Adjust main content margin based on the navigation bar height
document.addEventListener("DOMContentLoaded", function () {
    const headerHeight = document.querySelector("nav").offsetHeight;
    document.querySelector("main").style.marginTop = `${headerHeight}px`;
});
