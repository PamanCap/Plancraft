<?php
include('../logic/koneksi.php');
session_start();
$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Completed</title>
  <link rel="stylesheet" href="../css/completedd.css" />
  <link rel="stylesheet" href="../css/sidebarrrr.css">
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
  <link rel="stylesheet" href="add_task.css">
</head>

<body>
  <div class="container">
    <?php include 'sidebar.php'; ?>

    <main class="content">
      <div class="header-container">
        <div class="breadcrumb">
          <div class="breadcrumb-1">Home/</div>
          <div class="breadcrumb-2">Completed</div>
        </div>
        <h1>COMPLETED</h1>
        <div class="category-date-row">
          <div class="ddropdown" style="margin-top: 10px;">
            <?php
            $filteredMonth = isset($_GET['month']) && $_GET['month'] !== '' ? (int)$_GET['month'] : date('n');
            $filteredYear = isset($_GET['year']) && $_GET['year'] !== '' ? (int)$_GET['year'] : date('Y');
            $filteredDateLabel = date('F Y', mktime(0, 0, 0, $filteredMonth, 1, $filteredYear));
            ?>

            <span class="ddropdown-button"><?= htmlspecialchars($filteredDateLabel) ?></span>
            <div class="ddropdown-content">
              <form method="GET">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id_kategori) ?>">
                <select id="month-select" name="month">
                  <option value="">Bulan</option>
                  <?php
                  for ($m = 1; $m <= 12; $m++) {
                    $selected = ($m == $month) ? 'selected' : '';
                    echo "<option value='$m' $selected>" . date('F', mktime(0, 0, 0, $m, 10)) . "</option>";
                  }
                  ?>
                </select>
                <select id="year-select" name="year">
                  <option value="">Tahun</option>
                  <?php
                  $currentYear = date("Y");
                  for ($y = $currentYear - 2; $y <= $currentYear + 3; $y++) {
                    $selected = ($y == $year) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                  }
                  ?>
                </select>
                <button type="submit" class="submit-filter-btn">Tampilkan</button>
                <a href="category.php?id=<?= $id_kategori ?>" id="cancel-filter" class="cancel-filter-btn">Cancel</a>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="task-list">
        <?php
        $month = $_GET['month'] ?? '';
        $year = $_GET['year'] ?? '';
        $id_user = $_SESSION['id_user'];

        if ($month && $year) {
          $query = "SELECT t.id_tugas, t.nama_tugas, u.username AS createdBy, t.tugas_deadline, w.nama_workspace
            FROM tugas t
            JOIN user u ON u.id_user = t.createdBy
            JOIN workspace w ON w.id_workspace = t.id_workspace
            WHERE t.createdBy = ?
            AND YEAR(t.tugas_deadline) = ?
            AND MONTH(t.tugas_deadline) = ?
            AND t.status_tugas = 'selesai'";
          $stmt = $koneksi->prepare($query);
          $stmt->bind_param("iii", $id_user, $year, $month);
        } else {
          $query = "SELECT t.id_tugas, t.nama_tugas, u.username AS createdBy, t.tugas_deadline, w.nama_workspace
            FROM tugas t
            JOIN user u ON u.id_user = t.createdBy
            JOIN workspace w ON w.id_workspace = t.id_workspace
            WHERE t.createdBy = ?
            AND t.status_tugas = 'selesai'";
          $stmt = $koneksi->prepare($query);
          $stmt->bind_param("i", $id_user);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<div class='task' style='margin-top:20px'>";
            echo "<span class='task-title'>Completed: " . htmlspecialchars($row['nama_tugas']) . "</span>";
            echo "<div class='right-info'>";
            echo "<span class='workspace'>" . htmlspecialchars($row['nama_workspace']) . "</span>";
            echo "</div>";
            echo "</div>";
          }
        } else {
          echo "<p style='margin-top: 70px'>You have not completed any task yet for this month.</p>";
        }

        $stmt->close();

        ?>
        <div class="add-task-wrapper" style="margin-bottom: 70px;">
          <button class="add-task-inline" id="add-task" onclick="showAddTaskPopup()">
            <img src="../assets/images/add-icon.svg" alt="Add Icon" class="add-icon" />
            <span>Add New Task</span>
          </button>
        </div>
      </div>
  </div>
  </div>
  </main>
  </div>
  <?php include 'add_task.php'; ?>
</body>

</html>

<script>
  function showAddTaskPopup() {
    document.getElementById('addTaskPopup').style.display = 'flex';
  }

  function hideAddTaskPopup() {
    document.getElementById('addTaskPopup').style.display = 'none';
  }
  document.addEventListener('DOMContentLoaded', function() {
    var cancelBtn = document.getElementById('cancelAddTaskBtn');
    if (cancelBtn) {
      cancelBtn.onclick = hideAddTaskPopup;
    }
    document.addEventListener('mousedown', function(e) {
      var popup = document.querySelector('.add-task-popup');
      var overlay = document.getElementById('addTaskPopup');
      if (overlay && overlay.style.display === 'flex' && !popup.contains(e.target) && e.target !== overlay) {
        hideAddTaskPopup();
      }
    });
  });
</script>

<script>
  const dropdown = document.querySelector('.ddropdown');
  const toggleButton = document.querySelector('.ddropdown-button');
  const cancelButton = document.getElementById('cancel-filter');

  toggleButton.addEventListener('click', () => {
    dropdown.classList.toggle('active');
  });

  cancelButton.addEventListener('click', () => {
    dropdown.classList.remove('active');
  });

  document.addEventListener('click', (e) => {
    if (!dropdown.contains(e.target)) {
      dropdown.classList.remove('active');
    }
  });
</script>