<?php
// Start the session
session_start();

// Database connection
$con = mysqli_connect("localhost", "root", "", "audio_insight");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables
$email = $password = "";
$errors = [];

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate email
    if (empty(trim($_POST["email"]))) {
        $errors[] = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $errors[] = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    // If no errors, proceed to save email and password
    if (empty($errors)) {
        // Prepare the SQL statement to insert the email and password
        $stmt = $con->prepare("INSERT INTO audio_insight (username, email, password) VALUES (?, ?, ?)");
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password
        $username = ""; // Set the username

        // Bind parameters
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        // Execute the statement
        if ($stmt->execute()) {
            // Set session variables
            $_SESSION['email'] = $email;
            header("Location: doctor_portal.php"); // Redirect to the dashboard or any other page
            exit;
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>


    <?php
    // Display errors if any
    if (!empty($errors)) {
        echo '<div class="error">' . implode('<br>', $errors) . '</div>';
    }
    ?>
</div>

</body>
</html>
