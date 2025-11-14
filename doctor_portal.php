<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <title>Doctor Portal</title>
    <style>
      /* CSS styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-size: cover;
    overflow-x: hidden; /* Prevent horizontal scrolling */
}

.main_container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 65vh;
    text-align: center;
}

.header {
    background: #003366;
    color: #fff;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    box-sizing: border-box;
}

.logout-btn {
    background-color: #dc3545;
    color: #fff;
    border: none;
    padding: 8px 16px;
    font-size: 14px;
    cursor: pointer;
    border-radius: 5px;
    text-decoration: none;
}

.logout-btn:hover {
    background-color: #c82333;
}

.container {
    display: flex;
    justify-content: space-around;
    width: 80%;
    margin: 0 auto;
    padding-top: 20px;
    flex-wrap: wrap; /* Enable wrapping for responsiveness */
}

.card {
    background-color: lightblue;
    padding: 40px; /* Reduced padding for a more compact layout */
    border-radius: 10px;
    width: 30%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: 0.3s;
    margin: 20px; /* Consistent margin for all sides */
    text-align: center;
    box-sizing: border-box; /* Ensure padding and width behave correctly */
}

.card img {
    display: block;
    margin: 0 auto 15px;
    height: 70px;
    width: 70px;
}

.card:hover {
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.doctor-img {
    width: 100%;
    border-radius: 10px;
}

.doctor-details {
    margin-top: 15px;
}

.submit-btn {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    text-decoration: none;
}

.submit-btn:hover {
    background-color: #0056b3;
}

/* Media Query for Mobile Devices */
@media screen and (max-width: 768px) {
    .container {
        flex-direction: column;
        align-items: center;
        width: 100%; /* Ensure the container fits the screen */
    }

    .card {
        width: 80%;
        margin: 20px 0; /* Space between cards */
    }

    .header {
        flex-direction: column;
        padding: 10px;
        text-align: center;
    }
}

.footer {
    background-color: #003366;
    padding: 20px;
    text-align: center;
    color: white;
    width: 100%;
    position: fixed; /* Keep footer at the bottom */
    bottom: 0;
    left: 0;
    box-sizing: border-box;
}

.footer-content {
  display: flex;
  justify-content: space-between; /* Ensures space between copyright and social icons */
  align-items: center;
}

.copyright {
  text-align: center;
  flex: 1; /* This ensures the copyright text is centered */
  font-size: 20px;
}

.social-icons {
  display: flex;
  gap: 10px; /* Adjust the gap between icons */
  
}

.footer p {
    margin: 0;
    font-size: 20px;
    text-align: center;
    justify-content: center;
}

.social-icons a {
    margin-left: 15px;
    color: white;
    font-size: 30px;
    transition: color 0.3s ease;
}

.social-icons a:hover {
    color: #ff0000; /* Change to red when hovered */
}

.social-icons i {
    margin-right: 10px;
}

    </style>
</head>
<body>
<div class="header">
    <div class="header-content" style="display: flex; align-items: center; justify-content: space-between; padding: 0 75px;">
    
        <!-- Logo aligned to the left -->
        <img src="images/logo 5.svg" alt="Digital Audiometer Logo" style="height: 100px; width: auto;margin-right: 40px; margin-left:0px;">
    

        <!-- Heading centered -->
        <h1 style="flex-grow: 1; text-align: center; margin: 10;margin-right: 40px; margin-left:100px;">WELCOME OTOLARYNGOLOGIST AT AUDIO INSIGHTS</h1>

        <!-- Logout button aligned to the right
        <button class="logout-btn" onclick="location.href='doctor_login.php'" style="padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;margin-right:0px; margin-left:290px;">
    
            Logout
        </button>  --->
    </div>
</div>


<div class="main_container" id="home">
    <div class="container">
        <!-- Doctor 1 Card (Dr. Aarav Gupta) -->
        <div class="card">
            <img src="images/steto1.jpg" alt="Stethoscope Icon" class="doctor-img">
            <div class="doctor-details">
                <h3>Dr. Aarav Gupta</h3>
                <p>Specialist in ENT</p>
                <button type="submit" onclick="location.href='drgupta_login.php'" class="submit-btn"><b>Login to Access</b></button>
            </div>
        </div>

        <!-- Doctor 2 Card (Dr. Meera Srinivasan) -->
        <div class="card">
            <img src="images/steto2.jpg" alt="Dr. Meera Srinivasan" class="doctor-img">
            <div class="doctor-details">
                <h3>Dr. Meera Srinivasan</h3>
                <p>Specialist in Otology</p>
                <button type="submit" onclick="location.href='drsrinivasan_login.php'" class="submit-btn"><b>Login to Access</b></button>
            </div>
        </div>

        <!-- Doctor 3 Card (Dr. Priya Nair) -->
        <div class="card">
            <img src="images/steto3.jpg" alt="Dr. Priya Nair" class="doctor-img">
            <div class="doctor-details">
                <h3>Dr. Priya Nair</h3>
                <p>Specialist in Neurotology</p>
                <button type="submit" onclick="location.href='drnair_login.php'" class="submit-btn"><b>Login to Access</b></button>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="footer-content">
        <p>© 2024 Audio Insights. All Rights Reserved.</p>
        <div class="social-icons">
            <a href="https://www.youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
            <a href="https://www.linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
            <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
        </div>
    </div>
</footer>

</body>
</html>
