<?php

$host = 'localhost';
$dbname = 'hospital';
$username = 'root';
$password = '';
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get doctor ID and date from AJAX request
$doctorId = $_GET['doctor_id'];
$date = $_GET['date'];

// Query to get available time slots for the specified doctor and date
$query = $pdo->prepare("SELECT time_slot FROM doctor_availability WHERE doctor_id = :doctor_id AND date = :date AND is_available = 1");
$query->execute(['doctor_id' => $doctorId, 'date' => $date]);

// Fetch results
$timeSlots = $query->fetchAll(PDO::FETCH_COLUMN);

// Set content type to application/json
header('Content-Type: application/json');

// Return the available time slots as a JSON response
echo json_encode($timeSlots);
?>