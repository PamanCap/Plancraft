<?php
session_start();
include('../koneksi/koneksi.php');

$id_member = $_POST['id_member'];
$id_user = $_POST['id_user'];
$role = $_POST['role'];

if (empty($id_user)) {
    header("Location:editmember.php?data=$id_member&notif=editkosong&jenis=user");
} else {
    $sql = "UPDATE `workspace_member` SET `id_user`='$id_user', `role`='$role' WHERE `id_member`='$id_member'";
    mysqli_query($koneksi, $sql);
    header("Location:member.php?notif=editberhasil");
}
?>