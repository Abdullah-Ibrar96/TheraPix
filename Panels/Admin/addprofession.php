  <?php
  require './aceesadmin.php';
  include '../../assets/config.php';
  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professions Manager</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
      }

      .container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
      }

      .header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        padding: 30px;
        text-align: center;
      }

      .header h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 300;
      }

      .header p {
        opacity: 0.9;
        font-size: 1.1rem;
      }

      .add-profession {
        /* display: flex; */
        /* justify-content: center; */
        padding: 30px;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
      }

      .input-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 500px;
        margin: 0 auto;
      }

      .profession-input {
        flex: 1;
        padding: 5px 10px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
      }

      .profession-input:focus {
        outline: none;
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
      }

      .add-btn {
        margin: 0 auto;
        width: 200px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 15px 25px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
      }

      .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
      }

      .professions-list {
        padding: 30px;
      }

      .professions-list h2 {
        color: #495057;
        margin-bottom: 20px;
        font-weight: 400;
        text-align: center;
      }

      .profession-item {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      }

      .profession-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-color: #4facfe;
      }

      .profession-name {
        font-size: 18px;
        color: #495057;
        font-weight: 500;
      }

      .action-buttons {
        display: flex;
        gap: 10px;
      }

      .edit-btn,
      .delete-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
      }

      .edit-btn {
        background: #28a745;
        color: white;
      }

      .edit-btn:hover {
        background: #218838;
        transform: translateY(-1px);
      }

      .delete-btn {
        background: #dc3545;
        color: white;
      }

      .delete-btn:hover {
        background: #c82333;
        transform: translateY(-1px);
      }

      .empty-state {
        text-align: center;
        padding: 40px;
        color: #6c757d;
      }

      .empty-state p {
        font-size: 18px;
        margin-bottom: 20px;
      }

      .display-enterproBox {
        display: flex;
        flex-direction: column;
        gap: 15px;
      }

      @media (max-width: 600px) {
        .input-group {
          flex-direction: column;
        }

        .add-btn {
          width: 100%;
          justify-content: center;
        }

        .profession-item {
          flex-direction: column;
          gap: 15px;
          text-align: center;
        }

        .action-buttons {
          width: 100%;
          justify-content: center;
        }
      }
    </style>
  </head>

  <body>
    <?php
    // include '../../assets/config.php';

    // Handle Add Profession
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_profession'])) {
      $profession = trim($_POST['profession_name']);
      $subprofession = trim($_POST['sub-profession_name']);
      if (!empty($profession)) {
        $stmt = $conn->prepare("INSERT INTO professions (name, sub_profession) VALUES (?, ?)");
        $stmt->bind_param("ss", $profession, $subprofession);
        $stmt->execute();
      }
      header("Location: addprofession.php"); // Refresh after adding
      exit;
    }

    // Fetch all professions
    $result = $conn->query("SELECT * FROM professions ORDER BY id DESC");
    ?>
    <div class="container">
      <div class="header">
        <h1>Professions Manager</h1>
        <p>Add and manage your professional categories</p>
      </div>

      <div class="add-profession">
        <div class="input-group">
          <form method="POST" class="display-enterproBox">
            <input type="text" class="profession-input" name="profession_name" placeholder="Enter Profession" required>
            <input type="text" class="profession-input" name="sub-profession_name" placeholder="Enter Sub Profession" required>
            <button class="add-btn" type="submit" name="add_profession">+ Add Profession</button>
          </form><br>
          <button class="add-btn"><a href="admin.php" style="color: white; text-decoration: none;">
              To Admin</a></button>
        </div>
      </div>

      <div class="professions-list">
        <h2>Your Professions</h2>

        <!-- List of Professions -->
        <div class="profession-list">
          <?php
          while ($row = $result->fetch_assoc()): ?>
            <div class="profession-item">
              <span class="profession-name"><?= htmlspecialchars($row['name']); ?></span>
              <span class="profession-name"><?= htmlspecialchars($row['sub_profession']); ?></span>
              <div class="action-buttons">
                <a href="editprofession.php?id=<?= $row['id']; ?>"><button class="edit-btn">Edit</button></a>
                <a href="deleteprofession.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this profession?');">
                  <button class="delete-btn">Delete</button>
                </a>
              </div>
            </div>
          <?php endwhile; ?>
        </div>


  </body>

  </html>