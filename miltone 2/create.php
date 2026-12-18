<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth_middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan POST."]);
    exit;
}

$authUser = authenticateUser();
$data = json_decode(file_get_contents("php://input"), true);

$user_id       = ($authUser['role'] === 'admin' && !empty($data['user_id'])) ? (int)$data['user_id'] : (int)$authUser['id'];
$course_id     = isset($data['course_id']) ? (int)$data['course_id'] : 0;
$judul         = trim($data['judul_tugas'] ?? '');
$deskripsi     = trim($data['deskripsi'] ?? '');
$tanggal_mulai = trim($data['tanggal_mulai'] ?? '');
$deadline      = trim($data['deadline'] ?? '');
$prioritas     = trim($data['prioritas'] ?? 'sedang');
$status        = trim($data['status'] ?? 'belum_dikerjakan');

$allowedPrioritas = ['rendah', 'sedang', 'tinggi'];
$allowedStatus    = ['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'];

if ($course_id <= 0 || $judul === '' || $tanggal_mulai === '' || $deadline === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data wajib (course_id, judul_tugas, tanggal_mulai, deadline) belum lengkap."]);
    exit;
}

if (!in_array($prioritas, $allowedPrioritas, true)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Prioritas harus salah satu dari: rendah, sedang, tinggi."]);
    exit;
}

if (!in_array($status, $allowedStatus, true)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Status harus salah satu dari: belum_dikerjakan, sedang_dikerjakan, selesai."]);
    exit;
}

if (strtotime($tanggal_mulai) === false || strtotime($deadline) === false || strtotime($deadline) < strtotime($tanggal_mulai)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Format tanggal tidak valid atau deadline lebih awal dari tanggal mulai."]);
    exit;
}

$query = "INSERT INTO tasks
    (user_id, course_id, judul_tugas, deskripsi, tanggal_mulai, deadline, prioritas, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param(
    $stmt,
    "iissssss",
    $user_id,
    $course_id,
    $judul,
    $deskripsi,
    $tanggal_mulai,
    $deadline,
    $prioritas,
    $status
);

if (mysqli_stmt_execute($stmt)) {
    http_response_code(201);
    echo json_encode([
        "status" => "success",
        "message" => "Tugas berhasil ditambahkan",
        "id" => mysqli_insert_id($conn)
    ]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menambahkan tugas. Pastikan course_id valid."]);
}