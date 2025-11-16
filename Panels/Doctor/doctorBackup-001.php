<?php
session_start();
if (!($_SESSION['user_role'] === 'doctor')) {
    // header("Location: admin.php");
    echo "Access denied for this page.";
    exit;
}
    $drName = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor - Appointment Dashboard</title>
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
  require "drNavbar.php";
  ?>

    <!-- Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">Doctor Dashboard</h4>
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
                                    <span></span>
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
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Appointment Requests</h5>
                            <div class="d-flex">
                                <input type="text" class="form-control me-2" placeholder="Search appointments...">
                                <button class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <!-- <th>Appointment ID</th>
                                            <th>Patient ID</th>
                                            <th>Patient Name</th>
                                            <th>Doctor ID</th>
                                            <th>Doctor Name</th>
                                            <th>Category</th>
                                            <th>Booking Date</th>
                                            <th>Status</th>
                                            <th>Actions</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../../assets/config.php';

                                        // Fetch appointments for this doctor only
                                        $sql = "
                                                SELECT 
                                                    a.id AS appointment_id,
                                                    a.appointment_date,
                                                    a.therapist_name,
                                                    a.session_type,
                                                    a.status,
                                                    p.id AS patient_id,
                                                    p.name AS patient_name,
                                                    d.id AS doctor_id,
                                                    d.name AS doctor_name
                                                FROM appointments a
                                                LEFT JOIN users p ON a.email = p.email AND p.role = 'user'
                                                LEFT JOIN users d ON a.therapist_name = d.name AND d.role = 'doctor'
                                                WHERE a.therapist_name = ?
                                                ";

                                        $stmt = $conn->prepare($sql);
                                        $stmt->bind_param("s", $doctorName);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        ?>

                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Appointment ID</th>
                                                            <th>Patient ID</th>
                                                            <th>Patient Name</th>
                                                            <th>Doctor ID</th>
                                                            <th>Doctor Name</th>
                                                            <th>Category</th>
                                                            <th>Booking Date</th>
                                                            <th>Status</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php while ($row = $result->fetch_assoc()): ?>
                                                            <tr>
                                                                <td><?= "APT-" . $row['appointment_id']; ?></td>
                                                                <td><?= "P-" . $row['patient_id']; ?></td>
                                                                <td><?= $row['patient_name']; ?></td>
                                                                <td><?= "D-" . $row['doctor_id']; ?></td>
                                                                <td><?= $row['therapist_name']; ?></td>
                                                                <td><?= $row['session_type']; ?></td>
                                                                <td><?= $row['appointment_date']; ?></td>
                                                                <td>
                                                                    <?php if ($row['status'] == 'pending'): ?>
                                                                        <span class="status-badge status-pending">Pending</span>
                                                                    <?php elseif ($row['status'] == 'approved'): ?>
                                                                        <span class="status-badge status-approved">Approved</span>
                                                                    <?php else: ?>
                                                                        <span class="status-badge status-rejected">Rejected</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <div class="action-buttons">
                                                                        <button
                                                                            class="btn btn-sm btn-approve"
                                                                            onclick="approveAppointment(<?= $row['appointment_id']; ?>)"
                                                                            <?= $row['status'] == 'approved' ? 'disabled' : '' ?>>
                                                                            <i class="fas fa-check"></i> Approve
                                                                        </button>
                                                                        <button
                                                                            class="btn btn-sm btn-reject"
                                                                            onclick="rejectAppointment(<?= $row['appointment_id']; ?>)"
                                                                            <?= $row['status'] == 'rejected' ? 'disabled' : '' ?>>
                                                                            <i class="fas fa-times"></i> Reject
                                                                        </button>
                                                                    </div>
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

            <!-- Notification -->
            <div class="notification" id="notification">
                <i class="fas fa-check-circle me-2 text-success"></i>
                <span id="notification-text">Appointment approved successfully!</span>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script>
                function approveAppointment(id) {
                updateAppointmentStatus(id, 'approved');
                }

                function rejectAppointment(id) {
                updateAppointmentStatus(id, 'rejected');
                }

                function updateAppointmentStatus(appointmentId, status) {
                fetch('update_appointment_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'appointment_id=' + appointmentId + '&status=' + status
                })
                .then(response => response.json())
                .then(data => {
                if (data.success) {
                alert("Appointment " + status + " successfully!");
                location.reload(); // Refresh to see updated status
                } else {
                alert("Error: " + data.message);
                }
                })
                .catch(error => console.error('Error:', error));
                }
                </script>

</body>

</html>