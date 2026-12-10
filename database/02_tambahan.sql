-- TokoKita | 02_tambahan.sql
-- Objek tambahan (tabel inti tidak diubah). Jalankan SETELAH 01_schema_dan_data.sql.
USE db_tokodaring;

-- Akun login (admin & pelanggan). Password disimpan sebagai hash bcrypt.
CREATE TABLE users (
    id_user       INT AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(50)  NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin','pelanggan') NOT NULL,
    id_pelanggan  CHAR(3) NULL UNIQUE,
    dibuat_pada   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
) ENGINE=InnoDB;

-- Opsi "nonaktifkan produk" tanpa mengubah tabel produk.
CREATE TABLE produk_nonaktif (
    id_produk   CHAR(3) PRIMARY KEY,
    dinonaktifkan_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE log_status_pesanan (
    id_log      INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan  INT NOT NULL,
    status_lama ENUM('diproses','dikirim','selesai','batal') NOT NULL,
    status_baru ENUM('diproses','dikirim','selesai','batal') NOT NULL,
    id_user     INT NULL,
    diubah_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
    FOREIGN KEY (id_user)    REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE percobaan_login (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(50) NOT NULL,
    ip    VARCHAR(45) NOT NULL,
    waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_waktu (email, waktu)
) ENGINE=InnoDB;

-- Akun DEMO (ganti sebelum dipakai sungguhan):
--   admin@tokokita.test  / admin123
--   <email pelanggan>    / pelanggan123   (mis. rina@mail.com)
INSERT INTO users (email, password_hash, role, id_pelanggan) VALUES
('admin@tokokita.test', '$2y$10$H9hpZC5V3jUXN/5iWe8n6uPCLEaO..0kwXXQGGeXxXc6X5xelFZP6', 'admin', NULL),
('rina@mail.com',  '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C01'),
('yoga@mail.com',  '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C02'),
('lina@mail.com',  '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C03'),
('bayu@mail.com',  '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C04'),
('tika@mail.com',  '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C05'),
('dimas@mail.com', '$2y$10$4SxYp4et2azHs3.ftgdF3OAy1kya4ExQeDiHlqT3vtdAZeZDdgRZ6', 'pelanggan', 'C06');
