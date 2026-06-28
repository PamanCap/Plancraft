<?php
if (!$koneksi->ping()) {
    $koneksi->close();
    include('koneksi.php');
}
date_default_timezone_set('Asia/Jakarta');

$deleteQuery = "
    DELETE n FROM notification n
    JOIN tugas t ON n.id_target = t.id_tugas
    WHERE n.notif_type = 'deadline'
    AND n.target_table = 'tugas'
    AND (DATE(t.tugas_deadline) NOT IN (CURDATE(), CURDATE() + INTERVAL 1 DAY)
         OR t.status_tugas = 'selesai')
";
$koneksi->query($deleteQuery);

$query = "SELECT t.id_tugas, t.nama_tugas, t.createdBy
          FROM tugas t
          LEFT JOIN notification n ON n.id_target = t.id_tugas AND n.notif_type = 'deadline' AND n.target_table = 'tugas'
          WHERE (DATE(t.tugas_deadline) = CURDATE() OR DATE(t.tugas_deadline) = CURDATE() + INTERVAL 1 DAY)
          AND n.id_notification IS NULL
          AND t.status_tugas != 'selesai'";

$result = $koneksi->query($query);

while ($row = $result->fetch_assoc()) {
    $message = "Deadline for task: " . $row['nama_tugas'] . " is soon!";
    $stmt = $koneksi->prepare("INSERT INTO notification (id_user, notif_type, notif_message, target_table, id_target) VALUES (?, 'deadline', ?, 'tugas', ?)");
    $stmt->bind_param("isi", $row['createdBy'], $message, $row['id_tugas']);
    $stmt->execute();
}
?>
