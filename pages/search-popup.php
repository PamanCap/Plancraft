<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include('../logic/koneksi.php');

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>
<div id="searchPopup" class="popup" style="display:none;">
  <div class="popup-content">
    <form method="GET" action="" class="search-box">
      <i class="hn hn-search"></i>
      <input type="text" name="keyword" placeholder="Search your task..." value="<?= htmlspecialchars($keyword) ?>" required />
    </form>

    <?php if ($keyword !== ''): ?>
      <div class="search-results" style="margin-top: 15px; display: flex; flex-direction: column; gap: 10px;">
        <?php
        $stmt = $koneksi->prepare("SELECT id_tugas, nama_tugas FROM tugas WHERE nama_tugas LIKE ?");
        $searchTerm = "%" . $keyword . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $id = htmlspecialchars($row['id_tugas']);
            $name = htmlspecialchars($row['nama_tugas']);
            echo "
              <a href='task_detail.php?id=$id' class='search-result' 
                 style='padding: 10px; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; color: #333;'>
                $name
              </a>";
          }
        } else {
          echo "<div class='no-result' style='text-align:center; color:#777;'>No tasks found.</div>";
        }

        $stmt->close();
        ?>
      </div>
    <?php endif; ?>
  </div>
</div>
