<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);$dotenv->load();

header('Content-Type: application/json');

$host =$_ENV['DB_HOST'];
$user =$_ENV['DB_USER'];
$pass =$_ENV['DB_PASS'];
$db   =$_ENV['DB_NAME'];

$conn = new mysqli($host,$user, $pass,$db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]);
    exit;
}