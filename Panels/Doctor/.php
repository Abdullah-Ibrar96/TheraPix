          <tbody>
          <?php
          $query = "
            SELECT 
              a.id AS appointment_id,
              a.appointment_date,
              a.session_type,
              a.status,
              p.name AS patient_name,
              d.name AS doctor_name
            FROM appointments a
            LEFT JOIN users p ON a.email = p.email AND p.role = 'user'
            LEFT JOIN users d ON a.therapist_name = d.name AND d.role = 'doctor'
            WHERE a.therapist_name = ?
            ORDER BY a.appointment_date DESC
          ";
          $stmt = $conn->prepare($query);
          $stmt->bind_param("s", $doctorName);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()): ?>
              <tr data-id="<?= $row['appointment_id'] ?>">
                <td><?= "APT-" . $row['appointment_id'] ?></td>
                <td><?= htmlspecialchars($row['patient_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($row['doctor_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($row['session_type'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                <td>
                  <span class="status-badge 
                    <?= $row['status'] === 'pending' ? 'status-pending' : ($row['status'] === 'approved' ? 'status-approved' : 'status-rejected') ?>">
                    <?= ucfirst($row['status']) ?>
                  </span>
                </td>
                <td>
                  <select class="form-select form-select-sm status-select" <?= $row['status'] !== 'pending' ? 'disabled' : '' ?>>
                    <option value="">Change Status</option>
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                  </select>
                </td>
              </tr>
            <?php endwhile;
          else: ?>
            <tr><td colspan="7" class="text-center text-muted">No appointments found.</td></tr>
          <?php endif; ?>
          </tbody>