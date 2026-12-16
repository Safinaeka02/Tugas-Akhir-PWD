<?php
include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;
$course_id = $data['course_id'] ?? null;
$judul = $data['judul_tugas'] ?? null;
$deskripsi = $data['deskripsi'] ?? null;
$tanggal_mulai = $data['tanggal_mulai'] ?? null;
$deadline = $data['deadline'] ?? null;
$prioritas = $data['prioritas'] ?? 'sedang';
$status = $data['status'] ?? 'belum_dikerjakan';

if (!$user_id || !$course_id || !$judul ||
    !$tanggal_mulai || !$deadline) {
    http_response_code(400);
    echo json_encode([
        "message" => "Data wajib belum lengkap"
    ]);
    exit;
}

mysqli_begin_transaction($conn);

try {

    // Menambahkan data tugas
    $query = "INSERT INTO tasks
    (user_id, course_id, judul_tugas, deskripsi,
    tanggal_mulai, deadline, prioritas, status)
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

    mysqli_stmt_execute($stmt);

    $task_id = mysqli_insert_id($conn);

    // Menyimpan riwayat aktivitas
    $aktivitas = "Tambah Tugas";
    $log_deskripsi = "Menambahkan tugas: " . $judul;

    $log = mysqli_prepare(
        $conn,
        "INSERT INTO activity_logs
        (user_id, aktivitas, deskripsi)
        VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $log,
        "iss",
        $user_id,
        $aktivitas,
        $log_deskripsi
    );

    mysqli_stmt_execute($log);

    mysqli_commit($conn);

    http_response_code(201);

    echo json_encode([
        "message" => "Tugas berhasil ditambahkan",
        "id" => $task_id,
        "activity" => "Riwayat aktivitas berhasil disimpan"
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    http_response_code(500);

    echo json_encode([
        "message" => "Gagal menambahkan tugas atau menyimpan aktivitas",
        "error" => $e->getMessage()
    ]);
}
?>