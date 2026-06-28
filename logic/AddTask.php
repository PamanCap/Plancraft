<?php
session_start();
include('koneksi.php');

$id_kategori = $_POST['id_kategori'];
$id_workspace = $_POST['id_workspace'];
$nama_tugas = $_POST['nama_tugas'];
$status_tugas = $_POST['status_tugas'];
$file_tugas = '';
if (isset($_FILES['file_tugas']) && $_FILES['file_tugas']['error'] === 0) {
    $fileName = basename($_FILES['file_tugas']['name']);
    $targetDir = "../uploads/";
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['file_tugas']['tmp_name'], $targetFile)) {
        $file_tugas = $targetFile;
    }
}

$deskripsi_tugas = $_POST['deskripsi_tugas'];
$priority_tugas = $_POST['priority_tugas'];
$tugas_deadline = $_POST['tugas_deadline'];

$createdAt = date("Y-m-d H:i:s");
$createdBy = $_SESSION['id_user'];

if (empty($nama_tugas)) {
    header("Location:tambahtugas.php?notif=tambahkosong&jenis=nama_tugas");
} elseif (empty($id_kategori)) {
    header("Location:tambahtugas.php?notif=tambahkosong&jenis=kategori");
} elseif (empty($id_workspace)) {
    header("Location:tambahtugas.php?notif=tambahkosong&jenis=workspace");
} else {
    $sql = "INSERT INTO `tugas` (
                `id_kategori`, `id_workspace`, `nama_tugas`, `status_tugas`, 
                `file_tugas`, `deskripsi_tugas`, `priority_tugas`, 
                `createdAt`, `createdBy`, `tugas_deadline`
            ) VALUES (
                '$id_kategori', '$id_workspace', '$nama_tugas', '$status_tugas', 
                '$file_tugas', '$deskripsi_tugas', '$priority_tugas', 
                '$createdAt', '$createdBy', '$tugas_deadline'
            )";
    mysqli_query($koneksi, $sql);
    header("Location:../pages/category.php?id=$id_kategori");
}
