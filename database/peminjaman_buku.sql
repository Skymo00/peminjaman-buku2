-- Database utama aplikasi peminjaman buku
-- Cocok untuk import manual ke MySQL / MariaDB

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS borrowings;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NULL UNIQUE,
    student_number VARCHAR(50) NULL UNIQUE,
    class_name VARCHAR(50) NULL,
    phone VARCHAR(30) NULL,
    address TEXT NULL,
    role ENUM('admin', 'siswa') NOT NULL DEFAULT 'siswa',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255) NULL,
    publish_year INT NULL,
    category VARCHAR(100) NULL,
    shelf_code VARCHAR(50) NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 1,
    description TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE borrowings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(255) NOT NULL UNIQUE,
    user_id BIGINT UNSIGNED NOT NULL,
    book_id BIGINT UNSIGNED NOT NULL,
    borrowed_at DATE NOT NULL,
    due_date DATE NOT NULL,
    returned_at DATE NULL,
    status ENUM('dipinjam', 'dikembalikan') NOT NULL DEFAULT 'dipinjam',
    notes TEXT NULL,
    return_notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX borrowings_status_due_date_index (status, due_date),
    CONSTRAINT borrowings_user_id_foreign FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT borrowings_book_id_foreign FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (id, name, username, email, student_number, class_name, phone, address, role, is_active, password, remember_token, created_at, updated_at) VALUES
(1, 'Admin Perpustakaan', 'admin', 'admin@perpus.test', NULL, NULL, NULL, NULL, 'admin', 1, '$2y$10$3UHfQVA6XrzDFQXxAYuRee.6JZLiTHqDpuERiT/ZH8us4ax7c/caW', NULL, NOW(), NOW()),
(2, 'Nadia Siswa', 'siswa1', 'siswa1@perpus.test', 'NIS-001', 'XI RPL 1', '081234567890', 'Jl. Pendidikan No. 1', 'siswa', 1, '$2y$10$yj6KUt4cTFq5dGEnzGf/J.cjVv0DiXmH0GQCVgsjZ3w2NfMWqUguC', NULL, NOW(), NOW());

INSERT INTO books (id, title, author, publisher, publish_year, category, shelf_code, stock, description, created_at, updated_at) VALUES
(1, 'Algoritma dan Pemrograman Dasar', 'Siti Rahmawati', 'Pustaka Informatika', 2023, 'Teknologi', 'TIK-A1', 5, 'Buku pengantar logika algoritma dan dasar pemrograman untuk siswa sekolah.', NOW(), NOW()),
(2, 'Basis Data untuk Sekolah Menengah', 'Andi Saputra', 'Cerdas Digital', 2022, 'Database', 'DB-B2', 4, 'Membahas konsep ERD, relasi tabel, dan SQL dasar.', NOW(), NOW()),
(3, 'Pemrograman Web Modern', 'Rina Oktavia', 'Media Belajar', 2024, 'Web', 'WEB-C3', 3, 'Panduan membangun aplikasi web dari HTML hingga backend.', NOW(), NOW()),
(4, 'Matematika Diskrit Praktis', 'Budi Setiawan', 'Edu Press', 2021, 'Matematika', 'MAT-D4', 2, 'Membantu memahami logika, himpunan, dan graf secara terapan.', NOW(), NOW());

INSERT INTO borrowings (id, code, user_id, book_id, borrowed_at, due_date, returned_at, status, notes, return_notes, created_at, updated_at) VALUES
(1, 'TRX-SEED-001', 2, 1, CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 5 DAY, NULL, 'dipinjam', 'Contoh data transaksi awal.', NULL, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
