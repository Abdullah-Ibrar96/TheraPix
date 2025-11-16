<?php
require './aceesadmin.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedAdmin - Appointment Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --secondary: #3f37c9;
      --success: #4cc9f0;
      --light: #f8f9fa;
      --dark: #212529;
      --danger: #e63946;
      --warning: #fca311;
      --sidebar-width: 250px;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f5f7fb;
      overflow-x: hidden;
      color: #333;
    }

    /* Sidebar */
    #sidebar {
      height: 100vh;
      width: var(--sidebar-width);
      position: fixed;
      top: 0;
      left: 0;
      background: var(--primary);
      color: white;
      transition: all 0.3s;
      z-index: 1000;
      box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
    }

    #sidebar .sidebar-header {
      padding: 20px;
      background: var(--secondary);
    }

    #sidebar ul.components {
      padding: 20px 0;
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

    #sidebar ul li a.active {
      background: rgba(255, 255, 255, 0.2);
      color: white;
    }

    #sidebar ul li a i {
      margin-right: 10px;
    }

    /* Content */
    #content {
      width: calc(100% - var(--sidebar-width));
      margin-left: var(--sidebar-width);
      min-height: 100vh;
      transition: all 0.3s;
    }

    /* Navbar */
    .top-navbar {
      padding: 15px 25px;
      background: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Dashboard Cards */
    .dashboard-card {
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s;
      border: none;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
    }

    /* Table */
    .appointment-table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .appointment-table th {
      background: #f8f9fa;
      font-weight: 600;
      padding: 15px;
    }

    .appointment-table td {
      padding: 15px;
      vertical-align: middle;
    }

    /* Status Badges */
    .status-badge {
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
    }

    .status-pending {
      background: #fff3cd;
      color: #856404;
    }

    .status-approved {
      background: #d4edda;
      color: #155724;
    }

    .status-rejected {
      background: #f8d7da;
      color: #721c24;
    }

    /* Buttons */
    .btn-approve {
      background: #d4edda;
      color: #155724;
      border: none;
    }

    .btn-approve:hover {
      background: #c3e6cb;
      color: #155724;
    }

    .btn-reject {
      background: #f8d7da;
      color: #721c24;
      border: none;
    }

    .btn-reject:hover {
      background: #f1b0b7;
      color: #721c24;
    }

    /* Action buttons */
    .action-buttons {
      display: flex;
      gap: 8px;
    }

    /* Notification */
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 15px 25px;
      border-radius: 5px;
      background: white;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transform: translateX(150%);
      transition: transform 0.3s;
      z-index: 1100;
      display: flex;
      align-items: center;
    }

    .notification.show {
      transform: translateX(0);
    }

    .notification.success {
      border-left: 4px solid #28a745;
    }

    .notification.error {
      border-left: 4px solid #dc3545;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #sidebar {
        width: 80px;
        text-align: center;
      }

      #sidebar .sidebar-header h3 {
        display: none;
      }

      #sidebar ul li a span {
        display: none;
      }

      #sidebar ul li a i {
        margin-right: 0;
        font-size: 1.5rem;
      }

      #content {
        width: calc(100% - 80px);
        margin-left: 80px;
      }
    }
  </style>
</head>


