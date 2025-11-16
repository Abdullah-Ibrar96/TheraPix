<?php
require './aceesadmin.php';
include '../../assets/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedAdmin - Doctors Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --sidebar-width: 250px;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f7fb;
      color: #333;
      overflow-x: hidden;
    }
    #sidebar {
      height: 100vh;
      width: var(--sidebar-width);
      position: fixed;
      background: var(--primary);
      color: white;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
    }
    #sidebar .sidebar-header {
      padding: 20px;
      background: var(--secondary);
    }
    #sidebar ul li a {
      padding: 15px 25px;
      display: block;
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      transition: all 0.3s;
    }
    #sidebar ul li a:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }
    #content {
      width: calc(100% - var(--sidebar-width));
      margin-left: var(--sidebar-width);
      min-height: 100vh;
    }
    .appointment-table {
      background: white;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }
    .appointment-table th {
      background: #f8f9fa;
      font-weight: 600;
    }
    .btn-border {
      border: 2px solid var(--primary);
      color: var(--primary);
    }
    .btn-border:hover {
      background: var(--primary);
      color: white;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <!-- <nav id="sidebar">
    <div class="sidebar-header">
      <h3>Admin</h3>
    </div>
    <ul class="list-unstyled components">
      <li><a href="index.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
      <li><a href="#"><i class="fas fa-user-md"></i> Doctors</a></li>
      <li><a href="patient.php"><i class="fas fa-user-injured"></i> Patients</a></li>
      <li><a href="../../assets/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav> -->

  <!-- Content -->
  <div id="content">
    <?php require "adminnavbar.php"; ?>

    <div class="container-fluid mt-4">
      <div class="card appointment-table">
        <div class="card-header bg-white">
          <h5 class="mb-0">Doctors List</h5>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Expertise</th>
                  <th>Sub Expertise</th>
                  <th>Joining Date</th>
                  <th>Email</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $query = "SELECT id, name, expertise, sub_expertise, joining_date, email FROM doctors";
                $result = $conn->query($query);

                if ($result && $result->num_rows > 0) {
                  while ($doctor = $result->fetch_assoc()) {
                    echo "
                    <tr>
                      <td>{$doctor['id']}</td>
                      <td>{$doctor['name']}</td>
                      <td>{$doctor['expertise']}</td>
                      <td>{$doctor['sub_expertise']}</td>
                      <td>{$doctor['joining_date']}</td>
                      <td>{$doctor['email']}</td>
                      <td>
                        <a href='add_doctors_panel.php?email=" . urlencode($doctor['email']) . "' class='btn btn-sm btn-border'>
                          View / Edit
                        </a>
                      </td>
                    </tr>";
                  }
                } else {
                  echo "<tr><td colspan='7' class='text-center'>No doctors found</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
