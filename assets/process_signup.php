<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    // $role     = $_POST['role'];

    // Validate required fields
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['message'] = "All fields are required!";
        $_SESSION['message_type'] = "danger";
        header("Location: header.php");
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format!";
        $_SESSION['message_type'] = "danger";
        header("Location: header.php");
        exit();
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['message'] = "This email is already registered. Please login or use another email.";
        $_SESSION['message_type'] = "danger";
        $stmt->close();
        $conn->close();
        header("Location: header.php");
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $name, $email, $hashed_password);

    if ($insert->execute()) {
        $_SESSION['message'] = "Registration successful! Please login.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error during registration: " . $insert->error;
        $_SESSION['message_type'] = "danger";
    }

    $insert->close();
    $stmt->close();
    $conn->close();

    header("Location: header.php");
    exit();
}
