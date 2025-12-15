<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospital";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve POST data
$patient_id = trim($_POST['patient_id']);
$nrc_number = trim($_POST['nrc_number']);
$doctorId = $_POST['doctorId'];
$date = $_POST['date'];
$time = $_POST['time'];

// Escape input values to prevent SQL injection
$patient_id = $conn->real_escape_string($patient_id);
$nrc_number = $conn->real_escape_string($nrc_number);

// Initialize response array
$response = array();

// Query to check if patient exists
$patient_check_sql = "SELECT id, name, father_name, gender, date_of_birth, nrc_number, full_address, phone_number 
                     FROM patients 
                     WHERE id = ? AND nrc_number = ?";
$stmt = $conn->prepare($patient_check_sql);
$stmt->bind_param("is", $patient_id, $nrc_number); // "i" for integer (patient_id), "s" for string (nrc_number)
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Fetch the patient details
    $patient_data = $result->fetch_assoc();

    // Check if the patient has a history in the patients_history table
    $history_check_sql = "SELECT appointment_id 
                         FROM patients_history 
                         WHERE patient_id = ? 
                         ORDER BY appointment_id DESC 
                         LIMIT 1";
    $stmt_history = $conn->prepare($history_check_sql);
    $stmt_history->bind_param("i", $patient_id); // "i" for integer (patient_id)
    $stmt_history->execute();
    $history_result = $stmt_history->get_result();

    if ($history_result->num_rows > 0) {
        // Fetch the last appointment ID from history
        $history_data = $history_result->fetch_assoc();
        $last_appointment_id = $history_data['appointment_id'];

        // Retrieve the appointment details based on the last appointment ID
        $appointment_sql = "SELECT symptoms, hospital_department 
                           FROM appointments 
                           WHERE id = ?";
        $stmt_appointment = $conn->prepare($appointment_sql);
        $stmt_appointment->bind_param("i", $last_appointment_id); // "i" for integer (appointment_id)
        $stmt_appointment->execute();
        $appointment_result = $stmt_appointment->get_result();

        if ($appointment_result->num_rows > 0) {
            // Fetch the appointment details
            $appointment_data = $appointment_result->fetch_assoc();

            // Collect the data into the response array
            $response['status'] = 'success';
            $response['patient'] = $patient_data;
            $response['appointment'] = $appointment_data;
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Apointmentမှတ်တမ်းမရှိပါ';
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'လူနာမှတ်တမ်းမရှိပါ';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'လူနာအမှတ်နှင့်မှတ်ပုံတင်အမှတ်ကိုက်ညီမှုမရှိပါ';
}

$conn->close();

// Return the response as JSON
echo json_encode($response);
?>
