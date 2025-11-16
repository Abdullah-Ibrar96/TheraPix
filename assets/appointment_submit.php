<?php
session_start();
include 'config.php'; // your DB connection file

$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['appointment_date'];
// $therapist = $_POST['therapistname'];
// $sessionType = $_POST['therapist_profession'];
$therapist = $_POST['therapist_name'];
$sessionType = $_POST['session_type'];


// Insert into DB
$stmt = $conn->prepare("INSERT INTO appointments (first_name, last_name, email, phone, appointment_date, therapist_name, session_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("sssssss", $firstName, $lastName, $email, $phone, $date, $therapist, $sessionType);

if ($stmt->execute()) {
    //  Show alert and then redirect
    echo "<script>alert('Appointment confirmed successfully!'); window.location.href='../appoinment.php';</script>";
} else {
    // Show error
    echo "Error booking appointment: " . $stmt->error;
}
