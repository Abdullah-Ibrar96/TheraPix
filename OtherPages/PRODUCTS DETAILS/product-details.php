<?php
include '../../assets/config.php';  // adjust path based on your folder structure

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM items WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
?>

<div class="product-details">
  <img src="../../Panels/Admin/<?= htmlspecialchars($item['image']) ?>" alt="Product">

  <h1><?= htmlspecialchars($item['name']) ?></h1>
  <p><?= htmlspecialchars($item['description']) ?></p>
  <p><strong>Price:</strong> $<?= number_format($item['price'] - $item['discount'], 2) ?></p>
  <p><strong>Status:</strong> <?= htmlspecialchars($item['status']) ?></p>
  <p><strong>Stock:</strong> <?= htmlspecialchars($item['stock']) ?> available</p>
</div>