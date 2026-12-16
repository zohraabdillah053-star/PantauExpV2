# Lampiran Sesi Chat LLM · UTS Implementasi & Pengujian Perangkat Lunak

- **Nama:** Mulyati Zohra Abdillah
- **NIM:** 531424084
- **Kelas:** D (Sistem Informasi)
- **Fokus Sesi Ini:** Pengerjaan UTS — Pengujian *Black-Box Testing* (Analisis Nilai Batas) dan Penyusunan Laporan
- **Sesi Pengembangan Aplikasi (V1 ke V2):** Tercatat pada berkas terpisah `freebuff-chat-2026-12-11T18-11-13.945Z.md` di root repositori
- **Aplikasi:** PantauExp V2 (`https://github.com/zohraabdillah053-star/PantauExpV2`)
- **Tanggal Sesi:** 16–17 Desember 2026 (WITA)
- **Catatan Keamanan:** Seluruh kata sandi, kredensial basis data lokal, akun terhubung, dan token akses telah disamarkan (`[DISAMARKAN]`) sesuai ketentuan UTS.

---

## Ringkasan Alur Interaksi Sesi Chat

### 1. Permintaan Awal Mahasiswa dan Rujukan Panduan UTS

> halo bantu saya mengerjakan tugas uts mata kuliah IMPLEMENTASI & PENGUJIAN PERANGKAT LUNAK ini. panduan uts dari dosen anda bisa anda baca di `Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` dan `lampiranuts.png`. serta buatkan di google docs langsung aja buat file baru di google docs. gaya format seperti laporan sebelumnya. ini repo juga `https://github.com/zohraabdillah053-star/PantauExpV2`.

**Tindakan Asisten:**
- Membaca panduan lengkap `Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` beserta gambar instruksi resmi UTS (`lampiranuts.png`) dengan tenggat pengumpulan 17 Desember 2026 pukul 23.59.
- Meninjau dokumen laporan UTS sebelumnya di Google Docs (`LAPORAN UTS IPPL - Black-Box Testing ...`) untuk mengekstrak gaya tata letak resmi: ukuran kertas A4 (`595,28 x 841,89 pt`), margin `54/54/64/64 pt`, huruf *Times New Roman*, halaman sampul rata tengah lengkap dengan logo Universitas Negeri Gorontalo, tabel berheader biru lembut (`#DBEAFE`), dan empat bagian wajib UTS plus Lampiran.
- Memeriksa kode sumber PantauExp V2 (`README.md`, `database.sql`, `config/config.php`, `includes/functions.php`, `includes/product_form.php`, `product_create.php`, `product_show.php`, `products.php`, dan `insights.php`) serta memverifikasi identitas mahasiswa pada `docs/dokumentasi-v2.html` (`Mulyati Zohra Abdillah`, NIM `531424084`, Kelas `D`).

---

### 2. Pemilihan Fitur, Aturan Batas, dan Perancangan Kasus Uji (*Oracle*)

**Analisis dan Desain Kasus Uji (Asisten):**
- Mengidentifikasi aturan yang memiliki nilai batas eksplisit pada antarmuka PantauExp V2 di halaman Tambah Produk (`/product_create.php`) bagian **Umur Simpan**:
  > *"Status dihitung dari persentase sisa umur simpan: di bawah 20% kritis, 20-50% waspada, di atas 50% aman."*
- Menetapkan aturan acuan **`STS-01`** dan memilih titik batas peralihan status **Waspada ke Aman sebesar 50%** (`BATAS_AMAN = 50%`).
- Menjaga seluruh isian lain tetap valid dan identik (`Merek: Ultra Milk`, `Kategori: Minuman`, `Jumlah: 2`, `Tanggal Beli: 2026-11-26`, `Catatan: Uji batas 50 persen BVA`) dengan tanggal sistem pengujian `16 Desember 2026` (WITA), sehingga total selisih beli ke tanggal uji tepat 20 hari dan kondisi tepat 50% jatuh pada `5 Januari 2027` (sisa 20 dari 40 hari).
- Menetapkan tiga kasus uji Analisis Nilai Batas (*Boundary Value Analysis*) beserta hasil yang diharapkan (*oracle*) sebelum pengujian dijalankan:
  1. **BB-01 (`49%`, di bawah batas — Tanggal Kedaluwarsa `2027-01-04`):** sisa 19 dari 39 hari (`48,72%`, tampil `49%`). Diharapkan tersimpan sukses dengan lencana kuning **Waspada**, sisa waktu `19 hari lagi · 49%`, dan umur simpan `39 hari · sisa 49%`.
  2. **BB-02 (`50%`, tepat pada batas — Tanggal Kedaluwarsa `2027-01-05`):** sisa 20 dari 40 hari (`50,00%`, tampil `50%`). Diharapkan tersimpan sukses dengan lencana kuning **Waspada** (rentang `20-50%` inklusif), sisa waktu `20 hari lagi · 50%`, dan umur simpan `40 hari · sisa 50%`.
  3. **BB-03 (`51%`, di atas batas — Tanggal Kedaluwarsa `2027-01-06`):** sisa 21 dari 41 hari (`51,22%`, tampil `51%`). Diharapkan tersimpan sukses dengan lencana pink **Aman**, sisa waktu `21 hari lagi · 51%`, dan umur simpan `41 hari · sisa 51%`.

