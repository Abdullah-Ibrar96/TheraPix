<?php
// session_start();
include("config.php");

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';
if ($action === 'create') {
    $medName = $data['medName1'];
    $dosage = $data['dosage1'];
    $frequency = $data['frequency1'];
    $duration = $data['duration1'];
    $patient_users_id = 2123;

    $stmt = $conn->prepare("
    UPDATE prescription_management 
    SET medName = ?, 
        dosage = ?, 
        frequency = ?, 
        duration = ?
    WHERE patient_users_id = ?
    ");
    $stmt->bind_param("ssssi", $medName, $dosage, $frequency, $duration, $patient_users_id);
    $stmt->execute();

    echo json_encode(['message' => 'Prescription created']);
}

elseif ($action === 'createVitals') {
    $bp = $data['bp1'];
    $hr = $data['hr1'];
    $temp = $data['temp1'];
    $patient_users_id = 2123;

    $stmt = $conn->prepare("
    UPDATE prescription_management 
    SET bp = ?, 
        hr = ?, 
        temp = ?
    WHERE patient_users_id = ?
    ");
    $stmt->bind_param("sssi", $bp, $hr, $temp, $patient_users_id);
    $stmt->execute();

    echo json_encode(['message' => 'Prescription created']);
}
echo "This is testing";
?>