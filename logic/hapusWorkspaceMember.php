<?php
session_start();
include('../koneksi/koneksi.php');

$id_member = $_GET['data'];
$sql = "DELETE FROM `workspace_member` WHERE `id_member`='$id_member'";
mysqli_query($koneksi, $sql);
header("Location:member.php?notif=hapusberhasil");
?>