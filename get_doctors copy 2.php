<?php
include './assets/config.php';

if (isset($_GET['profession_id'])) {
    $professionId = intval($_GET['profession_id']);

    $stmt = $conn->prepare("SELECT id, name FROM users WHERE role='doctor' AND profession_id=?");
    $stmt->bind_param("i", $professionId);
    $stmt->execute();
    $result = $stmt->get_result();

    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }

    echo json_encode($doctors);
}
