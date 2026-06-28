<?php
session_start();
include('../koneksi/koneksi.php');

$id_workspace = $_POST['id_workspace'];
$nama_workspace = $_POST['nama_workspace'];

if (empty($nama_workspace)) {
    header("Location:editworkspace.php?data=$id_workspace&notif=editkosong&jenis=nama_workspace");
} else {
    $sql = "UPDATE `workspace` SET `nama_workspace`='$nama_workspace' WHERE `id_workspace`='$id_workspace'";
    mysqli_query($koneksi, $sql);
    header("Location:workspace.php?notif=editberhasil");
}
?>