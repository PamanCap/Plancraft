<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_GET['data'])) {
    $id_tugas = $_GET['data'];
    $sql = "DELETE FROM `tugas` WHERE `id_tugas`='$id_tugas'";
    mysqli_query($koneksi, $sql);
}
header("Location:tugas.php?notif=hapusberhasil");
?>