<?php
session_start();
include('../koneksi/koneksi.php');

$id_workspace = $_POST['id_workspace'];
$id_user = $_POST['id_user'];
$role = $_POST['role'];

if (empty($id_user)) {
    header("Location:tambahmember.php?notif=tambahkosong&jenis=user");
} else {
    $sql = "INSERT INTO `workspace_member` (`id_workspace`, `id_user`, `role`)
            VALUES ('$id_workspace', '$id_user', '$role')";
    mysqli_query($koneksi, $sql);
    header("Location:member.php?notif=tambahberhasil");
}
?>