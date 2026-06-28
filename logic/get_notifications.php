<?php
include('koneksi.php');
session_start();
$id_user = $_SESSION['id_user'];

$stmt = $koneksi->prepare("SELECT id_notification, notif_message, id_target FROM notification WHERE id_user = ? AND is_read = 0 ORDER BY created_at DESC");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

$notifs = [];
while ($row = $result->fetch_assoc()) {
  $notifs[] = $row;
}
echo json_encode($notifs);
