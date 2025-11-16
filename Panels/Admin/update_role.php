<?php
include '../../assets/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $role = $_POST['role'];

    if (!in_array($role, ['admin', 'doctor', 'user'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid role']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $role, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update role']);
    }
}
?>
