<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth_middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan DELETE atau POST."]);
    exit;
}

$authUser = authenticateUser();
$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID tugas wajib diisi dan valid."]);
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
    echo json_encode(["status" => "error", "message" => "Akses ditolak. Anda hanya boleh menghapus tugas milik sendiri."]);
    exit;
}

$query = "DELETE FROM tasks WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Tugas berhasil dihapus"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menghapus tugas"]);
}