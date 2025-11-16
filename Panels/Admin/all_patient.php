<?php
session_start();
if ($_SESSION['user_role'] === 'user') {
    echo "Access denied for this page.";
    exit;
}

require '../../assets/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAdmin - User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --sidebar-width: 250px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            overflow-x: hidden;
            color: #333;
        }
        #sidebar {
            height: 100vh;
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary);
            color: white;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: var(--secondary);
        }
        #sidebar ul li a {
            display: block;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: 0.3s;
        }
        #sidebar ul li a:hover, #sidebar ul li a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }
        #content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 20px;
        }
        .appointment-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>Admin</h3>
        </div>
        <ul class="list-unstyled components">
            <li><a href="index.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
            <li><a href="#"><i class="fas fa-user-md"></i> Doctors</a></li>
            <li><a href="patient.php" class="active"><i class="fas fa-user-injured"></i> Patients</a></li>
            <li><a href="../../assets/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <!-- Content -->
    <div id="content">
        <?php require "adminnavbar.php"; ?>

        <div class="container-fluid mt-4">
            <div class="card appointment-table">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Patients List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Patient ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <!-- <th>Actions</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE role = ?");
                                $role = 'user';
                                $stmt->bind_param("s", $role);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0):
                                    while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']); ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= htmlspecialchars($row['role']); ?></td>
                                    <!-- <td>
                                        <a href="view_patient.php?id=<?= urlencode($row['id']); ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td> -->
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                    echo "<tr><td colspan='5' class='text-center text-muted'>No patients found.</td></tr>";
                                endif;
                                $stmt->close();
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
