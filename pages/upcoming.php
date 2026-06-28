<?php
include('../logic/koneksi.php');
session_start();

$id_user = $_SESSION['id_user'] ?? null;
if (!$id_user) {
  echo "User not logged in.";
  exit;
}

$month = $_GET['month'] ?? '';
$year = $_GET['year'] ?? '';

if ($month && $year) {
  $stmt = $koneksi->prepare("
        SELECT t.id_tugas, t.nama_tugas, u.profile_pic, u.username AS createdBy, 
               t.tugas_deadline, w.nama_workspace
        FROM tugas t
        JOIN user u ON u.id_user = t.createdBy
        JOIN workspace w ON w.id_workspace = t.id_workspace
        WHERE t.createdBy = ? 
        AND YEAR(t.tugas_deadline) = ? 
        AND MONTH(t.tugas_deadline) = ? 
        AND t.status_tugas != 'selesai'
        ORDER BY t.tugas_deadline ASC
    ");
  $stmt->bind_param("iii", $id_user, $year, $month);
} else {
  $stmt = $koneksi->prepare("
        SELECT t.id_tugas, t.nama_tugas, u.profile_pic, u.username AS createdBy, 
               t.tugas_deadline, w.nama_workspace
        FROM tugas t
        JOIN user u ON u.id_user = t.createdBy
        JOIN workspace w ON w.id_workspace = t.id_workspace
        WHERE t.createdBy = ? 
        AND DATE(t.tugas_deadline) >= CURDATE()
        AND t.status_tugas != 'selesai'
        ORDER BY t.tugas_deadline ASC
    ");
  $stmt->bind_param("i", $id_user);
}

$stmt->execute();
$result = $stmt->get_result();

$tasksByDate = [];
while ($row = $result->fetch_assoc()) {
  $dateKey = date('d F Y', strtotime($row['tugas_deadline']));
  $tasksByDate[$dateKey][] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Upcoming</title>
  <link rel="stylesheet" href="../css/upcominggg.css" />
  <link rel="stylesheet" href="../css/sidebarrrr.css" />
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css" />
  <link rel="stylesheet" href="add_task.css" />
</head>

<body>
  <div class="container">
    <?php include 'sidebar.php'; ?>

    <main class="content">
      <div class="header-container">
        <div class="breadcrumb">
          <div class="breadcrumb-1">Home /</div>
          <div class="breadcrumb-2">Upcoming</div>
        </div>
        <h1>UPCOMING</h1>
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

      <div class="header">
        <div class="header-left"></div>
        <div class="task-header-right">
          <h2>Deadline</h2>
          <h2>Workspace</h2>
        </div>
      </div>

      <div class="task-list">
        <?php if (!empty($tasksByDate)): ?>
          <?php foreach ($tasksByDate as $date => $tasks): ?>
            <div class="task-date-row" style="margin-top:20px">
              <span class="task-date"><?= $date ?></span>
            </div>
            <?php foreach ($tasks as $task): ?>
              <a href="task_detail.php?id=<?= $task['id_tugas'] ?>" class="task-row-link">
                <div class="task">
                  <input type="checkbox" class="task-checkbox" data-id="<?= htmlspecialchars($task['id_tugas']) ?>" />
                  <span class="task-title"><?= htmlspecialchars($task['nama_tugas']) ?></span>
                  <div class="right-info">
                    <span class="assignee"><?= htmlspecialchars($task['createdBy']) ?></span>
                    <span class="time"><?= htmlspecialchars(date('H:i', strtotime($task['tugas_deadline']))) ?></span>
                    <span class="workspace"><?= htmlspecialchars($task['nama_workspace']) ?></span>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="margin-top: 70px;">There is no task needed to be completed yet for the selected filter.</p>
        <?php endif; ?>

        <div class="add-task-wrapper" style="margin-bottom: 70px;">
          <button class="add-task-inline" id="add-task" onclick="showAddTaskPopup()">
            <img src="../assets/images/add-icon.svg" alt="Add Icon" class="add-icon" />
            <span>Add New Task</span>
          </button>
        </div>
      </div>
    </main>
  </div>
  <?php include 'add_task.php'; ?>
</body>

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
<script src="update_status.js"> </script>