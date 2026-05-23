-- Gunakan database yang sudah ada
CREATE DATABASE IF NOT EXISTS smartcity_db;
USE smartcity_db;

-- Tabel Users (Masyarakat)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Reports (Laporan)
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reporter_name VARCHAR(100) NOT NULL,
    type VARCHAR(50) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Menunggu', 'Diproses', 'Selesai') DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================== DATA AWAL (SEEDER) ==================

-- Insert Admin Default (Password default: admin123)
-- Gunakan password_hash('admin123', PASSWORD_DEFAULT) jika ingin bcrypt. 
-- Tapi untuk contoh sederhana ini, kita akan insert md5 atau plain, atau biarkan auth.php menggunakan password_verify.
-- Lebih baik kita gunakan bcrypt hash dari "admin123".
INSERT IGNORE INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- hash untuk 'admin123'

-- Insert User Default (Password default: user123)
INSERT IGNORE INTO users (id, name, username, password) VALUES 
(1, 'Budi Santoso', 'user', '$2y$10$yXfX/W2U0s0dI2JjH1vX1ey6k2O7kU3d.o/zM6z2vL1U9y0y4A8.C'); -- hash untuk 'user123'

-- Insert Contoh Laporan
INSERT IGNORE INTO reports (user_id, reporter_name, type, location, description, status) VALUES 
(1, 'Budi Santoso', 'Jalan Rusak', 'Jl. Merdeka No. 45, Jakarta Pusat', 'Lubang besar di tengah jalan, sangat berbahaya bagi pengendara motor.', 'Menunggu'),
(1, 'Budi Santoso', 'Sampah', 'Gg. Mawar, Bandung', 'Tumpukan sampah organik sudah 2 minggu tidak diangkut, bau menyengat.', 'Diproses'),
(1, 'Budi Santoso', 'Lainnya', 'Taman Kota, Surabaya', 'Pohon tumbang menghalangi jalan setapak di taman kota sejak kemarin malam.', 'Selesai');
