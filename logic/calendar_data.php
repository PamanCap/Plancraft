<?php
include('../logic/koneksi.php');
$id_user = $_SESSION['id_user'];

$query = "SELECT nama_tugas, tugas_deadline FROM tugas WHERE createdBy = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => $row['nama_tugas'],
        'date' => $row['tugas_deadline']
    ];
}
echo json_encode($events);
?>