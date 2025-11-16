<?php
include './assets/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = htmlspecialchars($_POST['description']);

  $image = $_FILES['image'];

  $imgName = uniqid() . '-' . basename($image['name']);

  //   echo $imgName;

  $upload = "uploads/";
  $target = $upload . $imgName;

  $allowed = ['jpg', 'jpeg', 'png', 'gif'];
  $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

  if (!in_array($ext, $allowed)) {
    die("Invalid file type");
  }

  if (move_uploaded_file($image['tmp_name'], $target)) {
    // print($image['tmp_name']);
    $sql = "INSERT INTO our_gallery (image_path, description) VALUES ('$target', '$title')";
    mysqli_query($conn, $sql);
  }

  header("Location: index.php");
}
?>

<form method="POST" enctype="multipart/form-data" class="space-y-4">

  <textarea name="description" placeholder="Description" required
    class="w-full border p-2 rounded"></textarea>
  <input type="file" name="image" class="w-full border p-2 rounded">
  <button type="submit" name="addGalleryItem"
    class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Add Item</button>
</form>