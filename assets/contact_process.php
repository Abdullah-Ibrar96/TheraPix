<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $reason  = trim($_POST['reason']);
    $message = trim($_POST['message']);

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($reason) || empty($message)) {
        echo "<script>alert('Please fill in all fields!'); window.history.back();</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address!'); window.history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, reason, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $reason, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message submitted successfully!'); window.location.href='../contact.php';</script>";
    } else {
        echo "<script>alert('Database error!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
