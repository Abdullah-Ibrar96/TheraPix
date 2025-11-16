<?php
session_start();
include './assets/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
  die("Unauthorized. Please log in as user.");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, c.quantity, i.name, i.price, i.image
FROM cart c
JOIN items i ON c.item_id = i.id
WHERE c.user_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<h2>Your Cart</h2>
<table>
  <tr>
    <th>Image</th>
    <th>Item</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Subtotal</th>
  </tr>

  <?php while ($row = $result->fetch_assoc()):
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
  ?>
    <tr>
      <td><img src="Panels/Admin/<?= htmlspecialchars($row['image']) ?>" width="50"></td>
      <td><?= htmlspecialchars($row['title']) ?></td>
      <td><?= $row['quantity'] ?></td>
      <td>$<?= number_format($row['price'], 2) ?></td>
      <td>$<?= number_format($subtotal, 2) ?></td>
    </tr>
  <?php endwhile; ?>
</table>

<h3>Total: $<?= number_format($total, 2) ?></h3>