<?php
// Start the session
session_start();

// Define permanent login credentials
define('DR_PRIYA_EMAIL', 'priya123@gmail.com');
define('DR_PRIYA_PASSWORD', 'priya123');

// Function to sanitize input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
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
        $email = test_input($_POST["email"]);
    }

    // Validate password
    if (empty(trim($_POST["password"]))) {
        $errors[] = "Please enter your password.";
    } else {
        $password = test_input($_POST["password"]);
    }

    // If no errors, proceed to check credentials
    if (empty($errors)) {
        // Validate email and password
        if ($email === DR_PRIYA_EMAIL && $password === DR_PRIYA_PASSWORD) {
            // Set session variables
            $_SESSION['email'] = $email;

            // Redirect to doctor3rd.php
            header("Location: doctor3rd.php");
            exit;
        } else {
            // If credentials don't match, add an error message
            $errors[] = "Incorrect email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr. Priya Nair Login</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('images/doctor3.webp') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        input[type="email"], input[type="password"] {
            padding: 12px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease-in-out;
        }

        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #007bff;
        }

        .submit-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }

        .submit-btn:hover {
            background-color: #218838;
        }

        .error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 30px;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login as Dr. Priya Nair</h2>
    <form method="post" action="">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="submit-btn"><b>Login</b></button>
    </form>
    <?php
    // Display errors if any
    if (!empty($errors)) {
        echo '<div class="error">' . implode('<br>', $errors) . '</div>';
    }
    ?>
</div>

</body>
</html>
