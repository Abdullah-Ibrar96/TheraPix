<?php
require './aceesadmin.php';
include '../../assets/config.php';
// session_start();

if (!isset($_GET['id'])) {
  header("Location: addprofession.php");
  exit;
}

$id = intval($_GET['id']);

// Update profession
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $newName = trim($_POST['profession_name']);
  if (!empty($newName)) {
    $stmt = $conn->prepare("UPDATE professions SET name=? WHERE id=?");
    $stmt->bind_param("si", $newName, $id);
    $stmt->execute();
  }
  header("Location: addprofession.php");
  exit;
}

// Get current profession
$stmt = $conn->prepare("SELECT * FROM professions WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$profession = $stmt->get_result()->fetch_assoc();
?>


<h2>Edit Profession</h2>
<div class="add-profession">
  <div class="input-group" style="display: flex;">
    <form method="POST">
      <input type="text" name="profession_name" value="<?= htmlspecialchars($profession['name']); ?>" required>
      <button type="submit">Update</button>
    </form>
  </div>
</div>