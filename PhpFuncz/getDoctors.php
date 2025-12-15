<?php
// Set the content type to JSON
header('Content-Type: application/json');

// Database connection
$mysqli = new mysqli("localhost", "root", "", "hospital");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $specialtyId = $data['specialty_id'];

    $query = $mysqli->prepare("SELECT id, name FROM doctors WHERE specialty_id = ?");
    $query->bind_param("i", $specialtyId);
    $query->execute();
    $result = $query->get_result();

    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }

    echo json_encode($doctors);
    $query->close();
}

$mysqli->close();
?>
