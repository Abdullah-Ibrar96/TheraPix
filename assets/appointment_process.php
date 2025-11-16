<?php
require 'config.php';

// Get data from form
$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service_required = $_POST['service_required'];
$message = $_POST['message'];
$appointment_type = $_POST['appointment_type'];
$referral_source = $_POST['referral_source'];

$sql = "INSERT INTO contact_appointments (full_name, email, phone, service_required, message, appointment_type, referral_source) VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);  // DEBUG
}

$stmt->bind_param("sssssss", $full_name, $email, $phone, $service_required, $message, $appointment_type, $referral_source);

if ($stmt->execute()) {
    echo "<script>alert('Appointment submitted successfully!'); window.history.back();</script>";
} else {
    echo "<script>alert('Submission failed: {$stmt->error}'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
