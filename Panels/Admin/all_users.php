<?php
require './aceesadmin.php';
require '../../assets/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedAdmin - User Management</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    select {
      border-radius: 6px;
      padding: 5px 8px;
    }
    .notification {
      position: fixed;
      top: 20px;
      right: 20px;
      background: white;
      border-left: 5px solid #28a745;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      padding: 10px 20px;
      border-radius: 5px;
      display: none;
    }
    .notification.error {
      border-left-color: #dc3545;
    }
    
  </style>
</head>
<body>

<?php include "adminnavbar.php"; ?>

<div class="container mt-5">
  <div class="card">
    <div class="card-header bg-white">
      <h4 class="mb-0">All Users</h4>
    </div>

    <div class="card-body">
      <?php
      $sql = "SELECT id, name, role FROM users";
      $result = $conn->query($sql);
      ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Role</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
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
                    <a href="add_doctors_panel.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                      Edit Doctor Detail
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Notification -->
<div class="notification" id="notification"></div>

<script>
function showNotification(message, isSuccess = true) {
  const note = document.getElementById('notification');
  note.textContent = message;
  note.className = isSuccess ? 'notification' : 'notification error';
  note.style.display = 'block';
  setTimeout(() => note.style.display = 'none', 3000);
}

function updateUserRole(userId, newRole) {
  if (!newRole) return;

  fetch('update_role.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `id=${userId}&role=${newRole}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      showNotification('Role updated successfully!', true);
    } else {
      showNotification('Error: ' + data.message, false);
    }
  })
  .catch(err => showNotification('Network error: ' + err.message, false));
}
</script>

</body>
</html>
