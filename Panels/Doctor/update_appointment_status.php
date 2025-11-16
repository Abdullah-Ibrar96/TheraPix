<?php
include '../../assets/config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$appointment_id = intval($_POST['appointment_id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$appointment_id || !in_array($status, ['approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit;
}

$stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $appointment_id);
$success = $stmt->execute();

echo json_encode([
    'success' => $success,
    'message' => $success ? "Appointment $status successfully!" : "Failed to update appointment."
]);
