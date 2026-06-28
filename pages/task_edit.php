<?php
include('../logic/koneksi.php');

$task_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $koneksi->prepare("
    SELECT 
        t.*, k.nama_kategori, w.nama_workspace 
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
    <title>PlanCraft - Task Edit</title>
    <link rel="stylesheet" href="../css/task_editt.css">
    <link rel="stylesheet" href="../css/sidebarrrr.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/pixel-icon/iconfont.css">
</head>

<body>
    <div class="container">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <form class="task-edit-form" method="POST" action="../logic/EditTask.php">
                <input type="hidden" name="id_tugas" value="<?= htmlspecialchars($task['id_tugas']) ?>">
                <input type="hidden" name="id_kategori" value="<?= htmlspecialchars($task['id_kategori']) ?>">
                <input type="hidden" name="id_workspace" value="<?= htmlspecialchars($task['id_workspace']) ?>">
                <input type="hidden" name="status_tugas" value="<?= htmlspecialchars($task['status_tugas']) ?>">
                <input type="hidden" name="file_tugas" value="<?= htmlspecialchars($task['file_tugas']) ?>">

                <input type="text" name="nama_tugas" class="task-edit-desc" style="font-size: 25px;" value="<?= htmlspecialchars($task['nama_tugas']) ?>" placeholder="Task name..." required>

                <textarea class="task-edit-desc" name="deskripsi_tugas" rows="5" placeholder="Task description..."><?= htmlspecialchars($task['deskripsi_tugas']) ?></textarea>

                <div class="task-edit-meta-row">
                    <div class="edit-meta clickable">
                        <label for="priority_tugas">Priority:</label>
                        <select name="priority_tugas" id="priority_tugas">
                            <option value="low" <?= $task['priority_tugas'] === 'low' ? 'selected' : '' ?>>Low</option>
                            <option value="normal" <?= $task['priority_tugas'] === 'normal' ? 'selected' : '' ?>>Normal</option>
                            <option value="important" <?= $task['priority_tugas'] === 'important' ? 'selected' : '' ?>>Important</option>
                            <option value="urgent" <?= $task['priority_tugas'] === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                        </select>
                    </div>

                    <div class="edit-meta">
                        <i class="hn hn-calender-solid"></i>
                        <input type="datetime-local" name="tugas_deadline" value="<?= date('Y-m-d\TH:i', strtotime($task['tugas_deadline'])) ?>">
                    </div>

                    <div class="edit-meta clickable">
                        <i class="hn hn-paperclip-solid"></i> <?= $task['file_tugas'] ? 'File Attached' : 'Add File Attachment' ?>
                    </div>
                </div>

                <div class="task-edit-btn-row">
                    <button type="submit" class="edit-btn update-btn">Update</button>
                    <a href="task_detail.php?id=<?= $task_id ?>" class="edit-btn cancel-btn">Cancel</a>
                </div>
            </form>
        </main>
    </div>
</body>

</html>