---

### 3. Persiapan Lingkungan Uji Lokal dan Eksekusi Melalui Antarmuka Web

**Persiapan Lingkungan Uji:**
- Mengimpor skema dan data demo resmi `database.sql` ke MySQL lokal (`database=pantauexp`, `user=[DISAMARKAN]`, `password=[DISAMARKAN]`), menghasilkan 13 produk demo awal.
- Menjalankan server pengembangan lokal PHP 8.5.10 pada `http://127.0.0.1:8088` dengan zona waktu aktif `Asia/Makassar (WITA)`.

**Eksekusi Kasus Uji di Browser (Chromium):**
- Membuka `http://127.0.0.1:8088/product_create.php` dan memverifikasi bahwa teks aturan batas umur simpan tampil di antarmuka formulir.
- Mengisi dan mengirimkan formulir secara berurutan untuk **BB-01** (`Susu UHT Uji BVA 49`), **BB-02** (`Susu UHT Uji BVA 50`), dan **BB-03** (`Susu UHT Uji BVA 51`):
  - **BB-01 (ID `14`):** Muncul notifikasi `Produk "Susu UHT Uji BVA 49" berhasil ditambahkan.`, detail menampilkan lencana kuning **Waspada**, sisa waktu `19 hari lagi · 49%`, umur simpan `39 hari · sisa 49%` → **Lulus**.
  - **BB-02 (ID `15`):** Muncul notifikasi `Produk "Susu UHT Uji BVA 50" berhasil ditambahkan.`, detail menampilkan lencana kuning **Waspada**, sisa waktu `20 hari lagi · 50%`, umur simpan `40 hari · sisa 50%` → **Lulus**.
  - **BB-03 (ID `16`):** Muncul notifikasi `Produk "Susu UHT Uji BVA 51" berhasil ditambahkan.`, detail menampilkan lencana pink **Aman**, sisa waktu `21 hari lagi · 51%`, umur simpan `41 hari · sisa 51%` → **Lulus**.
- Membuka halaman Daftar Produk terfilter (`http://127.0.0.1:8088/products.php?q=Uji+BVA`) untuk memverifikasi ketiga produk tampil berurutan dengan status yang konsisten (`Waspada` 49%, `Waspada` 50%, dan `Aman` 51%).
- Mengambil 5 tangkapan layar resolusi penuh (`1280x960` / `1280x940` / `1280x820`) sebagai bukti eksekusi nyata dan menghentikan server lokal setelah pengujian selesai.

---

### 4. Penyusunan Laporan UTS di Google Docs dan Pembaruan Lampiran

**Tindakan Asisten:**
- Membuat dokumen Google Docs baru berjudul `LAPORAN UTS IPPL - Black-Box Testing PantauExp V2 - Mulyati Zohra Abdillah (531424084)` (akun Google `[DISAMARKAN]`).
- Mengisi sampul berlogo resmi Universitas Negeri Gorontalo, bagian `1. Identitas dan Aplikasi`, `2. Fitur dan Aturan Batas`, `3. Tabel Kasus Uji`, `4. Bukti dan Kesimpulan` beserta 5 gambar bukti eksekusi, dan `Lampiran: Sesi Chat Penggunaan LLM`.
- Menjalankan ekspor PDF (10 halaman A4) dan memeriksa tampilan visual tiap halaman, keseragaman font *Times New Roman*, keutuhan tabel, serta kebersihan prosa bahasa Indonesia.
