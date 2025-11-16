<?php
require './aceesadmin.php';
include '../../assets/config.php'; // DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$category = $_POST['category'];
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$discount = $_POST['discount_value'] ?? 0;
$discountType = $_POST['discount_type'] ?? 'fixed';
$stock = $_POST['stock'];
$status = $_POST['status'];

// Handle image upload
$image = null;
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
mkdir($targetDir, 0777, true);
}
$fileName = time() . "_" . basename($_FILES['image']['name']);
$targetFile = $targetDir . $fileName;

if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
$image = $fileName;
}
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO items
(category, name, description, price, discount_value, discount_type, stock, status, image)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
"sssdsdiss",
$category,
$name,
$description,
$price,
$discount,
$discountType,
$stock,
$status,
$image
);

if ($stmt->execute()) {
echo "<script>
  alert('Item added successfully!');
  window.location.href = 'items_list.php';
</script>";
} else {
echo "Error: " . $stmt->error;
}
}