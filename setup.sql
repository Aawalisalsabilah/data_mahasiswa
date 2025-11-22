USE `data-mahasiswa-database`;

-- Buat tabel mahasiswa
CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert data contoh (opsional)
INSERT INTO mahasiswa (nim, nama, prodi) VALUES
('2024001', 'Budi Santoso', 'Teknik Informatika'),
('2024002', 'Siti Nurhaliza', 'Sistem Informasi'),
('2024003', 'Ahmad Wijaya', 'Teknik Komputer');

-- Tampilkan data untuk verifikasi
SELECT * FROM mahasiswa;