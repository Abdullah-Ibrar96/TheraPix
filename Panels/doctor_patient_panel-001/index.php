<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>

<head>
  <title>Image Gallery</title>
  <style>
    img {
      width: 150px;
      height: auto;
    }

    .gallery {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .item {
      border: 1px solid #ccc;
      padding: 10px;
    }
  </style>
</head>

<body>
  <h2>Upload Image</h2>
  <form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Image title" required>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Upload</button>
  </form>

  <hr>
  <h2>Gallery</h2>
  <div class="gallery">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<div class='item'>
              <p><strong>{$row['title']}</strong></p>
              <img src='uploads/{$row['image']}' alt='{$row['title']}'>
              <p>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Delete this image?')\">Delete</a>
              </p>
            </div>";
    }
    ?>
  </div>
</body>

</html>