<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../logic/koneksi.php');

$id_kategori = $_GET['id'] ?? null;
$month = $_GET['month'] ?? '';
$year = $_GET['year'] ?? '';

if (!$id_kategori) {
    echo "Kategori tidak ditemukan.";
    exit;
}

$stmtCat = $koneksi->prepare("
    SELECT k.nama_kategori, w.nama_workspace 
    FROM kategori k
    JOIN workspace w ON k.id_workspace = w.id_workspace
    WHERE k.id_kategori = ?
");
$stmtCat->bind_param("i", $id_kategori);
$stmtCat->execute();
$resCat = $stmtCat->get_result();
$kategori = $resCat->fetch_assoc();

if (!$kategori) {
    echo "Kategori tidak ditemukan.";
    exit;
}

$namaKategori = $kategori['nama_kategori'];
$namaWorkspace = $kategori['nama_workspace'];

if ($month && $year) {
    $stmtTask = $koneksi->prepare("
        SELECT t.*, u.username 
        FROM tugas t
        LEFT JOIN user u ON t.createdBy = u.id_user
        WHERE t.id_kategori = ? 
        AND MONTH(t.tugas_deadline) = ? 
        AND YEAR(t.tugas_deadline) = ?
        ORDER BY t.tugas_deadline ASC
    ");
    $stmtTask->bind_param("iii", $id_kategori, $month, $year);
} else {
    $stmtTask = $koneksi->prepare("
        SELECT t.*, u.username 
        FROM tugas t
        LEFT JOIN user u ON t.createdBy = u.id_user
        WHERE t.id_kategori = ?
        ORDER BY t.tugas_deadline ASC
    ");
    $stmtTask->bind_param("i", $id_kategori);
}

$stmtTask->execute();
$resTasks = $stmtTask->get_result();

$tasksByDate = [];
while ($task = $resTasks->fetch_assoc()) {
    $date = date("d F Y", strtotime($task['tugas_deadline']));
    $tasksByDate[$date][] = $task;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PlanCraft - Category</title>
    <link rel="stylesheet" href="../css/categoryyyy.css">
    <link rel="stylesheet" href="../css/sidebarrrr.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
    <link rel="stylesheet" href="add_task.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="breadcrumb">
                Home / <?= htmlspecialchars($namaWorkspace) ?> / <span class="breadcrumb-current"><?= htmlspecialchars($namaKategori) ?></span>
            </div>

            <div class="category-title">
                <?= htmlspecialchars($namaKategori) ?>
                <span class="edit clickable">
                    <i class="hn hn-edit-solid"></i>
                </span>
            </div>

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

            <div class="task-section">
                <?php if (!empty($tasksByDate)): ?>
                    <?php foreach ($tasksByDate as $date => $tasks): ?>
                        <div class="task-date-row">
                            <span class="task-date"><?= $date ?></span>
                            <span class="task-deadline-label">Deadline</span>
                        </div>
                        <div class="task-list">
                            <?php foreach ($tasks as $task): ?>
                                <a href="task_detail.php?id=<?= $task['id_tugas'] ?>" class="task-row-link">
                                <div class="task-row">
                                    <input type="checkbox" class="task-checkbox" <?= $task['status_tugas'] == 'done' ? 'checked' : '' ?> />
                                    <span class="task-title"><?= htmlspecialchars($task['nama_tugas']) ?></span>
                                    <span class="task-user">
                                        <span class="dot"></span> <?= htmlspecialchars($task['username'] ?? 'Unknown') ?>
                                    </span>
                                    <span class="task-deadline"><?= date("H:i", strtotime($task['tugas_deadline'])) ?></span>
                                </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="margin-top: 40px; margin-bottom:20px; font-size: 10px;">You have not added any task yet for this category.</p>
                <?php endif; ?>

                <div class="add-task clickable" id="add-task" style="margin-bottom: 70px;" onclick="showAddTaskPopup()">
                    <i class="hn hn-plus-solid"></i>
                    <span>Add New Task</span>
                </div>
            </div>
        </main>

    </div>
    <?php include 'add_task.php'; ?>
</body>

</html>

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