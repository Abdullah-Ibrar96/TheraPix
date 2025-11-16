<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = htmlspecialchars($_POST['title']);

  $image = $_FILES['report_files'];
  $imgName = uniqid() . '-' . basename($image['name']);
  echo $imgName;

  $upload = "uploads/";
  $target = $upload . $imgName;

  $allowed = ['jpg', 'jpeg', 'png', 'gif'];
  $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

  if (!in_array($ext, $allowed)) {
    die("Invalid file type");
  }

  if (move_uploaded_file($image['tmp_name'], $target)) {
    print($image['tmp_name']);
    $sql = "INSERT INTO medicine_prescription (report_title, patient_medical_report) VALUES ('$title', '$imgName')";
    mysqli_query($conn, $sql);
  }

  header("Location: index.php");
}