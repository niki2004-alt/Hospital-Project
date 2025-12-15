<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve POST data
$doctor_id = $_POST['doctor_id'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$Patient_id = $_POST['patient_id'];
$name = $_POST['name'];
$fatherName = $_POST['fatherName'];
$gender = $_POST['gender'];
$hospital_department = $_POST['hospital_department'];
$dob = $_POST['dob'];
$x_nrc1mm = $_POST['x_nrc1mm'];
$x_nrc2mm = $_POST['x_nrc2mm'];
$x_nrc3mm = $_POST['x_nrc3mm'];
$x_nrc4mm = $_POST['x_nrc4mm'];
$combined_nrc = "$x_nrc1mm/$x_nrc2mm($x_nrc3mm)$x_nrc4mm";
$full_address = $_POST['full_address'];
$phone_number = $_POST['phone_number'];
$symptoms = $_POST['symptoms'];

// Use prepared statements for insertion
$patient_sql = $conn->prepare("INSERT INTO patients (name, father_name, nrc_number, gender, phone_number, full_address, date_of_birth) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
$patient_sql->bind_param("sssssss", $name, $fatherName, $combined_nrc, $gender, $phone_number, $full_address, $dob);

if ($patient_sql->execute()) {
    $patient_id = $conn->insert_id;

    // Insert appointment
    $appointment_sql = $conn->prepare("INSERT INTO appointments (doctor_id, patient_id, appointment_time, appointment_date, symptoms, hospital_department) 
                                      VALUES (?, ?, ?, ?, ?, ?)");
    $appointment_sql->bind_param("iissss", $doctor_id, $patient_id, $appointment_time, $appointment_date, $symptoms, $hospital_department);

    if ($appointment_sql->execute()) {
        $appointment_id = $conn->insert_id;

        // Insert patient history
        $patientHis_sql = $conn->prepare("INSERT INTO patients_history (patient_id, appointment_id, symptoms, hospital_department, date) 
                                         VALUES (?, ?, ?, ?, ?)");
        $patientHis_sql->bind_param("iisss", $patient_id, $appointment_id, $symptoms, $hospital_department, $appointment_date);

        if ($patientHis_sql->execute()) {
            echo "Appointment created successfully";
            header('Location: ../pages/appointment1.php');
        } else {
            echo "Error inserting patient history: " . $conn->error;
        }
    } else {
        echo "Error inserting appointment: " . $conn->error;
    }
} else {
    echo "Error inserting patient: " . $conn->error;
}

// Close the statements and connection
$patient_sql->close();
$appointment_sql->close();
$patientHis_sql->close();
$conn->close();

?>