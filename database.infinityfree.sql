-- ============================================================
-- PantauExp — versi SQL untuk InfinityFree
-- Impor file INI (bukan database.sql) lewat phpMyAdmin.
--
-- Bedanya dengan database.sql:
--   * Tidak ada CREATE DATABASE / USE, karena user InfinityFree
--     tidak punya izin membuat database dari phpMyAdmin.
--   * Database harus dibuat dulu di Control Panel > MySQL Databases,
--     lalu file ini diimpor ke database tersebut.
--
-- Cara impor:
--   1. Buka phpMyAdmin, pilih database if0_xxxxxxx_pantauexp di kiri.
--   2. Tab Import > Choose File > pilih file ini > Go.
-- ============================================================

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100) NOT NULL,
    brand       VARCHAR(100) DEFAULT NULL,
    category    ENUM('Makanan', 'Minuman', 'Obat-obatan', 'Kosmetik', 'Kebutuhan Rumah Tangga') NOT NULL,
    quantity     INT UNSIGNED NOT NULL DEFAULT 1,
    purchase_date DATE DEFAULT NULL,
    expiry_date  DATE NOT NULL,
    notes        VARCHAR(500) DEFAULT NULL,
    outcome      ENUM('used', 'wasted') DEFAULT NULL,
    outcome_date DATE DEFAULT NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_expiry_date (expiry_date),
    KEY idx_category (category),
    KEY idx_name (name),
    KEY idx_outcome (outcome),
    KEY idx_outcome_date (outcome_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Data demo (tanggal relatif terhadap hari impor)
-- ============================================================

INSERT INTO products (name, brand, category, quantity, purchase_date, expiry_date, notes) VALUES
-- Aman (sisa umur di atas 50%)
('Susu UHT Cokelat 1L', 'Ultra Milk', 'Minuman', 6, DATE_SUB(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 120 DAY), 'Simpan di suhu ruang, hindari sinar matahari langsung.'),
('Beras Pandan Wangi 5kg', 'Beras Maknyus', 'Makanan', 2, DATE_SUB(CURDATE(), INTERVAL 155 DAY), DATE_ADD(CURDATE(), INTERVAL 210 DAY), 'Simpan di wadah tertutup agar tidak berkutu.'),
('Sabun Cuci Piring 800ml', 'Sunlight', 'Kebutuhan Rumah Tangga', 3, DATE_SUB(CURDATE(), INTERVAL 240 DAY), DATE_ADD(CURDATE(), INTERVAL 300 DAY), 'Stok cadangan di lemari bawah wastafel.'),

-- Kritis (sisa umur di bawah 20%)
('Vitamin C 1000mg', 'Blackmores', 'Obat-obatan', 1, DATE_SUB(CURDATE(), INTERVAL 337 DAY), DATE_ADD(CURDATE(), INTERVAL 28 DAY), 'Diminum setelah makan pagi.'),
('Paracetamol 500mg', 'Sanmol', 'Obat-obatan', 2, DATE_SUB(CURDATE(), INTERVAL 200 DAY), DATE_ADD(CURDATE(), INTERVAL 28 DAY), 'Simpan di kotak obat ruang tamu.'),

-- Waspada (sisa umur 20 - 50%)
('Yogurt Stroberi 200ml', 'Cimory', 'Makanan', 4, DATE_SUB(CURDATE(), INTERVAL 9 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'Wajib disimpan di kulkas.'),
('Susu Kedelai 250ml', 'Soyjoy', 'Minuman', 5, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Cek segel sebelum dikonsumsi.'),
('Sunscreen SPF 50 PA++++', 'Wardah', 'Kosmetik', 1, DATE_SUB(CURDATE(), INTERVAL 69 DAY), DATE_ADD(CURDATE(), INTERVAL 21 DAY), 'Pakai 15 menit sebelum keluar rumah.'),

-- Kritis, kedaluwarsa hari ini (sisa umur 0%)
('Roti Tawar Gandum', 'Sari Roti', 'Makanan', 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), CURDATE(), 'Habiskan hari ini atau simpan di freezer.'),
('Pembersih Lantai Lavender', 'Soffell', 'Kebutuhan Rumah Tangga', 1, DATE_SUB(CURDATE(), INTERVAL 100 DAY), CURDATE(), 'Sisa setengah botol.'),

-- Kedaluwarsa (sudah lewat)
('Selai Kacang 340g', 'Skippy', 'Makanan', 1, DATE_SUB(CURDATE(), INTERVAL 312 DAY), DATE_SUB(CURDATE(), INTERVAL 12 DAY), 'Sudah dibuka bulan lalu, segera buang.'),
('Masker Wajah Aloe Vera', 'Garnier', 'Kosmetik', 2, DATE_SUB(CURDATE(), INTERVAL 440 DAY), DATE_SUB(CURDATE(), INTERVAL 40 DAY), 'Jangan dipakai jika tekstur berubah.'),
('Minuman Isotonik 500ml', 'Pocari Sweat', 'Minuman', 3, DATE_SUB(CURDATE(), INTERVAL 183 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Temuan di rak belakang.');
