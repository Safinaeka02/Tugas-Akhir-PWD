<?php
require_once __DIR__ . '/vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function authenticateUser() {
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

    if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Token tidak ditemukan. Sertakan Header Authorization: Bearer <token>'
        ]);
        exit;
    }

    $jwt = $matches[1];
    $secretKey = $_ENV['JWT_SECRET'];
    $algo = $_ENV['JWT_ALGO'] ?? 'HS256';

    try {
        $decoded = JWT::decode($jwt, new Key($secretKey, $algo));
        return (array) $decoded->data;
    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Token tidak valid atau sudah kadaluarsa: ' . $e->getMessage()
        ]);
        exit;
    }
}

function authorizeRole(array $allowedRoles, array $user) {
    if (!in_array($user['role'], $allowedRoles, true)) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'message' => 'Akses ditolak. Peran Anda (' . $user['role'] . ') tidak memiliki izin untuk aksi ini.'
        ]);
        exit;
    }
}