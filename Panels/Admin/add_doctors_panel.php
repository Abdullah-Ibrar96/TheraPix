<?php
// session_start();
include '../../assets/config.php';
require './aceesadmin.php';

if (isset($_POST['btn-submit'])) {
  $id = htmlspecialchars($_POST['doctor-id']);
  $name = htmlspecialchars($_POST['doctor-name']);
  $expertise = htmlspecialchars($_POST['doctor-expertise']);
  $subexpertise = htmlspecialchars($_POST['sub-doctor-expertise']);
  $joiningdate = htmlspecialchars($_POST['joining-date']);
  $previoushospital = htmlspecialchars($_POST['previous-hospitals']);
  $timings = htmlspecialchars($_POST['available-timings']);
  $email = htmlspecialchars($_POST['doctor-email']);

  $image = $_FILES['image'];
  // print_r($image);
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
    print($image['tmp_name']);
    $sql = "INSERT INTO doctors 
    (id, name, expertise, joining_date, previous_hospitals, available_timings, image_path, email, sub_expertise) 
    VALUES ('$id','$name','$expertise','$joiningdate','$previoushospital','$timings','$target','$email', '$subexpertise')";
    mysqli_query($conn, $sql);
  }

  header("Location: all_doctors.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <title>Doctor Profile Form</title>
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
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #333;
    }

    .profile-form {
      display: flex;
      flex-direction: column;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      margin-bottom: 5px;
      font-weight: bold;
    }

    input,
    select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 100%;
    }

    .submit-button {
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }

    .submit-button:hover {
      background-color: #0056b3;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Doctor Profile</h1>
    <form class="profile-form" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="doctor-image">Profile Picture:</label>
        <input type="file" id="doctor-image" name="image" required>
      </div>
      <?php
      include '../../assets/config.php';
      // $email = "Anwar@gmail.com";
      // $email = "abdullahabrar39811@gmail.com";
      $email = $_GET['email'];
      // echo ($email);

      $result = mysqli_query($conn, "SELECT * FROM users WHERE email ='$email'");
      while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='form-group'>
            <label for='doctor-id'>ID:</label>
          <input type='text' id='doctor-id' name='doctor-id' required value='{$row['id']}' readonly>
          </div>
          <div class='form-group'>
            <label for='doctor-name'>Name:</label>
            <input type='text' id='doctor-name' name='doctor-name' value='{$row['name']}' required readonly>
          </div>
          <div class='form-group'>
            <label for='doctor-name'>E-mail</label>
            <input type='text' id='doctor-email' name='doctor-email' value='{$row['email']}' required readonly>
          </div>";
      }
      ?>
      <div class="form-group">
        <label for="doctor-name">Select Expertise</label>
        <select class="form-group" id="profession" name="doctor-expertise" required>
          <option value="">-- Select Expertise --</option>
          <?php
          include '../../assets/config.php';

          $result = mysqli_query($conn, "SELECT * FROM professions");
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . htmlspecialchars($row['name']) . "'>" . htmlspecialchars($row['name']) . "</option>
          ";
          }
          ?>
          <?php
          // $professions = $conn->query("SELECT * FROM professions");
          // while ($p = $professions->fetch_assoc()) {
          //   echo "";
          // }
          ?>
        </select>
        <label for="doctor-name">Select Sub Expertise</label>
        <select class="form-group" id="profession" name="sub-doctor-expertise" required>
          <option value="">-- Select Sub Expertise --</option>
          <?php
          include '../../assets/config.php';
          // $email = "Anwar@gmail.com";
          $email = $_SESSION['email'];

          $result = mysqli_query($conn, "SELECT * FROM professions");
          while ($row = mysqli_fetch_assoc($result)) {
            echo "
          <option value='" . htmlspecialchars($row['sub_profession']) . "'>" . htmlspecialchars($row['sub_profession']) . "</option>
          ";
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label for="joining-date">Joining Date:</label>
        <input type="date" id="joining-date" name="joining-date" required>
      </div>
      <div class="form-group">
        <label for="previous-hospitals">Previous Hospitals:</label>
        <input type="text" id="previous-hospitals" name="previous-hospitals" required>
      </div>
      <div class="form-group">
        <label for="available-timings">Available Timings:</label>
        <input type="text" id="available-timings" name="available-timings" required>
      </div>
      <button type="submit" class="submit-button" name="btn-submit">Submit</button>
      <?php
      // header("Location: all_doctors.php")
      ?>
    </form>
  </div>
</body>

</html>
 <script>
        $(document).ready(function() {
            $('#main-expertise').on('change', function() {
                const expertise = $(this).val();

                if (expertise !== '') {
                    // Fetch related sub-expertise via AJAX
                    $.ajax({
                        url: 'fetch_sub_expertise.php',
                        method: 'POST',
                        data: { expertise: expertise },
                        dataType: 'json',
                        success: function(response) {
                            $('#sub-expertise').empty();
                            $('#sub-expertise').append('<option value="">-- Select Sub Expertise --</option>');

                            if (response.length > 0) {
                                $.each(response, function(index, item) {
                                    $('#sub-expertise').append('<option value="' + item.sub_profession + '">' + item.sub_profession + '</option>');
                                });
                            } else {
                                $('#sub-expertise').append('<option value="">No Sub Expertise Found</option>');
                            }
                        },
                        error: function() {
                            alert("Error fetching data. Please try again.");
                        }
                    });
                } else {
                    $('#sub-expertise').html('<option value="">-- Select Sub Expertise --</option>');
                }
            });
        });
    </script>