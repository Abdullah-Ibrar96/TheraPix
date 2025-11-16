<?php
include '../../assets/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = intval($_POST['id']);
    $value = $_POST['value'];
    $type = $_POST['type']; // role or status

    // Validate type
    if (!in_array($type, ['role', 'status'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid update type']);
        exit;
    }

    // Validate role values
    if ($type == 'role' && !in_array($value, ['admin', 'doctor', 'user'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid role']);
        exit;
    }

    // Validate status values
    if ($type == 'status' && !in_array($value, ['Active', 'Disabled'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }

    // Prepare SQL
    $sql = "UPDATE users SET $type = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $value, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed']);
    }
}
?>
