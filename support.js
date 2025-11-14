document.getElementById("view-more").addEventListener("click", function() {
    var hiddenQuestions = document.getElementById("hidden-questions");
    if (hiddenQuestions.style.display === "none") {
        hiddenQuestions.style.display = "block";
        this.innerText = "View Less"; // Change button text to 'View Less'
    } else {
        hiddenQuestions.style.display = "none";
        this.innerText = "View More"; // Change button text back to 'View More'
    }
});
