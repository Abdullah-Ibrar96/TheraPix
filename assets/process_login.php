<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation: Empty fields
    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "Please fill in all fields!";
        $_SESSION['message_type'] = "danger";
        header("Location: header.php");
        exit();
    }

    // Validation: Email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format!";
        $_SESSION['message_type'] = "danger";
        header("Location: header.php");
        exit();
    }

    // Fetch user securely
    $stmt = $conn->prepare("SELECT id, name, password, role, email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // If user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Set session
            // session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            // $_SESSION['role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['status'] = $user['activestatus'];

            header("Location: ../index.php");
        }
    }

    // Invalid credentials
    echo "
    <script>
        alert('Invalid email or password');
        window.location.href='header.php';
    </script>";
    exit();
}
