<?php
include('../logic/koneksi.php');
include('../logic/generate_notifications.php');
session_start();
$id_user = $_SESSION['id_user'];

$stmt = $koneksi->prepare("SELECT nama_tugas, tugas_deadline FROM tugas WHERE createdBy = ? AND DATE(tugas_deadline) = CURDATE() + INTERVAL 1 DAY AND status_tugas != 'selesai'");
$stmt->bind_param("i", $id_user);
$stmt->execute();

$result = $stmt->get_result();

$tasks = [];
while ($row = $result->fetch_assoc()) {
  $tasks[] = $row['nama_tugas'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Today</title>
  <link rel="stylesheet" href="../css/todayy.css" />
  <link rel="stylesheet" href="../css/sidebarrrr.css">
  <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
  <link rel="stylesheet" href="add_task.css">
</head>

<body>

  <div class="container">
    <?php include 'sidebar.php' ?>

    <main class="content">
      <div class="breadcrumb">
        <div class="breadcrumb-1">Home/</div>
        <div class="breadcrumb-2">Today</div>
      </div>
      <h1>TODAY</h1>
      <div class="header" style="margin-top: -12px;">
        <div class="header-left">
          <h2>My Task:</h2>
        </div>
        <div class="task-header-right">
          <h2>Deadline</h2>
          <h2>Workspace</h2>
        </div>
      </div>
      <div class="task-list">
        <?php
        $query = "SELECT t.id_tugas, t.nama_tugas, u.username AS createdBy, t.tugas_deadline, w.nama_workspace
                  FROM tugas t
                  JOIN user u ON u.id_user = t.createdBy
                  JOIN workspace w ON w.id_workspace = t.id_workspace
                  WHERE t.createdBy = ?
                  AND DATE(t.tugas_deadline) = CURDATE()
                  and t.status_tugas != 'selesai'";

        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $taskId = htmlspecialchars($row['id_tugas']);
            echo '<a href="task_detail.php?id=' . $taskId . '" class="task-link">';
            echo '<div class="task">';
            echo '<input type="checkbox" class="task-checkbox" data-id="' . $taskId . '" onclick="event.stopPropagation();" />';
            echo '<span class="task-title">' . htmlspecialchars($row['nama_tugas']) . '</span>';
            echo '<div class="right-info">';
            echo '<span class="assignee">' . htmlspecialchars($row['createdBy']) . '</span>';
            echo '<span class="time">' . htmlspecialchars(date('H:i', strtotime($row['tugas_deadline']))) . '</span>';
            echo '<span class="workspace">' . htmlspecialchars($row['nama_workspace']) . '</span>';
            echo '</div>';
            echo '</div>';
            echo '</a>';
          }
        } else {
          echo "<p style='margin-top: 50px'>There is no task needed to be completed yet for today.</p>";
        }
        ?>
      </div>
      <div class="add-task-wrapper" style="margin-bottom: 70px;">
        <button class="add-task-inline"id="add-task" onclick="showAddTaskPopup()">
          <img src="../assets/images/add-icon.svg" alt="Add Icon" class="add-icon" />
          <span>Add New Task</span>
        </button>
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
    document.addEventListener('DOMContentLoaded', function () {
        var cancelBtn = document.getElementById('cancelAddTaskBtn');
        if (cancelBtn) {
            cancelBtn.onclick = hideAddTaskPopup;
        }
        document.addEventListener('mousedown', function (e) {
            var popup = document.querySelector('.add-task-popup');
            var overlay = document.getElementById('addTaskPopup');
            if (overlay && overlay.style.display === 'flex' && !popup.contains(e.target) && e.target !== overlay) {
                hideAddTaskPopup();
            }
        });
    });
</script>
<script src="update_status.js"> </script>
</html>