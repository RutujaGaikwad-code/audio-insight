<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal</title>
    <link rel="stylesheet" href="chart.css">
    <link rel="stylesheet" href="navigation.css">
</head>
<body>
<div class="main_container" id="home">
    <div class="navbar">
       
    <div class="banner_image">
        <div class="form-box">
            <div class="button-box">
                <div>
                    <h2><center>Hearing Insights Feedback Details</center></h2>
                </div>
            </div>
            <?php
            # Init the MySQL Connection
            $con = mysqli_connect("localhost", "root", "", "tester");
            if($con){
                echo "";
            }
            else{
                echo "Connection Error...";
            }
            $selectSQL = "SELECT * FROM feedback";
            if( !( $selectRes = mysqli_query( $con,$selectSQL ) ) ){
                echo " ";
            }else{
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
                    tr:nth-child(even){background-color: #f2f2f2}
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
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Usability</th>
                            <th>Features</th>
                            <th>Feedback</th>
                            <th>Date</th>
                            

                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if( mysqli_num_rows( $selectRes )==0 ){
                            echo '<tr><td colspan="7">No Rows Returned</td></tr>';
                        }else{
                            while( $row = mysqli_fetch_assoc( $selectRes ) ){
                                echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['usability']}</td>
                                    <td>{$row['features']}</td>
                                    <td>{$row['feedback']}</td>
                                    <td>{$row['dt']}</td>
                                
                                   
                                </tr>\n";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            <?php
            }
            ?>
        </div>
    </div>
</div>
</body>
</html>