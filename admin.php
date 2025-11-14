<?php
// Include database connection and start session
require_once 'connection.php';
session_start();

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: admin_login.php");
    exit;
}

// Define initial variables
$action = $_GET['action'] ?? 'home'; // Default to 'home' if no action is specified
$error = '';
$success = '';

// Handle POST requests for settings updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && $action == 'settings') {
    // Process settings update (simplified example)
    $new_setting = $_POST['some_setting'] ?? '';
    // Ideally, save the setting in the database or a configuration file
    $success = "Settings updated successfully!";
}

// Fetch user data if on the manage users page or home
if (in_array($action, ['home', 'manage_users'])) {
    $sql = "SELECT  admin_email,admin_password, created_at FROM registration ORDER BY id";
    $users = $conn->query($sql);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        .header { background: #333; color: #fff; padding: 10px 0; text-align: center; }
        .nav { background: #444; text-align: center; padding: 10px 0; }
        .nav a { color: white; margin: 0 10px; text-decoration: none; }
        .container { padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
    </div>
    <div class="nav">
        <a href="?action=home">Home</a>
        <a href="?action=manage_users">Manage Users</a>
        <a href="?action=settings">Settings</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="container">
        <?php
        if (!empty($error)) {
            echo "<p style='color: red;'>$error</p>";
        }
        if (!empty($success)) {
            echo "<p style='color: green;'>$success</p>";
        }

        switch ($action) {
            case 'manage_users':
                if ($users && $users->num_rows > 0) {
                    echo '<h2>Registered Users</h2><table><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Registered At</th></tr></thead><tbody>';
                    while ($user = $users->fetch_assoc()) {
                        echo "<tr><td>{$user['id']}</td><td>{$user['username']}</td><td>{$user['email']}</td><td>{$user['created_at']}</td></tr>";
                    }
                    echo '</tbody></table>';
                } else {
                    echo "<p>No users found.</p>";
                }
                break;

            case 'settings':
                echo "<h2>Settings</h2><form method='post' action='?action=settings'><label for='some_setting'>Some Setting:</label><input type='text' id='some_setting' name='some_setting'><button type='submit'>Update Settings</button></form>";
                break;

            default:
                echo "<h2>Welcome, {$_SESSION['username']}!</h2><p>This is your admin dashboard.</p>";
                break;
        }
        ?>
    </div>
</body>
</html>
<?php
$conn->close();
?>
