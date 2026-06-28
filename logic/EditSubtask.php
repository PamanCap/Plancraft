<?php
session_start();
include('../koneksi/koneksi.php');

if (isset($_POST['id_tugas'])) {
    $id_tugas = $_POST['id_tugas'];
    $id_kategori = $_POST['id_kategori'];
    $id_workspace = $_POST['id_workspace'];
    $nama_tugas = $_POST['nama_tugas'];
    $status_tugas = $_POST['status_tugas'];
    $file_tugas = $_POST['file_tugas'];
    $deskripsi_tugas = $_POST['deskripsi_tugas'];
    $priority_tugas = $_POST['priority_tugas'];
    $tugas_deadline = $_POST['tugas_deadline'];

    if (empty($nama_tugas)) {
        header("Location:task_edit.php?data=$id_tugas&notif=editkosong&jenis=nama_tugas");
    } else {
        $sql = "UPDATE `tugas` SET
                `id_kategori`='$id_kategori',
                `id_workspace`='$id_workspace',
                `nama_tugas`='$nama_tugas',
                `status_tugas`='$status_tugas',
                `file_tugas`='$file_tugas',
                `deskripsi_tugas`='$deskripsi_tugas',
                `priority_tugas`='$priority_tugas',
                `tugas_deadline`='$tugas_deadline'
                WHERE `id_tugas`='$id_tugas'";
        mysqli_query($koneksi, $sql);
        header("Location:kategori.php?notif=editberhasil");
    }
}
?>