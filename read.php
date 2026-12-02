<?php
include "koneksi.php";

$query = "SELECT
    tasks.*,
    courses.nama_matkul
    FROM tasks
    JOIN courses ON tasks.course_id = courses.id
    ORDER BY tasks.id DESC";

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode([
    "message" => "Data tugas berhasil ditampilkan",
    "data" => $data
]);
?>
