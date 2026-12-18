CREATE DATABASE IF NOT EXISTS task_management;
USE task_management;

CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'mahasiswa') NOT NULL DEFAULT 'mahasiswa'
);

CREATE TABLE courses (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    nama_matkul VARCHAR(150) NOT NULL,
    dosen VARCHAR(100),
    semester VARCHAR(30),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE tasks (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    course_id BIGINT NOT NULL,
    judul_tugas VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    tanggal_mulai DATE NOT NULL,
    deadline DATE NOT NULL,
    prioritas ENUM('rendah', 'sedang', 'tinggi') DEFAULT 'sedang',
    status ENUM('belum_dikerjakan', 'sedang_dikerjakan', 'selesai') DEFAULT 'belum_dikerjakan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Password kedua akun demo di bawah ini adalah: password
INSERT INTO users (nama, nim, email, password, role)
VALUES
(
    'Mahasiswa Demo',
    '2400000001',
    'demo@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'mahasiswa'
),
(
    'Admin Demo',
    '0000000001',
    'admin@gmail.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);

INSERT INTO courses (user_id, nama_matkul, dosen, semester)
VALUES (1, 'Pemrograman Web Dinamis', 'Dosen Demo', '3');

INSERT INTO tasks (user_id, course_id, judul_tugas, deskripsi, tanggal_mulai, deadline, prioritas, status)
VALUES (1, 1, 'Membuat Website', 'Membuat tugas CRUD PHP', '2026-12-02', '2026-12-10', 'tinggi', 'belum_dikerjakan');

INSERT INTO activity_logs (user_id, aktivitas, deskripsi)
VALUES
(1, 'Tambah Tugas', 'Menambahkan tugas Membuat Website'),
(1, 'Tambah Mata Kuliah', 'Menambahkan mata kuliah Pemrograman Web Dinamis');