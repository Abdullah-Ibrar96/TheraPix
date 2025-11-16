<?php
include './assets/config.php';

if (isset($_GET['profession_id']) && !empty($_GET['profession_id'])) {
    $profession = $_GET['profession_id'];

    $stmt = $conn->prepare("SELECT id, name FROM doctors WHERE sub_expertise = ?");
    $stmt->bind_param("s", $profession);
    $stmt->execute();
    $result = $stmt->get_result();

    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }

    echo json_encode($doctors);
}
?>

