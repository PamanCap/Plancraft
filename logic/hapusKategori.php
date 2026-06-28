<?php
session_start();
include('../koneksi/koneksi.php');

$id_kategori = $_GET['data'];
$sql = "DELETE FROM `kategori` WHERE `id_kategori`='$id_kategori'";
mysqli_query($koneksi, $sql);
header("Location:kategori.php?notif=hapusberhasil");
