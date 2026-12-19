# PantauExp — Sistem Pemantauan Kedaluwarsa Produk

> **Versi 2 (UTS & UAS).** Repo ini adalah lanjutan tugas PantauExp versi 1. Versi 2 disusun untuk **Ujian Tengah Semester (UTS)** (menambah status berbasis persentase sisa umur simpan, tombol **Habis Dipakai / Terbuang**, halaman **Kebiasaan Belanja**, **ekspor CSV**, **versi cetak**, serta pengujian **Black-Box Testing (*Boundary Value Analysis*)**), lalu dilanjutkan untuk **Ujian Akhir Semester (UAS)** dengan pengujian **White-Box Testing (*Basis Path Testing*)** otomatis pada fungsi inti `product_status()`. Repo v1: <https://github.com/zohraabdillah053-star/PantauExp>.

Aplikasi web untuk mencatat dan memantau tanggal kedaluwarsa produk sehari-hari: makanan, minuman, obat-obatan, kosmetik, dan kebutuhan rumah tangga. Status setiap produk dihitung otomatis setiap hari, sehingga Anda tahu produk mana yang masih aman, hampir kedaluwarsa, atau sudah lewat.

Dibangun dengan **PHP Native 8+**, **MySQL**, **PDO (prepared statements)**, **Tailwind CSS**, dan **Lucide Icons**. Tidak memerlukan login — aplikasi langsung bisa dipakai.

> **Demo live:** <https://pantauexp.infinityfreeapp.com> — langsung bisa dicoba tanpa login. Untuk mencoba di komputer sendiri, ikuti bagian [Cara Menjalankan Aplikasi](#cara-menjalankan-aplikasi).

> **Dokumentasi PDF:** [`PantauExp-v2-Dokumentasi.pdf`](PantauExp-v2-Dokumentasi.pdf) — A4, 21 halaman, berisi fitur, struktur database, cara menjalankan, panduan deploy, dan cara kerja. Sumber HTML-nya ada di [`docs/dokumentasi-v2.html`](docs/dokumentasi-v2.html).

