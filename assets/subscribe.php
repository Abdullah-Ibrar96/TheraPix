<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address'); window.history.back();</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        echo "<script>alert('Subscribed successfully!'); window.history.back();</script>";
    } else {
        if ($conn->errno === 1062) {
            echo "<script>alert('This email is already subscribed.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Subscription failed: {$stmt->error}'); window.history.back();</script>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>
