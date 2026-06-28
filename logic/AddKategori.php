<?php
session_start();
include('koneksi.php');

$nama_kategori = $_POST['nama_kategori'];
$id_workspace = $_POST['id_workspace'];

if (empty($nama_kategori)) {
    header("Location:tambahkategori.php?notif=tambahkosong&jenis=nama_kategori");
} else {
    $sql = "INSERT INTO `kategori` (`id_workspace`, `nama_kategori`)
            VALUES ('$id_workspace', '$nama_kategori')";
    mysqli_query($koneksi, $sql);
    header("Location:../pages/today.php");
}
?>