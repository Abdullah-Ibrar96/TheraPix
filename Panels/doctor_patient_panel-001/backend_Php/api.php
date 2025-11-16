<?php
require 'db.php';
header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET' && $_GET['action'] === 'read') {
    // READ
    // $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
    $query = ("SELECT * FROM tasks ORDER BY id DESC");
    $result = mysqli_query($conn, $query);
    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        // print_r($result);
        // print_r($row);
        $tasks[] = $row;
    }
    echo json_encode($tasks);
    exit;
}
$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

if ($action === 'create') {
    $medName1 = $conn->real_escape_string($data['medName1']);
    $dosage1 = $conn->real_escape_string($data['dosage1']);
    $frequency1 = $conn->real_escape_string($data['frequency1']);
    $duration1 = $conn->real_escape_string($data['duration1']);

    $stmt = $conn->prepare("INSERT INTO prescription_management 
   (medName, dosage, frequency, duration, patient_users_id)
   VALUES (?, ?, ?, ?, ?");
   $stmt->bind_param("sssss",
   $medName1,
   $dosage1,
   $frequency1,
   $duration1);
   $stmt->execute();
   echo json_encode(['message' => 'Task created']);
} elseif ($action === 'update') {
    $id = (int)$data['id'];
    $name = $conn->real_escape_string($data['name']);
    $conn->query("UPDATE tasks SET name='$name' WHERE id=$id");
    echo json_encode(['message' => 'Task updated']);
} elseif ($action === 'delete') {
    $id = (int)$data['id'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
    echo json_encode(['message' => 'Task deleted']);
} else {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid action']);
}
// medName, dosage, frequency, duration, patient_users_id