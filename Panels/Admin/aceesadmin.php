<?php
session_start();
if (!($_SESSION['user_role'] === 'admin')) {
  // header("Location: admin.php");
  echo "Access denied for this page.";
  exit;
}
