<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth_middleware.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan. Gunakan GET."]);
    exit;
}

$authUser = authenticateUser();

if ($authUser['role'] === 'admin') {
    $query = "SELECT tasks.*, courses.nama_matkul, users.nama AS nama_user
              FROM tasks
              JOIN courses ON tasks.course_id = courses.id
              JOIN users ON tasks.user_id = users.id
              ORDER BY tasks.id DESC";
    $stmt = mysqli_prepare($conn, $query);
} else {
    $query = "SELECT tasks.*, courses.nama_matkul
              FROM tasks
              JOIN courses ON tasks.course_id = courses.id
              WHERE tasks.user_id = ?
              ORDER BY tasks.id DESC";
    $stmt = mysqli_prepare($conn, $query);
    $uid = (int)$authUser['id'];
    mysqli_stmt_bind_param($stmt, "i", $uid);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

http_response_code(200);
echo json_encode([
    "status" => "success",
    "message" => "Data tugas berhasil ditampilkan",
    "data" => $data
]);