<body>
  <!-- Sidebar -->

  <?php
  require "adminnavbar.php";
  ?>

  <!-- Content -->
  <div id="content">
    <!-- Top Navbar -->
    <nav class="top-navbar">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h4 class="mb-0">Admin Dashboard</h4>
          </div>
          <div class="col-md-6 d-flex justify-content-end">
            <div class="d-flex align-items-center">
              <div class="me-3 position-relative">
                <i class="fas fa-bell fa-lg text-muted"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                  3
                </span>
              </div>
              <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown">
                  <img src="https://ui-avatars.com/api/?name=Admin+User&background=4361ee&color=fff" class="rounded-circle me-2" width="32" height="32">
                  <span>Admin User</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="../../assets/logout.php">Logout</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4">

      <!-- Appointments Table -->
      <div class="row">
        <div class="col-12">
          <div class="card appointment-table">
            <div class="card-header bg-white">
              <h5 class="mb-0">All Users</h5>
            </div>

            <?php
            include '../../assets/config.php';
            // Fetch all users
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);
            ?>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover" id="doctorsTable">
                  <thead>
                    <tr>
                      <th>User ID</th>
                      <th>Name</th>
                      <th>E-mail</th>
                      <th>Role</th>
                      <th>Add Doctor Detail</th>
                      <th>User Status</th>
                      <!-- Appointment button for User -->
                    </tr>
                  </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td>
                  <select onchange="updateUserRole(<?= $row['id']; ?>, this.value)">
                    <option value="">Select</option>
                    <option value="admin" <?= ($row['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="doctor" <?= ($row['role'] == 'doctor') ? 'selected' : '' ?>>Doctor</option>
                    <option value="user" <?= ($row['role'] == 'user') ? 'selected' : '' ?>>User</option>
                  </select>
                </td>
                <td>
                  <?php if ($row['role'] === 'doctor'): ?>
                    <a href="add_doctors_panel.php?email=<?= $row['email']; ?>" class="btn btn-sm btn-outline-primary">
                      Edit Doctor Detail
                    </a>
                  <?php endif; ?>
                </td>
                <td>
                  <select onchange="updateUserData(<?= $row['id']; ?>, this.value, 'status')">
                      <option value="">Select</option>
                      <option value="Active" <?= ($row['status'] == 'Active') ? 'selected' : '' ?>>Active</option>
                      <option value="Disabled" <?= ($row['status'] == 'Disabled') ? 'selected' : '' ?>>Disabled</option>
                  </select>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>


        
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>
  </div>

  <!-- Notification -->
  <div class="notification" id="notification">
    <i class="fas fa-check-circle me-2 text-success"></i>
    <span id="notification-text">Appointment approved successfully!</span>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Function to show notification
    function showNotification(message, isSuccess = true) {
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notification-text');

      notificationText.textContent = message;

      if (isSuccess) {
        notification.classList.remove('error');
        notification.classList.add('success');
        notification.querySelector('i').className = 'fas fa-check-circle me-2 text-success';
      } else {
        notification.classList.remove('success');
        notification.classList.add('error');
        notification.querySelector('i').className = 'fas fa-times-circle me-2 text-danger';
      }

      notification.classList.add('show');

      // Hide notification after 3 seconds
      setTimeout(() => {
        notification.classList.remove('show');
      }, 3000);
    }

    // Function to approve appointment
    function approveAppointment(appointmentId) {
      // In a real application, you would make an API call here
      console.log(`Approving appointment ${appointmentId}`);

      // Show success notification
      showNotification(`Appointment #${appointmentId} has been approved successfully!`, true);

      // In a real application, you would update the UI based on the API response
    }

    // Function to reject appointment
    function rejectAppointment(appointmentId) {
      // In a real application, you would make an API call here
      console.log(`Rejecting appointment ${appointmentId}`);

      // Show error notification
      showNotification(`Appointment #${appointmentId} has been rejected.`, false);

      // In a real application, you would update the UI based on the API response
    }
    // Dummy Appointments Data
    const appointmentsData = {
      "D-1001": [{
          id: "APT-2001",
          patient: "John Smith",
          date: "2023-06-15",
          status: "Pending"
        },
        {
          id: "APT-2002",
          patient: "Emma Wilson",
          date: "2023-06-18",
          status: "Approved"
        }
      ],
      "D-1002": [{
        id: "APT-2003",
        patient: "Robert Davis",
        date: "2023-06-19",
        status: "Rejected"
      }],
      "D-1003": [{
        id: "APT-2004",
        patient: "Sarah Miller",
        date: "2023-06-20",
        status: "Pending"
      }],
      "D-1004": [{
        id: "APT-2005",
        patient: "David Thompson",
        date: "2023-06-21",
        status: "Approved"
      }]
    };

    // Show appointments for selected doctor
    function showAppointments(doctorId) {
      const section = document.getElementById("appointmentsSection");
      const body = document.getElementById("appointmentsBody");
      const doctorName = document.getElementById("doctorName");

      // Clear old rows
      body.innerHTML = "";

      // Get doctor row name from doctors table
      const row = [...document.querySelectorAll("#doctorsTable tbody tr")]
        .find(r => r.children[0].textContent === doctorId);
      doctorName.textContent = `Appointments for ${row.children[1].textContent} (${row.children[2].textContent})`;

      // Populate table
      const appointments = appointmentsData[doctorId] || [];
      if (appointments.length === 0) {
        body.innerHTML = `<tr><td colspan="4" class="text-center">No Appointments Found</td></tr>`;
      } else {
        appointments.forEach(app => {
          body.innerHTML += `
        <tr>
          <td>${app.id}</td>
          <td>${app.patient}</td>
          <td>${app.date}</td>
          <td>${app.status}</td>
        </tr>
      `;
        });
      }

      // Show section
      section.style.display = "block";
    }
  </script>
  <script>
    function updateUserRole(userId, newRole) {
      fetch('update_role.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: 'id=' + userId + '&role=' + newRole
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Role updated successfully!');
          } else {
            alert('Error updating role: ' + data.message);
          }
        })
        .catch(error => console.error('Error:', error));
    }
    function updateUserData(userId, newValue, type) {
    fetch('update_user_data.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'id=' + userId + '&value=' + newValue + '&type=' + type
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(type.charAt(0).toUpperCase() + type.slice(1) + ' updated successfully!');
        } else {
            alert('Error updating ' + type + ': ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}
  </script>

</body>

</html>