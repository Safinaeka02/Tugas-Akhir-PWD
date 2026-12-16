CREATE DATABASE IF NOT EXISTS task_management;
USE task_management;

-- =====================================
-- 1. TABEL USERS
-- Menyimpan data pengguna/mahasiswa
-- =====================================

CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- =====================================
-- 2. TABEL COURSES
-- Menyimpan data mata kuliah
-- =====================================

CREATE TABLE courses (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    nama_matkul VARCHAR(150) NOT NULL,
    dosen VARCHAR(100),
    semester VARCHAR(30),

    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =====================================
-- 3. TABEL TASKS
-- Menyimpan data tugas mahasiswa
-- =====================================

CREATE TABLE tasks (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    course_id BIGINT NOT NULL,
    judul_tugas VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    tanggal_mulai DATE NOT NULL,
    deadline DATE NOT NULL,

    prioritas ENUM(
        'rendah',
        'sedang',
        'tinggi'
    ) DEFAULT 'sedang',

    status ENUM(
        'belum_dikerjakan',
        'sedang_dikerjakan',
        'selesai'
    ) DEFAULT 'belum_dikerjakan',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);

-- =====================================
-- 4. TABEL ACTIVITY_LOGS
-- Menyimpan riwayat aktivitas pengguna
-- =====================================

CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- =====================================
-- 5. DATA CONTOH USERS
-- =====================================

INSERT INTO users (
    nama,
    nim,
    email,
    password
)
VALUES (
    'Mahasiswa Demo',
    '2400000001',
    'demo@gmail.com',
    'password-demo'
);

-- =====================================
-- 6. DATA CONTOH COURSES
-- =====================================

INSERT INTO courses (
    user_id,
    nama_matkul,
    dosen,
    semester
)
VALUES (
    1,
    'Pemrograman Web Dinamis',
    'Dosen Demo',
    '3'
);

-- =====================================
-- 7. DATA CONTOH TASKS
-- =====================================

INSERT INTO tasks (
    user_id,
    course_id,
    judul_tugas,
    deskripsi,
    tanggal_mulai,
    deadline,
    prioritas,
    status
)
VALUES (
    1,
    1,
    'Membuat Website',
    'Membuat tugas CRUD PHP',
    '2026-12-02',
    '2026-12-10',
    'tinggi',
    'belum_dikerjakan'
);

-- =====================================
-- 8. DATA CONTOH ACTIVITY_LOGS
-- =====================================

INSERT INTO activity_logs (
    user_id,
    aktivitas,
    deskripsi
)
VALUES
(
    1,
    'Tambah Tugas',
    'Menambahkan tugas Membuat Website'
),
(
    1,
    'Tambah Mata Kuliah',
    'Menambahkan mata kuliah Pemrograman Web Dinamis'
);

-- =====================================
-- 9. MENAMPILKAN SELURUH TABEL
-- =====================================

SHOW TABLES;