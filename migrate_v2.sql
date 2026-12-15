-- ============================================================
-- PantauExp — migrasi database v1 ke v2
-- Jalankan SEKALI pada database yang sudah berisi data v1.
-- Untuk database baru, cukup impor database.sql (sudah versi v2).
--
-- Isi migrasi:
--   * purchase_date  : tanggal beli, untuk hitung persentase sisa umur
--   * outcome        : hasil akhir ('used' = habis dipakai,
--                      'wasted' = terbuang), NULL = belum ditandai
--   * outcome_date   : tanggal barang ditandai selesai
-- ============================================================

ALTER TABLE products
    ADD COLUMN purchase_date DATE DEFAULT NULL AFTER expiry_date,
    ADD COLUMN outcome ENUM('used', 'wasted') DEFAULT NULL AFTER notes,
    ADD COLUMN outcome_date DATE DEFAULT NULL AFTER outcome,
    ADD KEY idx_outcome (outcome),
    ADD KEY idx_outcome_date (outcome_date);

-- Catatan:
--   * Produk lama belum punya tanggal beli (purchase_date = NULL).
--     Status produk lama sementara dihitung dengan aturan jumlah hari:
--     0 hari = Kritis, 1-30 hari = Waspada, lebih dari 30 hari = Aman.
--     Isi tanggal beli lewat menu Edit agar status persentase aktif.
--   * Kolom outcome dan outcome_date otomatis NULL untuk semua produk lama,
--     jadi semua produk lama tetap tampil di daftar utama.
