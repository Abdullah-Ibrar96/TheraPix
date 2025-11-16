<?php
include './assets/config.php';

if (isset($_POST['expertise'])) {
    $expertise = $_POST['expertise'];

    $stmt = $conn->prepare("SELECT sub_profession FROM professions WHERE name = ?");
    $stmt->bind_param("s", $expertise);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}
?>
