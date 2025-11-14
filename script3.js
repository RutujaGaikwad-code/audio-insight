document.getElementById("startQuiz").addEventListener("click", function() {
    document.getElementById("quizSection").style.display = "block";
});

document.getElementById("hearingQuiz").addEventListener("submit", function(event) {
    event.preventDefault();

    let features = [];
    let type = "";

    const answers = new FormData(event.target);

    // Analyze features: Rechargeable, Waterproof, Bluetooth
    if (answers.get("rechargeable_need") === "yes") {
        features.push("Rechargeable");
    }
    
    if (answers.get("waterproof_need") === "yes") {
        features.push("Waterproof");
    }
    
    if (answers.get("bluetooth_need") === "yes") {
        features.push("Bluetooth-enabled");
    }

    // Analyze type: Behind the Ear (BTE), In the Canal (ITC), etc.
    if (answers.get("aid_type")) {
        type = answers.get("aid_type").replace(/_/g, " ").toUpperCase();
    }

    const result = document.getElementById("result");
    const suggestedAid = document.getElementById("suggestedAid");

    // Display the result
    if (features.length > 0 && type) {
        suggestedAid.innerText = `${features.join(", ")} Hearing Aid: ${type}`;
    } else if (features.length > 0) {
        suggestedAid.innerText = `${features.join(", ")} Hearing Aid`;
    } else if (type) {
        suggestedAid.innerText = `Hearing Aid Type: ${type}`;
    } else {
        suggestedAid.innerText = "No specific recommendation. Please answer more questions.";
    }
    
    result.style.display = "block";
});
