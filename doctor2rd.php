<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Dr. Meera Srinivasan Appointments</title>
    <link rel="stylesheet" href="chart.css">
    <link rel="stylesheet" href="navigation.css">
</head>
<body>
<div class="main_container" id="home">
    <div class="navbar">
        <!-- Add your navigation here -->
    </div>
    
    <div class="banner_image">
        <div class="form-box">
            <div class="button-box">
                <h2><center>Dr. Meera Srinivasan Appointments Details</center></h2>
            </div>

            <?php
            // Initialize MySQL Connection
            $con = mysqli_connect("localhost", "root", "", "appointment_scheduler");
            if(!$con){
                die("Connection Error: " . mysqli_connect_error());
            }

            // Fetch appointment details where doctor_id is 2 (for Dr. Meera Srinivasan)
            $selectSQL = "SELECT * FROM appointments WHERE doctor_id = 2";
            $selectRes = mysqli_query($con, $selectSQL);

            if(!$selectRes){
                echo "Error fetching data: " . mysqli_error($con);
            } else {
            ?>
                <style>
                    table {
                        border-collapse: collapse;
                        width: 100%;
                    }
                    th, td {
                        text-align: left;
                        padding: 8px;
                    }
                    tr:nth-child(even) {
                        background-color: #f2f2f2;
                    }
                    th {
                        background-color: #04AA6D;
                        color: white;
                    }
                    td a {
                        color: white;
                    }
                </style>

                <table border="2">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(mysqli_num_rows($selectRes) == 0){
                            echo '<tr><td colspan="6">No Appointments Found for Dr. Meera Srinivasan</td></tr>';
                        } else {
                            while($row = mysqli_fetch_assoc($selectRes)){
                                echo "<tr>
                                    <td>{$row['appointment_id']}</td>
                                    <td>{$row['patient_name']}</td>
                                    <td>{$row['patient_email']}</td>
                                    <td>{$row['patient_phone']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td>{$row['appointment_time']}</td>
                                </tr>\n";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            <?php
            }

            // Close the connection
            mysqli_close($con);
            ?>
        </div>
    </div>
</div>
</body>
</html>
