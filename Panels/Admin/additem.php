<?php
require './aceesadmin.php';
include '../../assets/config.php';

// ---------------- ADD ITEM ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addItem'])) {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $discount = $_POST['discount'];
  $stock = $_POST['stock'];
  $status = $_POST['status'];

  // Handle image upload
  $image = 'uploads/default.png';
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    $image = $targetDir . time() . "_" . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $image);
  }

  $stmt = $conn->prepare("INSERT INTO items (name, description, price, discount, stock, status, image) 
                            VALUES (?,?,?,?,?,?,?)");
  $stmt->bind_param("ssdiiss", $name, $description, $price, $discount, $stock, $status, $image);
  $stmt->execute();
  header("Location: additem.php");
  exit();
}

// ---------------- DELETE ITEM ----------------
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("DELETE FROM items WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: items.php?deleted=1");
  exit();
}

// ---------------- FETCH ALL ITEMS ----------------
$result = $conn->query("SELECT * FROM items ORDER BY id DESC");
$items = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Inventory Management</title>
  <script src="https://kit.fontawesome.com/a2e0e6ad5f.js" crossorigin="anonymous"></script>
  <script>
    // JS Preview Function
    function previewItem(item) {
      document.getElementById('previewImage').src = item.image;
      document.getElementById('previewName').textContent = item.name;
      document.getElementById('previewDesc').textContent = item.description;
      document.getElementById('previewPrice').textContent = "$" + item.price;
      document.getElementById('previewDiscount').textContent = "-$" + item.discount;
      document.getElementById('previewFinal').textContent = "$" + (item.price - item.discount).toFixed(2);
      document.getElementById('previewStock').textContent = item.stock + " available";
      document.getElementById('previewStatus').textContent = item.status;
    }
  </script>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">

  <div class="grid grid-cols-3 gap-8">

    <!-- ADD NEW ITEM -->
    <div class="bg-white rounded-2xl shadow-2xl p-8">
      <h2 class="text-2xl font-semibold mb-6">Add New Item</h2>
      <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="text" name="name" placeholder="Item Name" required
          class="w-full border p-2 rounded">
        <textarea name="description" placeholder="Description" required
          class="w-full border p-2 rounded"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required
          class="w-full border p-2 rounded">
        <input type="number" step="0.01" name="discount" placeholder="Discount" value="0"
          class="w-full border p-2 rounded">
        <input type="number" name="stock" placeholder="Stock" required
          class="w-full border p-2 rounded">
        <select name="status" class="w-full border p-2 rounded">
          <option>In Stock</option>
          <option>Low Stock</option>
          <option>Out of Stock</option>
          <option>Discontinued</option>
        </select>
        <input type="file" name="image" class="w-full border p-2 rounded">
        <button type="submit" name="addItem"
          class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Add Item</button>
      </form>
    </div>

    <!-- ITEMS LIST -->
    <div class="col-span-2 bg-white rounded-2xl shadow-2xl p-8">
      <h2 class="text-2xl font-semibold mb-6">All Inventory Items</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($items as $item): ?>
          <div class="bg-white border border-gray-200 rounded-xl p-4 item-card">
            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
              class="w-full h-40 object-cover rounded-lg mb-3">
            <h3 class="font-semibold text-gray-800 text-lg"><?= htmlspecialchars($item['name']) ?></h3>
            <p class="text-gray-600 text-sm mb-2"><?= htmlspecialchars($item['description']) ?></p>
            <div class="flex justify-between items-center mb-2">
              <span class="text-blue-600 font-bold">$<?= number_format($item['price'], 2) ?></span>
              <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full"><?= $item['status'] ?></span>
            </div>
            <div class="text-sm text-gray-500">Stock: <?= $item['stock'] ?> units</div>

            <div class="flex gap-2 mt-3">
              <button onclick='previewItem(<?= json_encode($item) ?>)'
                class="flex-1 bg-blue-100 hover:bg-blue-200 text-blue-700 py-2 px-3 rounded text-sm font-medium">
                <i class="fas fa-eye mr-1"></i>View
              </button>
              <a href="edit.php?id=<?= $item['id'] ?>"
                class="flex-1 text-center bg-yellow-100 hover:bg-yellow-200 text-yellow-700 py-2 px-3 rounded text-sm font-medium">
                <i class="fas fa-edit mr-1"></i>Edit
              </a>
              <a href="items.php?delete=<?= $item['id'] ?>"
                onclick="return confirm('Are you sure you want to delete this item?');"
                class="flex-1 text-center bg-red-100 hover:bg-red-200 text-red-700 py-2 px-3 rounded text-sm font-medium">
                <i class="fas fa-trash mr-1"></i>Delete
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

  <!-- PREVIEW SECTION (always visible at bottom) -->
  <div class="mt-10 bg-white rounded-2xl shadow-2xl p-8">
    <h2 class="text-2xl font-semibold mb-6">Item Preview</h2>
    <div class="grid grid-cols-2 gap-6">
      <div class="bg-gray-100 rounded-lg p-4 text-center">
        <img id="previewImage" src="https://placehold.co/300x200" alt="Preview"
          class="mx-auto rounded-lg mb-3">
        <p class="text-gray-500 text-sm">Image preview will appear here</p>
      </div>
      <div class="space-y-4">
        <h3 id="previewName" class="text-xl font-semibold">Select an item</h3>
        <p id="previewDesc" class="text-gray-600">Details will appear here...</p>
        <div><strong>Price:</strong> <span id="previewPrice">$0.00</span></div>
        <div><strong>Discount:</strong> <span id="previewDiscount">-$0.00</span></div>
        <div><strong>Final Price:</strong> <span id="previewFinal">$0.00</span></div>
        <div><strong>Stock:</strong> <span id="previewStock">0 available</span></div>
        <div><strong>Status:</strong> <span id="previewStatus">None</span></div>
      </div>
    </div>
  </div>

</body>

</html>