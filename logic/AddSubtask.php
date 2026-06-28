<?php
session_start();
include('../koneksi/koneksi.php');

$id_kategori = $_POST['id_kategori'];
$id_workspace = $_POST['id_workspace'];
$nama_tugas = $_POST['nama_tugas'];
$status_tugas = $_POST['status_tugas'];
$file_tugas = $_POST['file_tugas'];
$deskripsi_tugas = $_POST['deskripsi_tugas'];
$priority_tugas = $_POST['priority_tugas'];
$createdAt = date("Y-m-d H:i:s");
$createdBy = $_SESSION['id_user'];
$tugas_deadline = $_POST['tugas_deadline'];

if (empty($nama_tugas)) {
    header("Location:add_task.php?notif=tambahkosong&jenis=nama_tugas");
} else if (empty($id_kategori)) {
    header("Location:add_task.php?notif=tambahkosong&jenis=kategori");
} else {
    $sql = "INSERT INTO `tugas` (`id_kategori`, `id_workspace`, `nama_tugas`, `status_tugas`, `file_tugas`, `deskripsi_tugas`, `priority_tugas`, `createdAt`, `createdBy`, `tugas_deadline`)
            VALUES ('$id_kategori', '$id_workspace', '$nama_tugas', '$status_tugas', '$file_tugas', '$deskripsi_tugas', '$priority_tugas', '$createdAt', '$createdBy', '$tugas_deadline')";
    mysqli_query($koneksi, $sql);
    header("Location:kategori.php?notif=tambahberhasil");
}
?>