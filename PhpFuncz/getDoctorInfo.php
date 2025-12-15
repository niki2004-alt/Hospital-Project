<?php

$conn = new mysqli('localhost', 'root', '', 'hospital');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_GET['doctor_id']) && isset($_GET['specialty_id'])) {
    $doctor_id = intval($_GET['doctor_id']);
    $specialty_id = intval($_GET['specialty_id']);
    // Use $specialty_id if needed in the query.
}
$stmt = $conn->prepare("SELECT Doctors.name, Specialties.specialty_name AS specialty 
                        FROM Doctors 
                        JOIN Specialties ON Doctors.specialty_id = Specialties.id 
                        WHERE Doctors.id = ? AND Doctors.specialty_id = ?");
if (!$stmt) {
    die("Query preparation failed: " . $conn->error);
}
$stmt->bind_param("ii", $doctor_id, $specialty_id);

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    echo json_encode($doctor);
} else {
    echo json_encode(["error" => "No doctor found"]);
}


$stmt->close();
$conn->close();

?>
