<?php
require_once __DIR__ . '/koneksi.php';

use Firebase\JWT\JWT;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan. Gunakan POST.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if ($email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Email dan password wajib diisi.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Email atau password salah.']);
    exit;
}

$issuedAt = time();
$expireAt = $issuedAt + (60 * 60 * 2); // Berlaku 2 jam

$payload = [
    'iat' => $issuedAt,
    'exp' => $expireAt,
    'data' => [
        'id'    => (int)$user['id'],
        'nama'  => $user['nama'],
        'email' => $user['email'],
        'role'  => $user['role']
    ]
];

$secretKey = $_ENV['JWT_SECRET'];
$algo      = $_ENV['JWT_ALGO'] ?? 'HS256';
$jwt       = JWT::encode($payload, $secretKey, $algo);

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Login berhasil',
    'token' => $jwt,
    'user' => [
        'id'    => (int)$user['id'],
        'nama'  => $user['nama'],
        'email' => $user['email'],
        'role'  => $user['role']
    ]
]);