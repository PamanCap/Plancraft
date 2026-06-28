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
?>

<div class="popup-overlay-category" id="addCategoryPopup" style="display:none;">
    <div class="popup-box-category">
        <form action="../logic/AddKategori.php" method="POST">
            <input type="text" class="input-text" placeholder="Category Name" name="nama_kategori" required>
            <select class="input-text" name="id_workspace" required>
                <option value="">Select Workspace</option>
                <?php foreach ($workspaceOptions as $ws): ?>
                    <option value="<?= $ws['id_workspace'] ?>">
                        <?= htmlspecialchars($ws['nama_workspace']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="icon-dropdown-category">
                <div class="dropdown-trigger" id="categoryIconDropdown">
                    <img src="../assets/images/select_icon.png" class="dropdown-btn-bg">
                    <div id="selectedIcon"></div>
                </div>
                <div class="icon-grid-wrapper" id="categoryIconGridWrapper">
                    <img src="../assets/images/bg_selecticon.png" class="dropdown-grid-bg">
                    <div class="icon-grid" id="selectedCategoryIcon">
                        <i class="hn hn-giphy"></i>
                        <i class="hn hn-bars-solid"></i>
                        <i class="hn hn-users-solid"></i>
                        <i class="hn hn-wallet-solid"></i>
                        <i class="hn hn-retro-camera-solid"></i>
                        <i class="hn hn-lock-solid"></i>
                        <i class="hn hn-exclamation-triangle-solid"></i>
                        <i class="hn hn-check-box-solid"></i>
                        <i class="hn hn-bell-solid"></i>
                        <i class="hn hn-calender-solid"></i>
                    </div>
                </div>
            </div>

            <div class="popup-actions">
                <button type="button" class="cancel-btn" id="cancelCategoryBtn">Cancel</button>
                <button type="submit" class="add-btn">Add</button>
            </div>
        </form>
    </div>
</div>