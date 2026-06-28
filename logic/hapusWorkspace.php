<?php
session_start();
include('../koneksi/koneksi.php');

$id_workspace = $_GET['data'];
$sql = "DELETE FROM `workspace` WHERE `id_workspace`='$id_workspace'";
mysqli_query($koneksi, $sql);
header("Location:workspace.php?notif=hapusberhasil");
?>