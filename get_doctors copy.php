<?php
include './assets/config.php';

if (isset($_GET['profession'])) {
  $profession = mysqli_real_escape_string($conn, $_GET['profession']);
  $sql = "SELECT id, name FROM users WHERE role='doctor' AND profession='$profession'";
  $res = mysqli_query($conn, $sql);

  echo "<option value=''>-- Select Doctor --</option>";
  while ($row = mysqli_fetch_assoc($res)) {
    echo "<option value='" . $row['id'] . "'>Dr. " . $row['name'] . "</option>";
  }
}
