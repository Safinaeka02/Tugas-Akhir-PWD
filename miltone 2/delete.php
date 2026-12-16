<?php
include "koneksi.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;

if (!$id) {
    http_response_code(400);

    echo json_encode([
        "message" => "ID tugas wajib diisi"
    ]);
    exit;
}

mysqli_begin_transaction($conn);

try {

    // Mengambil data tugas sebelum dihapus
    $cek = mysqli_prepare(
        $conn,
        "SELECT user_id, judul_tugas
         FROM tasks WHERE id = ?"
    );

    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);

    $result = mysqli_stmt_get_result($cek);
    $task = mysqli_fetch_assoc($result);

    if (!$task) {
        mysqli_rollback($conn);
        http_response_code(404);

        echo json_encode([
            "message" => "Tugas tidak ditemukan"
        ]);
        exit;
    }

    $user_id = $task['user_id'];
    $judul = $task['judul_tugas'];

    // Menghapus data tugas
    $query = "DELETE FROM tasks WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    // Menyimpan riwayat aktivitas
    $aktivitas = "Hapus Tugas";
    $log_deskripsi = "Menghapus tugas: " . $judul;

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

    echo json_encode([
        "message" => "Tugas berhasil dihapus",
        "activity" => "Riwayat aktivitas berhasil disimpan"
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    http_response_code(500);

    echo json_encode([
        "message" => "Gagal menghapus tugas atau menyimpan aktivitas",
        "error" => $e->getMessage()
    ]);
}
?>