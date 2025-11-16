<?php
include './assets/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = htmlspecialchars($_POST['captionGallery']);
  $caption = htmlspecialchars($_POST['description']);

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
    $sql = "INSERT INTO our_gallery (image_path, caption, description) VALUES ('$target', '$caption' , '$title')";
    mysqli_query($conn, $sql);
  }

  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/Css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Image Upload Template</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
    }

    input[type="file"],
    input[type="text"],
    textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #218838;
    }

    .output {
      margin-top: 20px;
      text-align: center;
    }

    #outputImage {
      max-width: 100%;
      height: auto;
    }
  </style>
</head>

<body>

  <div class="container">
    <h1>Upload Your Image</h1>
    <button class="ourgallery-image-button"><a href="./Panels/Admin/admin.php">To Admin Panel</a></button>
    <form method="POST" enctype="multipart/form-data" id="imageForm">
      <input type="file" name="image" id="image" accept="image/*" required>
      <input type="text" name="captionGallery" id="captionInput" placeholder="Enter Caption" required>
      <textarea name="description" id="descriptionInput" placeholder="Enter Description" required></textarea>
      <button type="submit" name="addGalleryItem">Submit</button>
    </form>

    <section class="gallery mt-5 " data-aos="fade-up">
      <div class="container">
        <div class="g-head">
          <h1 class="heading text-center">Our Gallery</h1>
          <?php
          include './assets/config.php';
          ?>
        </div>
        <div class="row g-4" data-aos="fade-up" data-aos-delay="100">

          <?php
          $result = mysqli_query($conn, "SELECT * FROM our_gallery");
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='col-md-4'>
                            <div class='gallery-item'>
                                <img src='{$row['image_path']}' alt='{$row['description']}' class='img-fluid w-100' loading='lazy' style='height:120px; object-fit:cover; border-radius:8px;'>
                                <div class='gallery-overlay'>
                                </div>
                            </div>
                            </div>";
          }
          ?>

        </div>
      </div>
    </section>


</body>

</html>