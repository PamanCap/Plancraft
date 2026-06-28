<?php
include('../logic/koneksi.php');
$keyword = $_GET['q'];

$query = "SELECT * FROM tugas WHERE nama_tugas LIKE ?";
$stmt = mysqli_prepare($conn, $query);
$like = "%$keyword%";
mysqli_stmt_bind_param($stmt, 's', $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$tasks = [];
while ($row = mysqli_fetch_assoc($result)) {
    $tasks[] = $row;
}
echo json_encode($tasks);
?>