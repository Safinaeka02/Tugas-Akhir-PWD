<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth_middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan PUT atau POST."]);
    exit;
}

$authUser = authenticateUser();
$data = json_decode(file_get_contents("php://input"), true);

$id        = isset($data['id']) ? (int)$data['id'] : 0;
$judul     = trim($data['judul_tugas'] ?? '');
$deskripsi = trim($data['deskripsi'] ?? '');
$deadline  = trim($data['deadline'] ?? '');
$prioritas = trim($data['prioritas'] ?? '');
$status    = trim($data['status'] ?? '');

$allowedPrioritas = ['rendah', 'sedang', 'tinggi'];
$allowedStatus    = ['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'];

if ($id <= 0 || $judul === '' || $deadline === '' || $prioritas === '' || $status === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data update (id, judul_tugas, deadline, prioritas, status) belum lengkap."]);
    exit;
}

if (!in_array($prioritas, $allowedPrioritas, true) || !in_array($status, $allowedStatus, true)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Nilai prioritas atau status tidak valid."]);
    exit;
}

if (strtotime($deadline) === false) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Format deadline tidak valid."]);
    exit;
}

$checkStmt = mysqli_prepare($conn, "SELECT user_id FROM tasks WHERE id = ?");
mysqli_stmt_bind_param($checkStmt, "i", $id);
mysqli_stmt_execute($checkStmt);
$task = mysqli_fetch_assoc(mysqli_stmt_get_result($checkStmt));

if (!$task) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Tugas tidak ditemukan."]);
    exit;
}

if ($authUser['role'] !== 'admin' && (int)$task['user_id'] !== (int)$authUser['id']) {
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Anda hanya boleh mengubah tugas milik sendiri."]);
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
mysqli_stmt_bind_param($stmt, "sssssi", $judul, $deskripsi, $deadline, $prioritas, $status, $id);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Tugas berhasil diperbarui"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal memperbarui tugas"]);
}