<?php
session_start();
include('../koneksi/koneksi.php');

$id_kategori = $_POST['id_kategori'];
$nama_kategori = $_POST['nama_kategori'];

if (empty($nama_kategori)) {
    header("Location:editkategori.php?data=$id_kategori&notif=editkosong&jenis=nama_kategori");
} else {
    $sql = "UPDATE `kategori` SET `nama_kategori`='$nama_kategori' WHERE `id_kategori`='$id_kategori'";
    mysqli_query($koneksi, $sql);
    header("Location:kategori.php?notif=editberhasil");
}
?>