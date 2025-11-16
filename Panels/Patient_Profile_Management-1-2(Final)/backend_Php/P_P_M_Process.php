<?php
// session_start();
include("config.php");
if (isset($_POST['patient_submit'])) {

    $users_id = $_POST['users_id'];
    $firstName = $_POST['firstName'];
    $lastName  = $_POST['firstName'];
    $dob     = $_POST['dob'];
    $age     = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $city  = $_POST['city'];
    $mobile_presonal     = $_POST['mobile_presonal'];
    $email = $_POST['email'];
    $emergencyName = $_POST['emergencyName'];
    $emergencyRelationship  = $_POST['emergencyRelationship'];
    $emergencyPhone     = $_POST['emergencyPhone'];

    /* 1. check duplicate email */
   $stmt = $conn->prepare("INSERT INTO patient_profile_management 
   (users_id, first_name, last_name, date_of_birth, age, gender, address, city, phone_number, email, emergency_contact_name, emergency_contact_phone, relationship)
   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
   $stmt->bind_param("sssssssssssss", 
   $users_id,
   $firstName, 
   $lastName, 
   $dob, 
   $age,
   $gender, 
   $address, 
   $city, 
   $mobile_presonal, 
   $email, 
   $emergencyName, 
   $emergencyRelationship, 
   $emergencyPhone);
   $stmt->execute();
    // $conn->query($patientSQL);
    // print_r($result);
    header('Location: Patient_Profile_Management.php');
}


?>