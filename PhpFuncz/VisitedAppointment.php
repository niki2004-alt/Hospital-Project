<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve POST data
$patient_id = $_POST['patient_id'];
$doctor_id = $_POST['doctor_id'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$hospital_department = $_POST['hospital_department'];
$symptoms = $_POST['symptoms'];

// Step 1: Insert into the `appointment` table
$sql_appointment = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, hospital_department, symptoms) 
                    VALUES ('$patient_id', '$doctor_id', '$appointment_date', '$appointment_time', '$hospital_department', '$symptoms')";

if ($conn->query($sql_appointment) === TRUE) {
    // Step 2: Retrieve the last inserted appointment_id
    $appointment_id = $conn->insert_id;  // Get the last inserted ID

    // Step 3: Insert into the `patient_history` table using the `appointment_id`
    $sql_patient_history = "INSERT INTO patients_history (patient_id, appointment_id, symptoms, hospital_department, date)
                            VALUES ('$patient_id', '$appointment_id', '$symptoms', '$hospital_department', '$appointment_date')";

    if ($conn->query($sql_patient_history) === TRUE) {
        echo "Appointment and patient history added successfully.";
        header('Location: ../pages/appointment1.php');
    } else {
        echo "Error inserting patient history: " . $conn->error;
    }
} else {
    echo "Error inserting appointment: " . $conn->error;
}

$conn->close();
?>
