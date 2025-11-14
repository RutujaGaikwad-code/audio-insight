<?php
// Include the database connection file
require 'connection1.php';

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Load PHPMailer through Composer's autoload

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch form data from the request
    $patientName = $_POST['patientName'];
    $patientEmail = $_POST['patientEmail'];
    $patientPhone = $_POST['patientPhone'];
    $doctorName = $_POST['doctor'];
    $appointmentDate = $_POST['appointmentDate'];
    $appointmentTime = $_POST['appointmentTime'];

    // Get the doctor's ID based on the selected name
    $doctorQuery = $conn->prepare("SELECT doctor_id FROM doctors WHERE doctor_name = ?");
    $doctorQuery->bind_param('s', $doctorName);
    $doctorQuery->execute();
    $doctorQuery->bind_result($doctorId);
    $doctorQuery->fetch();
    $doctorQuery->close();

    if (!$doctorId) {
        echo "Doctor not found.";
        exit;
    }

    // Check if the doctor is available on the selected date and time in the schedule
    $availabilityQuery = $conn->prepare("
        SELECT COUNT(*) FROM doctor_schedule 
        WHERE doctor_id = ? AND available_date = ? AND available_time = ?
    ");
    $availabilityQuery->bind_param('iss', $doctorId, $appointmentDate, $appointmentTime);
    $availabilityQuery->execute();
    $availabilityQuery->bind_result($availableCount);
    $availabilityQuery->fetch();
    $availabilityQuery->close();

    if (!$conn->ping()) {
        $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
    }

    if ($availableCount > 0) {
        $appointmentCheckQuery = $conn->prepare("
            SELECT COUNT(*) FROM appointments 
            WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?
        ");
        $appointmentCheckQuery->bind_param('iss', $doctorId, $appointmentDate, $appointmentTime);
        $appointmentCheckQuery->execute();
        $appointmentCheckQuery->bind_result($appointmentCount);
        $appointmentCheckQuery->fetch();
        $appointmentCheckQuery->close();

        if ($appointmentCount == 0) {
            $insertAppointment = $conn->prepare("
                INSERT INTO appointments 
                (patient_name, patient_email, patient_phone, doctor_id, appointment_date, appointment_time) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $insertAppointment->bind_param('sssiss', $patientName, $patientEmail, $patientPhone, $doctorId, $appointmentDate, $appointmentTime);

            if ($insertAppointment->execute()) {
                echo "Appointment booked successfully!";

                // Send Email Notification
                $mail = new PHPMailer(true);
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com'; // Gmail SMTP server
                    $mail->SMTPAuth = true;
                    $mail->Username = 'gaikwadrutuja363@gmail.com'; // Administrator email
                    $mail->Password = 'uzqa ghlx mefr bpkl'; // Gmail password or App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->CharSet = 'UTF-8'; // Ensure this is set

                    // Recipients
                    $mail->setFrom('gaikwadrutuja363@gmail.com', 'Audio Insights'); // Sender's email and name
                    $mail->addAddress($patientEmail, $patientName); // Recipient's email and name

                    // Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Appointment Confirmation - Audio Insight';
                    $mail->Body = "
                        <h1>Appointment Confirmation</h1>
                        <p>Dear $patientName,</p>
                        <p>Your appointment has been successfully booked. Here are the details:</p>
                        <ul>
                            <li><strong>Patient Name:</strong> $patientName</li>
                            <li><strong>Email:</strong> $patientEmail</li>
                            <li><strong>Phone:</strong> $patientPhone</li>
                            <li><strong>Doctor:</strong> $doctorName</li>
                            <li><strong>Date:</strong> $appointmentDate</li>
                            <li><strong>Time:</strong> $appointmentTime</li>
                        </ul>
                        <p>Thank you for choosing Audio Insight.</p>
                    ";

                    $mail->send();
                    echo " Have greater experience with Audio Insights.";
                } catch (Exception $e) {
                    echo " Email notification could not be sent. Error: {$mail->ErrorInfo}";
                }

            } else {
                echo "Error booking appointment: " . $conn->error;
            }

            $insertAppointment->close();
        } else {
            echo "Sorry, the doctor is not available at the selected time. Try after 1 hour.";
        }
    } else {
        echo "Sorry, the doctor is not available at the selected time. Choose another doctor.";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
