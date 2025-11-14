<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="adminLayout.css">
    <link rel="stylesheet" href="st.css">
</head>
<body>
    <div class="main_container" id="home">
        <div class="hero">
            <div class="form-box">
                <div class="button-box">
                    <h2><center>Doctor Login</center></h2>
                </div>
                <!-- Display error message -->
                <?php
                session_start();
                if (isset($_SESSION['error'])) {
                    echo "<p style='color:red; text-align:center;'>{$_SESSION['error']}</p>";
                    unset($_SESSION['error']); // Clear the error after displaying it
                }
                ?>
                <form id="login" class="input-group" action="validation.php" method="post">
                    <input type="email" name="admin_email" id="admin_email" class="input-field" placeholder="User Id" required> 
                    <input type="password" name="admin_password" id="admin_password" class="input-field" placeholder="Enter Password" required>
                    <input type="checkbox" class="chech-box"><span>Remember Password</span>
                    <button type="submit" class="submit-btn bb1"><b>Login</b></button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
