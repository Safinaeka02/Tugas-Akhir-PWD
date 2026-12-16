<?php
include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$judul = $data['judul_tugas'] ?? null;
$deskripsi = $data['deskripsi'] ?? null;
$deadline = $data['deadline'] ?? null;
$prioritas = $data['prioritas'] ?? null;
$status = $data['status'] ?? null;

if (!$id || !$judul || !$deadline ||
    !$prioritas || !$status) {
    http_response_code(400);
    echo json_encode(["message" => "Data update belum lengkap"]);
    exit;
}

$query = "UPDATE tasks SET
    judul_tugas = ?,
    deskripsi = ?,
    deadline = ?,
    prioritas = ?,
    status = ?
    WHERE id = ?";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $judul,
    $deskripsi,
    $deadline,
    $prioritas,
    $status,
    $id
);

mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo json_encode(["message" => "Tugas berhasil diperbarui"]);
} else {
    echo json_encode([
        "message" => "Tidak ada perubahan atau tugas tidak ditemukan"
    ]);
}
?>
