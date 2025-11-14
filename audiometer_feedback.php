<?php
// Define the file where feedback will be saved
$feedbackFile = 'feedback.txt';

// Get form data
$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$usability = htmlspecialchars($_POST['usability']);
$features = htmlspecialchars($_POST['features']);
$improvements = htmlspecialchars($_POST['improvements']);

// Create a formatted string with the feedback
$feedback = "Name: $name\n";
$feedback .= "Email: $email\n";
$feedback .= "Usability Rating: $usability\n";
$feedback .= "Features: $features\n";
$feedback .= "Improvements: $improvements\n";
$feedback .= "-------------------------------------\n";

// Append the feedback to the file
file_put_contents($feedbackFile, $feedback, FILE_APPEND);

// Redirect to a thank you page or back to the form
header('Location: thank_you.html');
exit();
?>
