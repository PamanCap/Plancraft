<?php
session_start();
include('koneksi.php');

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    if (empty($username)) {
        header("Location:../pages/login.php?gagal=userKosong");
        exit();
    } elseif (empty($password)) {
        header("Location:../pages/login.php?gagal=passKosong");
        exit();
    }

    $query = "SELECT id_user, username, password, role FROM user WHERE username = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 1) {
                header("Location: ../pages/today.php");
            } elseif ($user['role'] == 2) {
                header("Location: ../pages/completed.html");
            } else {
                header("Location: ../pages/today.php");
            }

            exit;
        } else {
            header("Location: ../pages/index.php?gagal=userpassSalah");
            exit();
        }
    } else {
        header("Location: ../pages/index.php?gagal=userpassSalah");
        exit();
    }
}
?>
