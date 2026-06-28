<?php
session_start();
include('koneksi.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
    $email = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
    $password = mysqli_real_escape_string($koneksi, $_POST['password'] ?? '');
    $confirm = mysqli_real_escape_string($koneksi, $_POST['confirm'] ?? '');

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        header("Location: ../pages/register.php?error=emptyfields");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../pages/register.php?error=invalidemail");
        exit();
    }

    if ($password !== $confirm) {
        header("Location: ../pages/register.php?error=passwordmismatch");
        exit();
    }

    $check = mysqli_query($koneksi, "SELECT * FROM user WHERE email = '$email' AND deletedAt IS NULL");
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../pages/register.php?error=emailtaken");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $role = 'user';
    $createdAt = date('Y-m-d H:i:s');

    $insert = mysqli_query($koneksi, "INSERT INTO user (username, email, password, createdAt, role) VALUES (
        '$username',
        '$email',
        '$hashedPassword',
        '$createdAt',
        '$role'
    )");

    if ($insert) {
        header("Location: ../pages/index.php?register=success");
        exit();
    } else {
        header("Location: ../pages/register.php?error=insertfail");
        exit();
    }
} else {
    header("Location: ../pages/register.php");
    exit();
}
