<?php
include('../logic/koneksi.php');

$task_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $koneksi->prepare("
    SELECT 
        t.nama_tugas, t.deskripsi_tugas, t.tugas_deadline, t.priority_tugas,
        k.nama_kategori,
        w.nama_workspace
    FROM tugas t
    JOIN kategori k ON t.id_kategori = k.id_kategori
    JOIN workspace w ON t.id_workspace = w.id_workspace
    WHERE t.id_tugas = ?
");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

if (!$task) {
    echo "Task not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PlanCraft - Task Detail</title>
    <link rel="stylesheet" href="../css/task_detail.css">
    <link rel="stylesheet" href="../css/sidebarrrr.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
    <link rel="stylesheet" href="add_task.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php' ?>

        <main class="main-content">
            <div class="breadcrumb">
                Home /
                <?= htmlspecialchars($task['nama_workspace']) ?> /
                <?= htmlspecialchars($task['nama_kategori']) ?> /
                <span class="breadcrumb-current"><?= htmlspecialchars($task['nama_tugas']) ?></span>
            </div>

            <div class="task-detail-title-row">
                <div class="task-detail-title">
                    <?= htmlspecialchars($task['nama_tugas']) ?>
                    <span class="edit clickable">
                        <a href="task_edit.php?id=<?= $task_id ?>">
                            <i class="hn hn-edit-solid"></i>
                        </a>
                    </span>
                </div>
            </div>

            <div class="task-detail-meta-row">
                <span class="task-detail-date"><?= date("jS \of F Y", strtotime($task['tugas_deadline'])) ?></span>
                <button class="task-detail-badge urgent ?>">
                    <?= strtoupper($task['priority_tugas']) ?>
                </button>
            </div>

            <div class="task-detail-desc">
                <?= nl2br(htmlspecialchars($task['deskripsi_tugas'])) ?>
            </div>

            <div class="task-detail-action-row clickable" tabindex="0" role="button">
                <span class="action-icon"><i class="hn hn-paperclip-solid"></i></span>
                <span class="action-label">Add File Attachment</span>
            </div>

            <div class="task-detail-action-row clickable" tabindex="0" role="button">
                <span class="action-icon"><i class="hn hn-plus-solid"></i></span>
                <span class="action-label">Add Subtask</span>
            </div>
        </main>
    </div>
</body>

</html>