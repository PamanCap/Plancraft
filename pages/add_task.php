<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../logic/koneksi.php');
$id_user = $_SESSION['id_user'];

$stmtWorkspace = $koneksi->prepare("SELECT id_workspace, nama_workspace FROM workspace WHERE createdBy = ? OR id_workspace IN (SELECT id_workspace FROM workspace_member WHERE id_user = ?)");
$stmtWorkspace->bind_param("ii", $id_user, $id_user);
$stmtWorkspace->execute();
$workspaceResult = $stmtWorkspace->get_result();

$workspaceOptions = [];
while ($ws = $workspaceResult->fetch_assoc()) {
    $workspaceOptions[] = $ws;
}

$kategoriOptions = [];
$stmtKategori = $koneksi->prepare("SELECT k.id_kategori, k.nama_kategori, k.id_workspace FROM kategori k JOIN workspace w ON w.id_workspace = k.id_workspace WHERE w.createdBy = ? OR w.id_workspace IN (SELECT id_workspace FROM workspace_member WHERE id_user = ?)");
$stmtKategori->bind_param("ii", $id_user, $id_user);
$stmtKategori->execute();
$kategoriResult = $stmtKategori->get_result();
while ($ktg = $kategoriResult->fetch_assoc()) {
    $kategoriOptions[] = $ktg;
}
?>

<div id="addTaskPopup" class="add-task-popup-overlay" style="display:none;">
  <div class="add-task-popup">
    <form class="add-task-panel" autocomplete="off" method="POST" action="../logic/AddTask.php" enctype="multipart/form-data">
      <div class="add-task-header">
        <input type="text" class="add-task-title" name="nama_tugas" placeholder="Task Name" required />
        <input type="text" class="add-task-desc" name="deskripsi_tugas" placeholder="Task Description" />
      </div>
      <div class="add-task-row">
        <select class="add-task-select" name="id_kategori" required>
          <option value="">Select Category</option>
          <?php foreach ($kategoriOptions as $kategori): ?>
            <option value="<?= $kategori['id_kategori'] ?>">
              <?= htmlspecialchars($kategori['nama_kategori']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <select class="add-task-select" name="id_workspace" required>
          <option value="">Select Workspace</option>
          <?php foreach ($workspaceOptions as $ws): ?>
            <option value="<?= $ws['id_workspace'] ?>">
              <?= htmlspecialchars($ws['nama_workspace']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <select class="add-task-select" name="priority_tugas" required>
          <option value="">Priority</option>
          <option value="High">High</option>
          <option value="Medium">Medium</option>
          <option value="Low">Low</option>
        </select>

        <div class="add-task-deadline">
          <i class="hn hn-calender-solid"></i>
          <input type="date" class="add-task-date" name="tugas_deadline" required />
        </div>

        <button type="button" class="add-task-attach" onclick="document.getElementById('fileInput').click();">
          <i class="hn hn-paperclip-solid"></i>
        </button>
        <input type="file" name="file_tugas" id="fileInput" style="display: none;" />

        <input type="hidden" name="status_tugas" value="undone" />

        <button type="submit" class="add-task-btn add">Add Task</button>
        <button type="button" class="add-task-btn cancel" id="cancelAddTaskBtn">Cancel</button>
      </div>
    </form>
  </div>
</div>
