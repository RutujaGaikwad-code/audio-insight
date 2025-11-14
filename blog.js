const API_KEY = "ad8cac9695a949e183696697faed0a88";
const url = "https://newsapi.org/v2/everything?q=hearing+loss+OR+hearing+impairment+OR+deafness+OR+hearing+aids&";

// Load initial blogs based on "hearing loss" when the page loads
window.addEventListener("load", () => fetchBlogs("hearing loss"));

// Reloads the current page
function reload() {
    window.location.reload();
}

// Fetches blog articles based on the query, and filters it for the last 8 days
async function fetchBlogs(query) {
    // Calculate date 8 days ago and today in YYYY-MM-DD format
    const toDate = new Date();
    const fromDate = new Date();
    fromDate.setDate(fromDate.getDate() - 8);

    const toDateString = toDate.toISOString().split('T')[0];
    const fromDateString = fromDate.toISOString().split('T')[0];

    // Increased pageSize to show more results
    const res = await fetch(`${url}${query}&from=${fromDateString}&to=${toDateString}&pageSize=9&apiKey=${API_KEY}`);
    const data = await res.json();
    bindData(data.articles);
}

// Binds the fetched data to the HTML elements
function bindData(articles) {
    const cardsContainer = document.getElementById("cards-container");
    const blogCardTemplate = document.getElementById("template-blog-card");

    cardsContainer.innerHTML = "";

    articles.forEach((article) => {
        if (!article.urlToImage) return;
        const cardClone = blogCardTemplate.content.cloneNode(true);
        fillDataInCard(cardClone, article);
        cardsContainer.appendChild(cardClone);
    });
}

// Helper function to fill data in a card template
function fillDataInCard(cardClone, article) {
    const blogImg = cardClone.querySelector("#blog-img");
    const blogTitle = cardClone.querySelector("#blog-title");
    const blogDesc = cardClone.querySelector("#blog-desc");
    const blogSource = cardClone.querySelector("#blog-source");

    blogImg.src = article.urlToImage;
    blogTitle.innerHTML = article.title;
    blogDesc.innerHTML = article.description;

    const date = new Date(article.publishedAt).toLocaleString("en-US", {
        timeZone: "Asia/Jakarta",
    });

    blogSource.innerHTML = `${article.source.name} · ${date}`;

    cardClone.firstElementChild.addEventListener("click", () => {
        window.open(article.url, "_blank");
    });
}

// Navigation item click handler to load blogs based on clicked item
function onNavItemClick(id) {
    fetchBlogs(id);
    const navItem = document.getElementById(id);
    curSelectedNav?.classList.remove("active");
    curSelectedNav = navItem;
    curSelectedNav.classList.add("active");
}

const searchButton = document.getElementById("search-button");
const searchText = document.getElementById("search-text");

// Event listener for the search button
searchButton.addEventListener("click", () => {
    const query = searchText.value;
    if (!query) return;
    fetchBlogs(query);
    curSelectedNav?.classList.remove("active");
    curSelectedNav = null;
});

// Adjust main content margin based on the navigation bar height
document.addEventListener("DOMContentLoaded", function() {
    var headerHeight = document.querySelector('nav').offsetHeight;
    document.querySelector('main').style.marginTop = headerHeight + 'px';
});
