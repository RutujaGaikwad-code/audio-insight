<?php
include 'connection.php'; // Ensure the connection file has correct database access credentials

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input to prevent SQL injection
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $usability = $conn->real_escape_string($_POST['usability']);
    $features = $conn->real_escape_string($_POST['features']);
    $feedback = $conn->real_escape_string($_POST['feedback']);

    // SQL query to insert feedback into the database
    $sql = "INSERT INTO feedback (name, email, feedback, usability, features) VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind parameters to the SQL statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $name, $email, $feedback, $usability, $features);

        // Execute the statement and check for success/failure
        if ($stmt->execute()) {
            echo "Feedback submitted successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close(); // Close the statement
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
    $conn->close(); // Close the database connection
} else {
    // Redirect user back to feedback.html if the form wasn't submitted correctly
    header("Location: feedback.html");
    exit();
}
?>
