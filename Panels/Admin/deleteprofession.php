<?php
include '../../assets/config.php';
// session_start();

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $stmt = $conn->prepare("DELETE FROM professions WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}
header("Location: addprofession.php");
exit;
