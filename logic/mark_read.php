<?php
include('koneksi.php');
$data = json_decode(file_get_contents("php://input"), true);
$notifId = $data['id'];

$stmt = $koneksi->prepare("UPDATE notification SET is_read = 1 WHERE id_notification = ?");
$stmt->bind_param("i", $notifId);
$stmt->execute();
echo json_encode(["success" => true]);