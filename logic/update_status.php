<?php
header("Content-Type: application/json");
include('koneksi.php');

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id']) && isset($data['status'])) {
    $taskId = $data['id'];
    $status = $data['status'];

    $query = "UPDATE tugas SET status_tugas = ? WHERE id_tugas = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("si", $status, $taskId);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}

$koneksi->close();
