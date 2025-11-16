      <!-- Old Selector Code -->
      <!-- <div class="form-group">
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
      </div> -->