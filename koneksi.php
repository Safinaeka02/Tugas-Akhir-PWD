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
    echo json_encode([
        "message" => "Data update belum lengkap"
    ]);
    exit;
}

mysqli_begin_transaction($conn);

try {

    // Mengambil data tugas sebelum diperbarui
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

    // Memperbarui data tugas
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

    // Menyimpan riwayat aktivitas
    $aktivitas = "Update Tugas";

    $log_deskripsi = "Mengubah tugas: " .
                     $task['judul_tugas'] .
                     " menjadi: " . $judul;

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
        "message" => "Tugas berhasil diperbarui",
        "activity" => "Riwayat aktivitas berhasil disimpan"
    ]);

} catch (Exception $e) {

    mysqli_rollback($conn);

    http_response_code(500);

    echo json_encode([
        "message" => "Gagal memperbarui tugas atau menyimpan aktivitas",
        "error" => $e->getMessage()
    ]);
}
?>