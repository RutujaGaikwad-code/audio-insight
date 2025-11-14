<?php
// Start the session
session_start();

// Define permanent login credentials for the doctor
define('DOCTOR_EMAIL', 'doctor123@gmail.com');
define('DOCTOR_PASSWORD', 'doctor123');

// Function to sanitize input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $email = test_input($_POST["admin_email"]);
    $password = test_input($_POST["admin_password"]);

    // Validate login credentials
    if ($email === DOCTOR_EMAIL && $password === DOCTOR_PASSWORD) {
        // Set session and redirect to admin.php
        $_SESSION["email"] = $email;
        header("Location: doctor_portal.php");
        exit();
    } else {
        // If credentials don't match, set an error message in session
        $_SESSION["error"] = "Incorrect email or password.";
    }
}

// Retrieve and clear the error message from session
$error = isset($_SESSION["error"]) ? $_SESSION["error"] : '';
unset($_SESSION["error"]); // Clear the error message after displaying
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login</title>
    <link rel="stylesheet" href="adminLayout1.css">
    <link rel="stylesheet" href="st1.css">
    <style>
       body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: url('images/doctor_login.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .main_container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-weight: bold;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-field {
            padding: 12px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s ease-in-out;
        }

        .input-field:focus {
            border-color: #007bff;
        }

        .check-box {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin: 10px 0;
        }

        .check-box input {
            margin-right: 8px;
        }

        .submit-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .main_container {
                padding: 30px;
                max-width: 90%;
            }
        }
    </style>
</head>

<body>
<div class="main_container" id="home">
    <h2>Doctor Login</h2>
    <form id="login" class="input-group" action="doctor_login.php" method="post">
        <input type="email" name="admin_email" id="admin_email" class="input-field" placeholder="User Id" required>
        <input type="password" name="admin_password" id="admin_password" class="input-field" placeholder="Enter Password" required>
        
        <div class="check-box">
            <input type="checkbox" id="remember" class="check-box"><label for="remember">Remember Password</label>
        </div>
        
        <button type="submit" class="submit-btn"><b>Login</b></button>
        <?php
        // Display error if any
        if ($error) {
            echo '<div class="error">' . $error . '</div>';
        }
        ?>
    </form>
</div>

</body>
</html>
