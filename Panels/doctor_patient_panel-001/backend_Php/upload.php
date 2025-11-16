<?php
include 'config.php';
header('Content-Type: application/json'); // ensure proper AJAX response

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action !== 'create') {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit;
    }

    // ✅ Input sanitization
    $diagnosisInput = htmlspecialchars(trim($_POST['Diagnosis_title'] ?? ''), ENT_QUOTES, 'UTF-8');
    $diagnosticNotes = htmlspecialchars(trim($_POST['Diagnostics'] ?? ''), ENT_QUOTES, 'UTF-8');

    $patient_users_id = 2123;

    
    if (empty($diagnosisInput) || empty($diagnosticNotes)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    // ✅ File validation
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
        exit;
    }

    $image = $_FILES['image'];
    $imgName = uniqid('', true) . '-' . basename($image['name']);
    $uploadDir = __DIR__ . '/uploads/'; // safer absolute path
    $targetPath = $uploadDir . $imgName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type']);
        exit;
    }

    if (move_uploaded_file($image['tmp_name'], $targetPath)) {

        $stmt = $conn->prepare("
            INSERT INTO prescription_management (patient_users_id, Diagnosis_title, image, Diagnostics)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("isss", $patient_users_id, $diagnosisInput, $imgName, $diagnosticNotes);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Image uploaded successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error while saving record']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Error moving uploaded file']);
    }
}
?>
