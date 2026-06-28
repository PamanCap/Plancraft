<?php
session_start();
include('../koneksi/koneksi.php');

$nama_workspace = $_POST['nama_workspace'];
$createdBy = $_SESSION['id_user'];
$createdAt = date("Y-m-d H:i:s");

if (empty($nama_workspace)) {
    header("Location:tambahworkspace.php?notif=tambahkosong&jenis=nama_workspace");
} else {
    $sql = "INSERT INTO `workspace` (`nama_workspace`, `createdBy`, `createdAt`)
            VALUES ('$nama_workspace', '$createdBy', '$createdAt')";
    mysqli_query($koneksi, $sql);
    header("Location:workspace.php?notif=tambahberhasil");
}
?>