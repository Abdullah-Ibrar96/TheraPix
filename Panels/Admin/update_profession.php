<?php
include '../../assets/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $doctorId = intval($_POST['doctor_id']);
  $professionId = intval($_POST['profession_id']);

  if ($doctorId > 0 && $professionId > 0) {
    $stmt = $conn->prepare("UPDATE users SET profession_id=? WHERE id=? AND role='doctor'");
    $stmt->bind_param("ii", $professionId, $doctorId);
    $stmt->execute();
  }
}

header("Location: addprofession.php"); // Change to your doctors list file
exit;
