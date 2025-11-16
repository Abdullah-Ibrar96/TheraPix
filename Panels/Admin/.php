<td>
  <?php
  $rowth = $result->fetch_assoc();
  if ($rowth['role'] === 'doctor'): ?>
    <a href="Panels/Admin/add_doctors_panel.php?email=<?= urlencode($rowth['email']); ?>" class="btn">
      Log out
    </a>
  <?php endif; ?>
</td>


session_start();
                                        include '../../assets/config.php';

                                        // ✅ Ensure only doctors can access this
                                        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'doctor') {
                                            header("Location: ../../login.php");
                                            exit();
                                        }