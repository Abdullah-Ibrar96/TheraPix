<?php 
$therapistId = $_POST['therapist_id'];

$stmt = $conn->prepare("INSERT INTO appointments 
    (first_name, last_name, email, phone, appointment_date, therapist_id, session_type, status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

$stmt->bind_param("sssssis", $firstName, $lastName, $email, $phone, $appointmentDate, $therapistId, $sessionType);
$stmt->execute();

?>