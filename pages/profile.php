<?php
session_start();
include('../logic/koneksi.php');

$id_user = $_SESSION['id_user'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $stmt = $koneksi->prepare("UPDATE user SET username = ?, email = ? WHERE id_user = ?");
    $stmt->bind_param("ssi", $username, $email, $id_user);
    $stmt->execute();
    header("Location: ../pages/today.php");
    $stmt->close();
  } elseif (isset($_POST['delete'])) {
    $stmt = $koneksi->prepare("UPDATE user SET deletedAt = NOW() WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    session_destroy();
    header("Location: index.php");
    exit;
  }
}

$stmt = $koneksi->prepare("SELECT * FROM user WHERE id_user = ? AND deletedAt IS NULL");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
    <link rel="stylesheet" href="../css/sidebarrr.css">
  <link rel="stylesheet" href="../css/profile.css">
</head>
<body class="profile-page">

<div class="profile-wrapper">
  <div class="profile-container">
    <div class="profile-title">My Profile</div>
    <form method="POST">
      <div class="profile-info">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
      </div>
      <div class="profile-info">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>
      <div class="profile-actions">
        <button type="submit" name="update">Update</button>
        <button type="submit" name="delete" onclick="return confirm('Delete profile?');">Delete</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