> **Pengujian UTS & UAS:**
> - **UTS — Black-Box Testing (BVA):** 3 kasus uji batas `49% / 50% / 51%` pada batas **Waspada → Aman (`50%`)**, seluruhnya lulus (`3/3`). Lihat [Pengujian Black-Box (UTS — Boundary Value Analysis)](#pengujian-black-box-uts--boundary-value-analysis) dan [`sesi-chat-uts-bva.md`](sesi-chat-uts-bva.md).
> - **UAS — White-Box Testing (*Basis Path Testing*):** pengujian `product_status()` (`V(G) = 7`, 7 jalur basis + 3 kasus batas, 100% cakupan sisi & cabang) lewat [`tests/white_box_product_status.php`](tests/white_box_product_status.php). Lihat [Pengujian White-Box (UAS — Basis Path Testing)](#pengujian-white-box-uas--basis-path-testing) dan [`sesi-chat-uas-pengujian-white-box.md`](sesi-chat-uas-pengujian-white-box.md).

---

## Tampilan Aplikasi

Berkas gambar ada di folder `capture/`. Gambar versi 1 memakai awalan `v1-`, gambar versi 2 memakai awalan `v2-`.

### Versi 1

Tampilan sebelum pembaruan: status memakai aturan jumlah hari, belum ada persentase sisa umur.

**1. Dashboard** — kartu Total, Aman, Segera Kedaluwarsa, dan Kedaluwarsa.

![Dashboard PantauExp versi 1](capture/v1-dashboard.png)

**2. Daftar Produk** — tabel tanpa tombol hasil akhir dan tanpa ekspor.

![Daftar Produk PantauExp versi 1](capture/v1-daftar-produk.png)

**3. Tambah Produk** — belum ada isian tanggal beli.

![Formulir Tambah Produk PantauExp versi 1](capture/v1-tambah-produk.png)

### Versi 2

Tampilan versi 2, sama dengan [demo live](https://pantauexp.infinityfreeapp.com).

**1. Dashboard** — kartu total produk aktif, aman, waspada, kritis, dan kedaluwarsa, plus daftar "Perlu Perhatian".

![Dashboard PantauExp versi 2: statistik aman, waspada, kritis, kedaluwarsa](capture/v2-dashboard.png)

**2. Daftar Produk** — pencarian, filter, tombol Unduh CSV dan Cetak, tombol Habis Dipakai / Terbuang, serta kolom persentase sisa umur.

![Daftar Produk PantauExp versi 2](capture/v2-daftar-produk.png)

**3. Tambah Produk** — formulir input dengan tanggal beli, validasi, dan penghitung catatan.

![Formulir Tambah Produk PantauExp versi 2](capture/v2-tambah-produk.png)

**4. Kebiasaan Belanja** — perbandingan barang habis terpakai dan terbuang bulan ini, plus tiga barang paling sering terbuang.

![Halaman Kebiasaan Belanja PantauExp versi 2](capture/v2-kebiasaan.png)

---

## Fitur

- **Status berbasis persentase sisa umur** — setiap produk menyimpan tanggal beli. Sistem menghitung total umur simpan (tanggal beli sampai kedaluwarsa), sisa umur (hari ini sampai kedaluwarsa), lalu persentasenya. Status: **Kedaluwarsa** (sudah lewat), **Kritis** (di bawah 20%), **Waspada** (20–50%), **Aman** (di atas 50%).
- **Dashboard statistik** — total produk, produk aman, waspada, kritis, dan kedaluwarsa, lengkap dengan ringkasan distribusi status dan daftar "Perlu Perhatian".
- **Tombol "Habis Dipakai" / "Terbuang"** — setiap produk aktif punya dua tombol untuk menandai hasil akhirnya. Tanggal selesai dicatat otomatis. Produk yang sudah ditandai tidak tampil di daftar utama.
- **Ringkasan Kebiasaan Belanja** (`insights.php`) — perbandingan persen habis terpakai vs terbuang bulan ini, dan tiga barang paling sering terbuang beserta saran singkat (saran muncul bila barang terbuang minimal 2 kali).
- **Ekspor CSV & versi cetak** — tombol "Unduh CSV" di Daftar Produk (mengikuti filter yang aktif) dan di halaman Kebiasaan, plus tombol "Cetak" yang menyembunyikan menu dan tombol saat dicetak. Berkas CSV memakai UTF-8 + BOM agar rapi dibuka di Excel.
- **CRUD produk lengkap** — tambah, lihat detail, edit, dan hapus produk.
- **Pemantauan otomatis** — status dihitung ulang setiap halaman dibuka (zona Asia/Makassar), tanpa perlu memperbarui data secara manual.
- **Pencarian & filter** — cari berdasarkan nama/merek, filter kategori, filter status, dan urutkan data.
- **Data demo** — 13 produk contoh yang mencakup keempat status.
- **UI responsif** — sidebar, kartu statistik, tabel produk, dan formulir yang nyaman di desktop maupun ponsel.

### Aturan status

Persentase sisa umur = sisa umur (hari ini → kedaluwarsa) ÷ total umur simpan (tanggal beli → kedaluwarsa) × 100%.

| Status | Kondisi | Label |
|---|---|---|
| **Aman** | Sisa umur di atas 50% | Pink |
| **Waspada** | Sisa umur 20–50% | Kuning |
| **Kritis** | Sisa umur di bawah 20% (termasuk yang kedaluwarsa hari ini) | Oranye |
| **Kedaluwarsa** | Tanggal sudah terlewati | Merah |

Contoh: susu yang tersisa 4 hari dari umur simpan 10 hari (40%) berstatus **Waspada**. Mi instan yang tersisa 4 hari dari umur simpan hampir setahun (1%) berstatus **Kritis**.

> Catatan: produk lama yang belum punya tanggal beli memakai aturan jumlah hari sementara: 0 hari = Kritis, 1–30 hari = Waspada, lebih dari 30 hari = Aman. Isi tanggal beli lewat menu Edit agar status persentase aktif.

---

## Struktur proyek

```
PantauExp/
├── index.php              # Dashboard statistik
├── products.php           # Daftar produk + pencarian & filter
├── product_create.php     # Formulir tambah produk
├── product_show.php       # Detail produk
├── product_edit.php       # Formulir edit produk
├── product_delete.php     # Handler hapus (POST + CSRF)
├── product_outcome.php    # Handler tombol Habis Dipakai / Terbuang (POST + CSRF)
├── insights.php           # Ringkasan kebiasaan belanja
├── export.php             # Ekspor CSV: daftar produk (dengan filter) dan kebiasaan
├── database.sql           # Skema database v2 + data demo
├── migrate_v2.sql         # Migrasi database v1 -> v2
├── start.bat              # Jalankan server lokal + akses LAN
├── allow_firewall.bat     # Buka port 8000 di firewall Windows
├── config/
│   ├── config.php         # Konfigurasi DB, zona waktu, batas status
│   ├── config.local.example.php  # Contoh konfigurasi lokal/hosting
│   ├── config.local.php   # (opsional, tidak ikut git) kredensial hosting
│   ├── .htaccess          # Blokir akses langsung ke folder config
│   └── database.php       # Koneksi PDO
├── includes/
│   ├── functions.php      # Helper: status, validasi, query, CSRF, flash
│   ├── header.php         # Layout header + sidebar
│   ├── footer.php         # Layout footer
│   ├── product_form.php   # Partial formulir produk (tambah/edit)
│   └── .htaccess          # Blokir akses langsung ke folder includes
├── capture/
│   ├── v1-dashboard.png      # Screenshot versi 1
│   ├── v1-daftar-produk.png  # Screenshot versi 1
│   ├── v1-tambah-produk.png  # Screenshot versi 1
│   ├── v2-dashboard.png      # Screenshot versi 2
│   ├── v2-daftar-produk.png  # Screenshot versi 2
│   ├── v2-tambah-produk.png  # Screenshot versi 2
│   └── v2-kebiasaan.png      # Screenshot halaman kebiasaan belanja
├── docs/
│   ├── dokumentasi.html      # Sumber dokumentasi versi 1
│   └── dokumentasi-v2.html   # Sumber dokumentasi versi 2 (dasar PDF)
├── tests/
│   └── white_box_product_status.php  # Suite pengujian White-Box (Basis Path Testing) UAS
├── sesichatv2/
│   ├── sesi-chat-uts-bva.md          # Arsip log sesi chat UTS (Black-Box BVA)
│   └── freebuff-chat-2026-12-15T17-40-02.247Z.md
├── sesichatuas/
│   └── sesi-chat-uas-pengujian-white-box.md  # Arsip log sesi chat UAS (White-Box)
├── sesi-chat-uts-bva.md                  # Log sesi chat UTS (Black-Box BVA)
├── sesi-chat-uas-pengujian-white-box.md  # Log sesi chat UAS (White-Box Basis Path)
├── PantauExp-v2-Dokumentasi.pdf  # Dokumentasi v2 siap cetak
└── assets/
    ├── css/app.css        # Gaya tambahan
    ├── js/app.js          # Interaksi UI (sidebar, konfirmasi hapus, dll.)
    └── vendor/
        ├── tailwind.min.js  # Tailwind CSS (lokal, tanpa internet)
        └── lucide.min.js    # Lucide Icons (lokal, tanpa internet)
```

---

## Struktur database

Database: `pantauexp` — tabel `products`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | Primary key |
| `name` | `VARCHAR(100) NOT NULL` | Nama produk |
| `brand` | `VARCHAR(100) NULL` | Merek (opsional) |
| `category` | `ENUM(...) NOT NULL` | Makanan, Minuman, Obat-obatan, Kosmetik, Kebutuhan Rumah Tangga |
| `quantity` | `INT UNSIGNED NOT NULL DEFAULT 1` | Jumlah unit |
| `purchase_date` | `DATE NULL` | Tanggal beli (dasar persentase sisa umur) |
| `expiry_date` | `DATE NOT NULL` | Tanggal kedaluwarsa |
| `notes` | `VARCHAR(500) NULL` | Catatan (opsional) |
| `outcome` | `ENUM('used','wasted') NULL` | Hasil akhir: `used` = habis dipakai, `wasted` = terbuang, `NULL` = belum ditandai |
| `outcome_date` | `DATE NULL` | Tanggal barang ditandai selesai |
| `created_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP` | Waktu dibuat |
| `updated_at` | `DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE` | Waktu diperbarui |

Indeks: `idx_expiry_date`, `idx_category`, `idx_name`, `idx_outcome`, `idx_outcome_date`.

---

## Konfigurasi MySQL

Pengaturan ada di `config/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'pantauexp');
define('DB_USER', 'root');
define('DB_PASS', '');       // isi password MySQL Anda jika ada
```

Nilai ini juga dapat diatur lewat environment variable (berguna untuk Laragon/XAMPP dengan password berbeda):

| Variabel | Default |
|---|---|
| `PANTAUEXP_DB_HOST` | `127.0.0.1` |
| `PANTAUEXP_DB_PORT` | `3306` |
| `PANTAUEXP_DB_NAME` | `pantauexp` |
| `PANTAUEXP_DB_USER` | `root` |
| `PANTAUEXP_DB_PASS` | *(kosong)* |

Zona waktu aplikasi diatur ke **Asia/Makassar (WITA)** di `config/config.php`.

---

## Cara Menjalankan Aplikasi

### Ringkasan cepat (3 langkah)

| Langkah | Yang dilakukan | Hasil |
|---|---|---|
| 1 | Impor `database.sql` | Database `pantauexp`, tabel `products`, dan 13 produk demo |
| 2 | Jalankan `start.bat` (Windows) atau `php -S 0.0.0.0:8000` | Server lokal aktif di port 8000 |
| 3 | Buka <http://127.0.0.1:8000> | Dashboard siap dipakai, tanpa login |

**Prasyarat:** PHP 8.0+ dengan ekstensi `pdo_mysql`, MySQL 8 (atau MariaDB 10.4+), dan browser modern. Tidak ada langkah `composer install` maupun `npm install` — Tailwind dan Lucide sudah disimpan di `assets/vendor/` sehingga UI tetap rapi tanpa internet (font Inter dimuat dari Google Fonts dan otomatis diganti font sistem bila offline).

### 1. Siapkan database

Pastikan server MySQL berjalan (di Laragon: klik **Start All**), lalu impor `database.sql`:

```bash
mysql -u root -p < database.sql
```

Jika `mysql` juga tidak dikenali di PowerShell, gunakan path lengkap Laragon:

```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root < database.sql
```

Atau buka **Laragon → MySQL → Terminal** dan jalankan perintah impor di sana.

Perintah ini membuat database `pantauexp`, tabel `products`, dan mengisi 13 produk demo. Tanggal demo dibuat relatif terhadap hari impor sehingga keempat status langsung terlihat.

> **Reset data demo:** jalankan ulang perintah impor di atas. Skrip akan menghapus tabel lalu membuatnya kembali.

> **Sudah punya data v1?** Jangan impor ulang `database.sql` (itu menghapus data). Jalankan `migrate_v2.sql` sekali saja: lewat phpMyAdmin (tab Import) atau `mysql -u root -p pantauexp < migrate_v2.sql`. Kolom baru (`purchase_date`, `outcome`, `outcome_date`) ditambahkan tanpa menghapus data.

### 2. Jalankan aplikasi

**Opsi A — Windows (paling mudah):**

Klik dua kali **`start.bat`** di folder project. Skrip akan mencari PHP dari Laragon/XAMPP secara otomatis, mendeteksi IP LAN, menyalakan server di jendela terpisah, menunggu sampai siap, lalu membuka <http://127.0.0.1:8000> di browser. Alamat untuk device lain juga ditampilkan di jendela skrip.

**Opsi B — Terminal, jika `php` ada di PATH:**

```bash
cd PantauExp
php -S 0.0.0.0:8000
```

Buka **<http://127.0.0.1:8000>**. Gunakan `127.0.0.1`, bukan `localhost`, agar tidak tertukar antara IPv4 dan IPv6. Bind ke `0.0.0.0` (bukan `127.0.0.1`) agar aplikasi bisa diakses dari device lain di jaringan yang sama.

Jika muncul pesan *`php : The term 'php' is not recognized`*, artinya PHP belum masuk PATH. Gunakan `start.bat`, atau panggil PHP dengan path lengkap, misalnya di Laragon:

```powershell
& "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe" -S 0.0.0.0:8000
```

Cara permanen (sekali saja): tambahkan folder PHP ke **Environment Variables → Path** (User), lalu buka terminal baru.

**Opsi C — Laragon / XAMPP (via Apache):**

Letakkan folder `PantauExp` di direktori web (`laragon/www` atau `htdocs`), lalu buka `http://localhost/PantauExp/`. Agar bisa diakses device lain, jalankan Apache dengan **Listen** `0.0.0.0:80` dan pastikan firewall mengizinkan port 80 (Laragon: menu **Preferences → Apache → Allow access from LAN**, atau klik kanan tray → **www → Allow LAN**).

### 3. Akses dari device lain (jaringan yang sama)

1. Pastikan komputer server dan device lain (HP/laptop) terhubung ke **jaringan/Wi-Fi yang sama**.
2. Jalankan `start.bat`. Jendela skrip menampilkan dua alamat, contoh:
   ```
   Lokal     : http://127.0.0.1:8000
   Jaringan  : http://192.168.1.130:8000
   ```
3. Buka alamat **Jaringan** tersebut di browser device lain, misalnya `http://192.168.1.130:8000`.
4. Jika belum bisa dibuka, kemungkinan **firewall Windows** memblokir port 8000. Saat pertama menjalankan `start.bat`, jawab **Y** pada pertanyaan "Buka firewall sekarang?" lalu klik **Yes** pada dialog UAC. Bisa juga jalankan `allow_firewall.bat` secara manual (klik kanan → **Run as administrator**), atau buka port dengan perintah:
   ```powershell
   netsh advfirewall firewall add rule name="PantauExp PHP Server (TCP 8000)" dir=in action=allow protocol=TCP localport=8000
   ```

Catatan:

- IP LAN bisa berubah jika komputer memakai DHCP. Cek ulang alamat di jendela `start.bat` atau dengan `ipconfig`.
- Jika port 8000 sudah dipakai server lama, tutup jendela **"PantauExp Server"** terlebih dahulu lalu jalankan `start.bat` lagi supaya server mendengarkan di semua interface.
- Sebagian jaringan publik/kantor mengaktifkan **client isolation** sehingga antar-device tidak bisa saling terhubung. Gunakan hotspot/Wi-Fi rumah untuk pengujian.
- Hanya perangkat di jaringan yang sama yang bisa mengakses. Jangan membuka port ini langsung ke internet tanpa proteksi, karena aplikasi tidak memiliki login.

### 4. Mulai menggunakan

- Buka **Dashboard** untuk melihat ringkasan.
- Klik **Tambah Produk** untuk mencatat produk baru.
- Gunakan **Produk** untuk mencari, memfilter, melihat detail, mengedit, menghapus, atau menandai barang **Habis Dipakai / Terbuang**.
- Buka **Kebiasaan** untuk melihat ringkasan kebiasaan belanja dari barang yang sudah ditandai selesai.

---

## Pengujian Black-Box (UTS — Boundary Value Analysis)

Pada tahap **Ujian Tengah Semester (UTS)** mata kuliah *Implementasi & Pengujian Perangkat Lunak*, aplikasi PantauExp v2 diuji secara fungsional melalui antarmuka web menggunakan teknik **Black-Box Testing (*Boundary Value Analysis* / Analisis Nilai Batas)**.

### 1. Fitur & aturan batas yang diuji

- **Fitur uji:** Formulir **Tambah Produk** (`product_create.php`) bagian **Umur Simpan**, beserta verifikasi tampilan pada **Detail Produk** (`product_show.php`) dan **Daftar Produk** (`products.php`).
- **Aturan acuan (`STS-01`):** *"Status dihitung dari persentase sisa umur simpan: di bawah 20% kritis, 20–50% waspada, di atas 50% aman."*
- **Titik batas uji:** peralihan status **Waspada ke Aman sebesar `50%`** (`BATAS_AMAN = 50%`).
- **Kondisi terkendali:** seluruh isian lain dijaga identik (`Merek: Ultra Milk`, `Kategori: Minuman`, `Jumlah: 2`, `Tanggal Beli: 2026-11-26`, `Catatan: Uji batas 50 persen BVA`) dengan tanggal uji sistem `16 Desember 2026` (WITA), sehingga tepat `50%` jatuh pada tanggal kedaluwarsa `2027-01-05` (sisa `20` dari `40` hari).

### 2. Ringkasan 3 kasus uji analisis nilai batas (BVA)

| Kode | Posisi Batas | Nama Produk | Tanggal Kedaluwarsa | Sisa / Total Umur | Persentase (Tampil) | Hasil Diharapkan & Aktual | Status |
|---|---|---|---|---|---|---|---|
| `BB-01` | Di bawah batas (`−1%`) | `Susu UHT Uji BVA 49` | `2027-01-04` | `19 / 39` hari | `48,72%` (`49%`) | Tersimpan (ID `14`), lencana kuning **Waspada**, `19 hari lagi · 49%` | **Lulus** |
| `BB-02` | Tepat pada batas (`50%`) | `Susu UHT Uji BVA 50` | `2027-01-05` | `20 / 40` hari | `50,00%` (`50%`) | Tersimpan (ID `15`), lencana kuning **Waspada** (`20–50%` inklusif), `20 hari lagi · 50%` | **Lulus** |
| `BB-03` | Di atas batas (`+1%`) | `Susu UHT Uji BVA 51` | `2027-01-06` | `21 / 41` hari | `51,22%` (`51%`) | Tersimpan (ID `16`), lencana pink **Aman**, `21 hari lagi · 51%` | **Lulus** |

### 3. Hasil verifikasi & berkas terkait

- **Hasil eksekusi:** `3 / 3` kasus uji **LULUS** (`0` gagal / `0` cacat fungsional) melalui browser pada server lokal (PHP 8.5.10 + MySQL lokal berbekal 13 data demo `database.sql`).
- **Konsistensi antarmuka:** ketiga produk tersimpan ke tabel `products` dan tampil berurutan dengan status yang konsisten pada halaman Detail Produk maupun pencarian Daftar Produk (`products.php?q=Uji+BVA`).
- **Log sesi chat UTS:** [`sesi-chat-uts-bva.md`](sesi-chat-uts-bva.md) (arsip di [`sesichatv2/sesi-chat-uts-bva.md`](sesichatv2/sesi-chat-uts-bva.md)).

---

## Pengujian White-Box (UAS — Basis Path Testing)

Pada tahap **Ujian Akhir Semester (UAS)** mata kuliah *Implementasi & Pengujian Perangkat Lunak*, aplikasi PantauExp v2 diuji secara struktural menggunakan teknik **White-Box Testing (*Basis Path Testing*)** terhadap fungsi inti klasifikasi status produk.

### 1. Target pengujian & kompleksitas siklomatik

- **Fungsi uji:** `product_status(string $expiryDate, ?string $purchaseDate = null): string` pada [`includes/functions.php`](includes/functions.php) (baris 164–188), bersama konstanta fallback `SOON_DAYS = 30` pada [`config/config.php`](config/config.php) (baris 39).
- **Control Flow Graph (CFG):** `N = 17` simpul (`1 · Masuk` hingga `17 · Keluar`), `E = 22` sisi berarah (`e1`–`e22`), dan `P = 6` simpul keputusan biner (`D1`–`D6`, termasuk operator ternary pada baris 178).
- **Kompleksitas Siklomatik (`V(G)`):** terverifikasi konsisten melalui tiga metode:
  - Rumus sisi–simpul: `V(G) = E − N + 2 = 22 − 17 + 2 = 7`
  - Rumus simpul predikat: `V(G) = P + 1 = 6 + 1 = 7`
  - Rumus region graf planar: `V(G) = R = 6 + 1 = 7` (tanpa perpotongan sisi)
- **Kelayakan jalur:** seluruh `7` jalur basis bersifat *feasible* (`0` *infeasible path*) karena struktur fungsi berbentuk pohon keputusan *early-return* dengan partisi domain yang saling lepas.

### 2. Ringkasan 7 jalur basis & 3 kasus batas pelengkap

| Kode | Jalur CFG | Cabang Keputusan | Kondisi Masukan Utama | Output | Cakupan Sisi Kumulatif |
|---|---|---|---|---|---|
| `WB-P1` | `1→2→3→4→17` | `D1=Ya` | Tanggal kedaluwarsa lewat (`days < 0`) | `expired` | `4/22` (`18,18%`) |
| `WB-P2` | `1→2→3→5→6→7→8→17` | `D1=T, D2=Y, D3=Y` | Tanpa tanggal beli (`$pct === null`), `days === 0` | `critical` | `9/22` (`40,91%`) |
| `WB-P3` | `1→2→3→5→6→7→9→10→17` | `D1=T, D2=Y, D3=T, D4=Y` | Tanpa tanggal beli, `1 ≤ days ≤ 30` (`SOON_DAYS`) | `warning` | `12/22` (`54,55%`) |
| `WB-P4` | `1→2→3→5→6→7→9→11→17` | `D1=T, D2=Y, D3=T, D4=T` | Tanpa tanggal beli, `days > 30` | `safe` | `14/22` (`63,64%`) |
| `WB-P5` | `1→2→3→5→6→12→13→17` | `D1=T, D2=T, D5=Y` | Tanggal beli valid, sisa umur `< 20%` | `critical` | `17/22` (`77,27%`) |
| `WB-P6` | `1→2→3→5→6→12→14→15→17` | `D1=T, D2=T, D5=T, D6=Y` | Tanggal beli valid, sisa umur `20%–50%` | `warning` | `20/22` (`90,91%`) |
| `WB-P7` | `1→2→3→5→6→12→14→16→17` | `D1=T, D2=T, D5=T, D6=T` | Tanggal beli valid, sisa umur `> 50%` | `safe` | `22/22` (`100,00%`) |

Suite uji juga menyertakan **3 kasus pelengkap batas (*boundary verification*)**:
- `WB-P3b`: batas tepat `SOON_DAYS = 30` hari tanpa tanggal beli → `warning`.
- `WB-P5b`: produk kedaluwarsa tepat hari ini (`0,00%`) dengan tanggal beli valid → `critical`.
- `WB-P6b`: batas inklusif bawah tepat `20,00%` (`20 / 100` hari) → `warning`.

### 3. Cara menjalankan suite uji

Suite uji dijalankan langsung lewat PHP CLI tanpa membutuhkan koneksi MySQL (menggunakan zona waktu `Asia/Makassar` dari `config/config.php`):

```bash
php -l tests/white_box_product_status.php
php tests/white_box_product_status.php
```

**Hasil verifikasi aktual:**
- **Kasus uji:** `10 / 10` LULUS (`0` gagal), `30` asersi terverifikasi.
- **Cakupan struktural:** `22 / 22` sisi CFG (`100,00%`), `12 / 12` cabang keputusan (`100,00%`), dan `100,00%` cakupan pernyataan.
- **Temuan cacat:** `0` cacat fungsional ditemukan. Rekomendasi peningkatan preventif mencakup pemindahan ambang persentase `20` dan `50` ke konstanta di `config/config.php`, penambahan parameter opsional tanggal acuan (`$today`) pada `days_left()` dan `product_status()`, serta penanganan eksplisit untuk format tanggal tidak valid.

### 4. Berkas terkait pengujian & sesi chat

- Suite uji otomatis: [`tests/white_box_product_status.php`](tests/white_box_product_status.php)
- Log sesi chat UAS (White-Box / Basis Path Testing): [`sesi-chat-uas-pengujian-white-box.md`](sesi-chat-uas-pengujian-white-box.md) (arsip di [`sesichatuas/sesi-chat-uas-pengujian-white-box.md`](sesichatuas/sesi-chat-uas-pengujian-white-box.md))
- Log sesi chat UTS (Black-Box / BVA): [`sesi-chat-uts-bva.md`](sesi-chat-uts-bva.md) (arsip di [`sesichatv2/sesi-chat-uts-bva.md`](sesichatv2/sesi-chat-uts-bva.md))

---

## Deploy ke InfinityFree

Panduan mengunggah PantauExp v2 ke hosting gratis InfinityFree. Aplikasi membutuhkan **PHP 8.2 atau 8.3** dan **MySQL** (keduanya tersedia di paket gratis).

**Berkas yang diunggah ke `htdocs`:** semua file `.php` di root, folder `includes/`, folder `assets/`, dan folder `config/`. Jangan unggah `.git/`, `capture/`, `docs/`, `tests/`, `sesichatv2/`, `sesichatuas/`, `README.md`, file `.sql`, `.md`, `.bat`, dan file `.zip`.

**Paket siap unggah:** `pantauexp-upload.zip` di folder proyek. Isinya 22 berkas: 9 file `.php` di root, folder `assets/`, `config/`, dan `includes/` (tanpa `config/config.local.php`).

**Penting soal isi arsip:** di dalam zip, pemisah folder harus garis miring `/`, contoh `assets/css/app.css`. Arsip Windows yang memakai `\` akan dibaca server Linux sebagai nama file biasa, sehingga folder `assets/`, `config/`, dan `includes/` tidak terbentuk saat di-extract. Pakai FileZilla bila ragu: unggah folder apa adanya, jangan lewat zip.

**Langkah deploy:**

1. **Database.** Buka Control Panel > **MySQL Databases**. Buat database baru (atau pakai database v1 yang sudah ada) lalu catat: host `sqlXXX.infinityfree.com`, nama `if0_xxxxxxxx_pantauexp`, user `if0_xxxxxxxx`, dan password.
   - Database baru: buka phpMyAdmin > pilih database > tab **Import** > pilih `database.infinityfree.sql` > **Go**. File ini sudah versi v2 dan tidak berisi `CREATE DATABASE`.
   - Database v1 yang sudah berisi data: impor `migrate_v2.sql` dengan cara yang sama. Data lama tidak terhapus.
2. **Konfigurasi.** Salin `config/config.local.example.php` menjadi `config/config.local.php` di server, lalu isi empat nilai dari langkah 1. `DB_HOST` harus `sqlXXX.infinityfree.com`, bukan `127.0.0.1`. Alternatif: ubah langsung `config/config.php` di server. File `config.local.php` tidak ikut git, jadi tidak tertimpa saat unggah ulang.
3. **Unggah berkas.** Lewat **Online File Manager** (Control Panel > Files > File Manager) atau FTP (host `ftpupload.net`, port 21, user dan password akun hosting). Unggah isi paket ke folder `htdocs`, bukan subfolder.
4. **Versi PHP.** Di Control Panel > **Select PHP Version**, pilih PHP 8.2 atau 8.3. Kode memakai sintaks PHP 8 (`match`, tipe data), jadi PHP 7 tidak bisa.
5. **Uji.** Buka domain Anda, misalnya `https://pantauexp.infinityfreeapp.com`. Cek: Dashboard tampil, Tambah Produk berhasil, tombol Habis Dipakai/Terbuang bekerja, halaman Kebiasaan terisi, "Unduh CSV" mengunduh file, dan "Cetak" menjalankan cetak.

**Catatan hosting gratis:**

- Tidak perlu cron job. Status dan persentase dihitung saat halaman dibuka.
- Folder `config/` dan `includes/` punya `.htaccess` agar tidak bisa diakses langsung lewat URL. Pastikan file tersembunyi ini ikut terunggah.
- Jangan unggah file `.sql` ke `htdocs`.
- Bila muncul halaman "Koneksi database gagal", periksa nilai `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` di `config.local.php`. Halaman error sekarang menampilkan host, port, nama database, dan user yang sedang dipakai.
- **`SQLSTATE[HY000] [2002] Connection refused`** berarti `DB_HOST` masih `127.0.0.1`. Artinya `config/config.local.php` belum ada atau belum terbaca. Buat berkas itu di folder `config/` (bukan di `htdocs/`), isi dengan `define('DB_HOST', 'sqlXXX.infinityfree.com');` dan nilai lain dari Control Panel > MySQL Databases, lalu muat ulang halaman.
- Bila setelah **Extract** folder `assets/`, `config/`, atau `includes/` tidak muncul, arsip memakai pemisah `\` atau fitur extract hosting gagal membuat subfolder. Solusi: hapus file hasil extract, lalu unggah lewat **FTP (FileZilla)**. Tarik folder `assets`, `config`, `includes` dan 9 file `.php` langsung ke `htdocs`.
- Bila muncul error PHP tentang sintaks, pastikan versi PHP di panel hosting sudah 8.2 atau 8.3.

---

## Membuat Ulang Dokumentasi PDF

Ubah `docs/dokumentasi-v2.html` bila ada perubahan isi, lalu cetak ke PDF dengan Chrome:

```bash
"/c/Program Files/Google/Chrome/Application/chrome.exe" --headless=new --disable-gpu \
  --no-pdf-header-footer --virtual-time-budget=8000 \
  --print-to-pdf="$PWD/PantauExp-v2-Dokumentasi.pdf" \
  "file://$PWD/docs/dokumentasi-v2.html"
```

Gambar dokumentasi diambil dari folder `capture/`. Untuk memperbaruinya, jalankan aplikasi lokal lalu buka tiap halaman di browser dan simpan tangkapan layar.

---

## Cara Kerja Aplikasi

Aplikasi ini tidak memakai framework maupun build tool. Setiap halaman adalah skrip PHP mandiri yang dijalankan **satu kali per permintaan**: membaca input, mengambil data dari MySQL, lalu mencetak HTML lengkap. Tidak ada state di server selain session (untuk token CSRF dan pesan flash).

### 1. Siklus satu permintaan

```
Browser (GET/POST)
   │
   ├── index.php, products.php, product_create.php, product_show.php,
   │   product_edit.php, product_delete.php
   │        │
   │        ├── includes/functions.php   → helper: e(), status, validasi, query
   │        │        └── config/database.php → koneksi PDO (singleton)
   │        │                 └── MySQL: pantauexp.products
   │        ├── includes/header.php      → layout, sidebar, pesan flash
   │        └── includes/footer.php      → pemuatan Lucide + app.js
   │
   └── HTML + CSS + JS dikirim kembali ke browser
```

1. Halaman memanggil `includes/functions.php`, yang otomatis membuka koneksi database lewat `db()`.
2. Input dibaca dari `$_GET` (pencarian, filter, `id`) atau `$_POST` (formulir).
3. Untuk permintaan POST: token CSRF diverifikasi → data divalidasi → `INSERT`/`UPDATE`/`DELETE` dijalankan dengan prepared statement → pesan flash disimpan di session → **redirect** (pola POST–Redirect–GET, sehingga refresh tidak mengirim ulang data).
4. Data diambil dengan query `SELECT` dan di-escape saat dicetak.
5. Setiap baris produk dihitung statusnya saat halaman dirender (lihat bagian berikut).
6. `header.php` membungkus konten dengan sidebar dan navigasi, `footer.php` memuat ikon Lucide serta `app.js`.

### 2. Perhitungan status (inti aplikasi)

Kolom **status tidak disimpan di database**. Yang disimpan hanya `expiry_date`, dan status dihitung ulang setiap kali halaman dibuka:

| Fungsi | Tugas |
|---|---|
| `today()` | Tanggal hari ini di zona **Asia/Makassar** (WITA), format `Y-m-d` |
| `days_left($expiry)` | Selisih hari: positif (masih depan), `0` (hari ini), negatif (sudah lewat) |
| `shelf_life_days($purchase, $expiry)` | Total umur simpan dari tanggal beli sampai kedaluwarsa |
| `remaining_percent($purchase, $expiry)` | Persentase sisa umur simpan (dibulatkan) |
| `product_status($expiry, $purchase)` | Mengubah persentase sisa umur menjadi `safe`, `warning`, `critical`, atau `expired` |
| `status_meta($status)` | Label, warna badge, dan warna titik status |
| `get_stats()` | Menghitung jumlah tiap status untuk dashboard (hanya produk aktif) |

Contoh dengan tanggal hari ini **12 Desember 2026**:

| Tanggal beli | `expiry_date` | Sisa / total umur | Status | Tampilan |
|---|---|---|---|---|
| 2026-12-01 | 2026-12-11 | −1 hari | `expired` | Kedaluwarsa (merah) |
| 2026-12-09 | 2026-12-12 | 0 / 3 hari = 0% | `critical` | Kritis (oranye) |
| 2026-11-01 | 2026-12-18 | 6 / 47 hari = 13% | `critical` | Kritis (oranye) |
| 2026-11-22 | 2026-12-20 | 8 / 28 hari = 29% | `warning` | Waspada (kuning) |
| 2026-11-01 | 2027-01-20 | 39 / 80 hari = 49% | `warning` | Waspada (kuning) |
| 2026-09-01 | 2027-06-30 | 201 / 302 hari = 66% | `safe` | Aman (pink) |

Konsekuensinya:

- **Tidak perlu cron job atau pembaruan manual.** Saat tanggal berganti, persentase sisa umur dan status dihitung ulang ketika halaman dibuka.
- **Filter status dijalankan di PHP**, bukan di SQL, karena hasilnya bergantung pada tanggal hari ini. Query mengambil data lebih dulu, lalu `array_filter()` menyaring baris sesuai status.
- **Statistik** dihitung dari satu query (`SELECT expiry_date, purchase_date FROM products WHERE outcome IS NULL`), lalu dikelompokkan per status.
- **Produk selesai tidak dihapus.** Tombol "Habis Dipakai" / "Terbuang" mengisi kolom `outcome` dan `outcome_date`; daftar utama hanya mengambil produk dengan `outcome IS NULL`. Halaman **Kebiasaan Belanja** membaca riwayat ini.

### 3. Session, CSRF, dan pesan flash

- `session_start()` dipakai untuk menyimpan token CSRF dan pesan sekali tampil.
- Token dibuat dengan `random_bytes(32)` dan dibandingkan memakai `hash_equals()`.
- Setelah aksi berhasil/gagal, halaman melakukan redirect; pesan diambil sekali oleh `get_flash()` lalu dihapus, sehingga tidak muncul lagi saat halaman di-refresh.
- Sesi formulir yang kedaluwarsa (token tidak cocok) ditolak dengan pesan "Sesi formulir tidak valid".

### 4. Lapisan tampilan

- **Tailwind CSS** dijalankan dari `assets/vendor/tailwind.min.js` (versi browser) dan membuat kelas utilitas saat halaman dimuat; `assets/css/app.css` menambahkan penyesuaian kecil (scrollbar, animasi, ukuran font input di HP).
- **Lucide Icons** dirender oleh `assets/js/app.js` dengan mengganti elemen `data-lucide` menjadi SVG.
- **`app.js`** juga menangani buka/tutup sidebar di HP, konfirmasi hapus, hitung karakter catatan, dan auto-hide notifikasi.

---

## Alur Kerja Aplikasi

### A. Alur pengguna secara keseluruhan

```
Buka aplikasi → Dashboard (index.php)
     │              ├── kartu Total / Aman / Segera / Kedaluwarsa
     │              ├── daftar "Perlu Perhatian" (expired, today, soon)
     │              └── ringkasan distribusi status
     │
     ├── Tambah Produk (product_create.php)
     │        └── isi formulir → validasi → simpan → notifikasi → Daftar Produk
     │
     └── Produk (products.php)
              ├── cari nama/merek, filter kategori, filter status, urutkan
              ├── klik produk → Detail (product_show.php)
              │        ├── Edit (product_edit.php) → simpan → kembali ke Detail
              │        └── Hapus → konfirmasi → data terhapus → Daftar Produk
              └── tambah produk baru dari halaman ini
```

### B. Alur menambah produk

1. Pengguna membuka **Tambah Produk** (`product_create.php`). Formulir tampil kosong dengan jumlah default `1`.
2. Pengguna mengisi nama, merek (opsional), kategori, jumlah, tanggal kedaluwarsa, dan catatan (opsional).
3. Saat **Simpan Produk** ditekan, server memeriksa token CSRF.
4. `validate_product()` memvalidasi seluruh isian. Bila ada yang salah, formulir ditampilkan lagi **dengan data yang sudah diisi** dan daftar pesan error; tidak ada data yang disimpan.
5. Bila valid, data disimpan dengan `INSERT` (prepared statement), pesan sukses disimpan di session, lalu pengguna diarahkan ke **Daftar Produk**.
6. Produk baru langsung tampil dengan badge status hasil perhitungan tanggal.

### C. Alur mengedit produk

1. Dari Daftar Produk atau halaman Detail, klik **Edit** → `product_edit.php?id=...`.
2. ID divalidasi; bila tidak ada, pengguna dikembalikan ke daftar dengan pesan "Produk tidak ditemukan".
3. Formulir terisi data lama. Setelah **Simpan Perubahan**, alurnya sama seperti tambah (CSRF → validasi → `UPDATE`), lalu diarahkan ke halaman Detail yang sudah diperbarui.

### D. Alur menghapus produk

1. Klik ikon **Hapus** → browser menampilkan dialog konfirmasi (atribut `data-confirm`).
2. Bila disetujui, formulir mengirim **POST** berisi `id` dan token CSRF ke `product_delete.php`.
3. Server menolak permintaan tanpa token yang sah, lalu menghapus baris dan menampilkan notifikasi.
4. Menghapus lewat URL/`GET` tidak akan bekerja — handler hanya menerima POST.

### E. Alur menandai barang selesai

1. Di Daftar Produk, halaman Detail, setiap produk aktif punya tombol **Habis Dipakai** dan **Terbuang**.
2. Tombol mengirim **POST** ke `product_outcome.php` berisi `id`, `outcome` (`used` / `wasted`), dan token CSRF, setelah dialog konfirmasi (`data-confirm`).
3. Server mengisi `outcome` dan `outcome_date` = tanggal hari ini, lalu kembali ke halaman asal dengan notifikasi.
4. Barang yang sudah ditandai tidak tampil di daftar utama, tetapi datanya tetap ada untuk halaman **Kebiasaan Belanja**.
5. Barang kedaluwarsa yang belum ditandai tetap tampil berwarna merah sebagai pengingat.

### F. Alur harian (otomatis, tanpa aksi pengguna)

```
Hari berganti (Asia/Makassar)
        │
        ▼
Halaman dibuka → today(), days_left(), remaining_percent() dihitung ulang
        │
        ▼
Badge, kartu statistik, filter, dan "Perlu Perhatian" ikut berubah
        │
        ▼
Aman (> 50%) → Waspada (20-50%) → Kritis (< 20%) → Kedaluwarsa (lewat tanggal)
```

### G. Ringkasan status dalam satu diagram

```
            persentase sisa umur
                    │
       ┌────────────┼──────────────┐
       │            │              │
   sudah lewat   < 20%         20 - 50%        > 50%
       │            │              │              │
  Kedaluwarsa    Kritis         Waspada          Aman
    (merah)     (oranye)        (kuning)        (pink)
```

---

## Keamanan & validasi

- Seluruh query menggunakan **PDO prepared statements** (tanpa konkatenasi input).
- Semua output di-escape dengan `htmlspecialchars` (`e()`).
- Formulir tambah/edit/hapus dan tombol hasil akhir dilindungi **token CSRF**; hapus dan hasil akhir hanya menerima **POST**.
- Validasi server-side: nama wajib (≤100 karakter), kategori harus valid, jumlah 1–1.000.000, tanggal harus format `Y-m-d` yang wajar, catatan ≤500 karakter.
- Pesan error koneksi database tidak menampilkan kredensial.
