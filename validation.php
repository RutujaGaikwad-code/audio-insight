<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
session_start();

// Connect to the database
$con = mysqli_connect('localhost', 'root', '', 'tester');

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get admin email and password from POST request
$admin_email = $_POST['admin_email'] ?? '';
$admin_password = $_POST['admin_password'] ?? ''; // This is the plain-text password entered by the user

// Prepare the SQL statement to prevent SQL injection
$stmt = mysqli_prepare($con, "SELECT * FROM admin_login WHERE admin_email = ?");
mysqli_stmt_bind_param($stmt, "s", $admin_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if the user exists
if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    $hashed_password = $row['admin_password']; // Fetch the hashed password from the database

    // Verify the password using password_verify
    if (password_verify($admin_password, $hashed_password)) {
        // Password is correct, start session
        $_SESSION['admin_email'] = $admin_email;
        header('Location: doctor_portal.php'); // Redirect to doctor portal
        exit();
    } else {
        // Invalid password
        $_SESSION['error'] = "Invalid email or password. Please try again.";
        header('Location: admin_login.php'); // Stay on the same page
        exit();
    }
} else {
    // Invalid email
    $_SESSION['error'] = "Invalid email or password. Please try again.";
    header('Location: admin_login.php');
    exit();
}
?>
