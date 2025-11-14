function loadSliderContent(file) {
    fetch(file)  // Fetch the file from the server
    .then(response => {
        if (!response.ok) {
            throw new Error('Error loading content');
        }
        return response.text();  // Get the text content of the file
    })
    .then(data => {
        // Insert the fetched HTML content into the sliderContent div
        document.getElementById('sliderContent').innerHTML = data;
    })
    .catch(error => {
        // Display error message if content cannot be loaded
        document.getElementById('sliderContent').innerHTML = "Error loading content!";
        console.error(error);
    });
}
