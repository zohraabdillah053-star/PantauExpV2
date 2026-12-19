# Lampiran Sesi Chat LLM — UAS Implementasi & Pengujian Perangkat Lunak (White-Box Testing: Basis Path Testing)

- **Mahasiswa:** Mulyati Zohra Abdillah
- **NIM:** 531424084
- **Kelas:** D (Sistem Informasi)
- **Mata Kuliah:** Implementasi & Pengujian Perangkat Lunak (IPPL)
- **Dosen Pengampu:** Dr. Mohamad Syafri Tuloli, ST, MT
- **Aplikasi:** PantauExp V2 (`https://pantauexp.infinityfreeapp.com`)
- **Repositori GitHub:** `https://github.com/zohraabdillah053-star/PantauExpV2`
- **Fokus Sesi:** Pengerjaan UAS — Pengujian *White-Box Testing* (*Basis Path Testing*) pada fungsi `product_status()` dan penyusunan laporan di Google Docs
- **Rentang Sesi:** 16–19 Desember 2026 (Zona `Asia/Makassar` / WITA)
- **Catatan Keamanan:** Seluruh kata sandi, kredensial basis data lokal, akun Google/GitHub/hosting InfinityFree, serta token akses telah disamarkan (`[DISAMARKAN]`) sesuai ketentuan UAS.

---

## Ringkasan Kronologis Sesi Interaksi

### 1. Permintaan Awal Mahasiswa dan Rujukan Panduan UAS (16 Desember 2026)

> halo bantu saya mengerjakan UAS mata kuliah IMPLEMENTASI & PENGUJIAN PERANGKAT LUNAK ini. panduan UAS dari dosen anda bisa anda baca di `filedaridosendokumenutsdanuas/lampiranuas.png` `filedaridosendokumenutsdanuas/Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` . buat langsung di google docs aja buat file baru di google docs, format gaya laporannya sama seperti laporan laporan sebelumnya

**Tindakan Asisten:**
- Membaca instruksi resmi UAS pada `filedaridosendokumenutsdanuas/lampiranuas.png` (pengumpulan individu, batas waktu 20 Desember 2026 pukul 23.59, 1 fungsi bercabang dari aplikasi UTS, CFG berlabel simpul + perhitungan kompleksitas siklomatik + daftar jalur independen, kasus uji + bukti eksekusi + alasan jika ada jalur tidak dapat dijalankan, kesimpulan perilaku + cacat/tindak lanjut jika ada, serta lampiran sesi chat LLM dengan penyamaran kata sandi dan token akses).
- Membaca panduan praktikum `filedaridosendokumenutsdanuas/Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` (Bab 2 dan Bab 3 tentang konvensi CFG NIST SP 500-235, rumus `V(G)`, penyusunan *basis path*, pelaporan cakupan sisi/cabang, serta penanganan *infeasible path*).
- Memeriksa dokumen laporan sebelumnya di Google Docs (akun Google `[DISAMARKAN]`) untuk menyamakan gaya tata letak: ukuran halaman A4 (`595,28 x 841,89 pt`), margin `54/54/64/64 pt`, font *Times New Roman* (prosa `12 pt` rata kanan-kiri, heading berjenjang, caption `10,5 pt` tebal rata tengah), blok kode *Courier New* `9 pt`, header tabel biru lembut (`#DBEAFE`), serta sampul berlogo Universitas Negeri Gorontalo.

---

### 2. Pemilihan Fungsi Uji, Pemodelan CFG, dan Kompleksitas Siklomatik (16 Desember 2026)

**Analisis Kode Sumber (`includes/functions.php` & `config/config.php`):**
- Memilih fungsi **`product_status(string $expiryDate, ?string $purchaseDate = null): string`** pada `includes/functions.php` baris `164–188` beserta konstanta `SOON_DAYS = 30` pada `config/config.php` baris `39`.
- Alasan pemilihan: fungsi ini menjadi pelaksana langsung logika fitur **Status Berbasis Persentase Sisa Umur Simpan** yang telah diuji secara *Black-Box* pada UTS, sekaligus memuat percabangan lengkap (pemeriksaan kedaluwarsa dini, mode cadangan data lama tanpa tanggal beli termasuk ekspresi ternary pada baris `178`, serta mode persentase V2).
- Menetapkan tiga aturan perilaku yang diharapkan sebelum menyusun kasus uji:
  1. **Prioritas kedaluwarsa (`$days < 0`):** langsung mengembalikan `'expired'` tanpa menghitung persentase.
  2. **Mode data lama (`$pct === null`):** `0` hari mengembalikan `'critical'`, `1` sampai `SOON_DAYS` (`30`) hari mengembalikan `'warning'`, dan lebih dari `30` hari mengembalikan `'safe'`.
  3. **Mode persentase V2 (`$pct !== null`):** `< 20` mengembalikan `'critical'`, `20 <= $pct <= 50` mengembalikan `'warning'`, dan `> 50` mengembalikan `'safe'`.

**Pemetaan CFG dan Kompleksitas Siklomatik:**
- **Simpul (`N = 17`):**
  - `1` (`Masuk`, baris `164`), `2` (`A1`: `$days = days_left($expiryDate)`, baris `166`), `3` (`D1`: `$days < 0`, baris `168`), `4` (`R1`: `return 'expired'`, baris `169`),
  - `5` (`A2`: `$pct = remaining_percent_raw(...)`, baris `172`), `6` (`D2`: `$pct === null`, baris `174`),
  - Subpohon kiri (mode data lama): `7` (`D3`: `$days === 0`, baris `175`), `8` (`R2`: `return 'critical'`, baris `176`), `9` (`D4`: `$days <= SOON_DAYS` ternary, baris `178`), `10` (`R3`: `return 'warning'`, baris `178`), `11` (`R4`: `return 'safe'`, baris `178`),
  - Subpohon kanan (mode persentase V2): `12` (`D5`: `$pct < 20`, baris `181`), `13` (`R5`: `return 'critical'`, baris `182`), `14` (`D6`: `$pct <= 50`, baris `184`), `15` (`R6`: `return 'warning'`, baris `185`), `16` (`R7`: `return 'safe'`, baris `187`),
  - `17` (`Keluar`, baris `188`).
- **Sisi berarah (`E = 22`):** `e1` sampai `e22` (12 cabang keputusan `Ya`/`Tidak` + 10 sambungan tunggal), planar tanpa persilangan sisi.
- **Verifikasi silang `V(G)`:**
  - Metode sisi & simpul: `V(G) = E - N + 2 = 22 - 17 + 2 = 7`
  - Metode simpul predikat: `V(G) = P + 1 = 6 + 1 = 7`
  - Metode wilayah graf planar: `V(G) = R = 6 wilayah tertutup + 1 wilayah luar = 7`
- **Himpunan 7 jalur independen (*basis paths*) & kelayakan:**
  1. `WB-P1`: `1 -> 2 -> 3 -> 4 -> 17` (`D1=Ya`, +4 sisi `e1, e2, e3, e5` → `4/22`, `18,18%`) — Layak
  2. `WB-P2`: `1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 8 -> 17` (`D1=T, D2=Y, D3=Y`, +5 sisi `e4, e6, e7, e9, e11` → `9/22`, `40,91%`) — Layak
  3. `WB-P3`: `1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 9 -> 10 -> 17` (`D1=T, D2=Y, D3=T, D4=Y`, +3 sisi `e10, e12, e14` → `12/22`, `54,55%`) — Layak
  4. `WB-P4`: `1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 9 -> 11 -> 17` (`D1=T, D2=Y, D3=T, D4=T`, +2 sisi `e13, e15` → `14/22`, `63,64%`) — Layak
  5. `WB-P5`: `1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 13 -> 17` (`D1=T, D2=T, D5=Y`, +3 sisi `e8, e16, e18` → `17/22`, `77,27%`) — Layak
  6. `WB-P6`: `1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 14 -> 15 -> 17` (`D1=T, D2=T, D5=T, D6=Y`, +3 sisi `e17, e19, e21` → `20/22`, `90,91%`) — Layak
  7. `WB-P7`: `1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 14 -> 16 -> 17` (`D1=T, D2=T, D5=T, D6=T`, +2 sisi `e20, e22` → `22/22`, `100,00%`) — Layak
- **Analisis kelayakan (*feasibility*):** Seluruh 7 jalur dasar dapat dijalankan (`0` *infeasible path*) karena struktur fungsi berbentuk pohon keputusan murni dengan *early return* dan partisi domain kondisi yang saling lepas.

---

### 3. Implementasi Suite Uji White-Box PHP dan Penyusunan Laporan Awal (16 Desember 2026)

**Tindakan Asisten:**
- Membuat skrip pengujian otomatis `tests/white_box_product_status.php` yang memanggil fungsi produksi `product_status()` secara langsung dan memverifikasi nilai kembalian, label status `status_meta()`, urutan simpul, evaluasi cabang, dan cakupan sisi untuk 7 jalur basis (`WB-P1`–`WB-P7`) serta 3 kasus pelengkap batas kritis (`WB-P3b`: tepat `SOON_DAYS = 30`, `WB-P5b`: kedaluwarsa hari ini `0,00%`, `WB-P6b`: batas bawah inklusif `20,00%`).
- Catatan konfigurasi lingkungan: `config/database.php` dibaca melalui `includes/functions.php` (kredensial lokal/hosting `[DISAMARKAN]` dan tidak membuka koneksi database saat mengeksekusi fungsi tanggal/status murni).
- Hasil eksekusi aktual pada tanggal acuan laporan (`16 Desember 2026`, `PHP 8.5.10`, zona `Asia/Makassar`) melalui `php -l tests/white_box_product_status.php && php tests/white_box_product_status.php`:

```text
No syntax errors detected in tests/white_box_product_status.php
PantauExp V2 — White-Box Basis Path Testing Suite
Fungsi   : product_status(string $expiryDate, ?string $purchaseDate = null): string
Berkas   : includes/functions.php (baris 164-188)
Runtime  : PHP 8.5.10 | Zona: Asia/Makassar | Tanggal: 2026-12-16
Konstanta: SOON_DAYS = 30 | V(G) = 7 | N = 17 | E = 22
==============================================================================
[LULUS] WB-P1  (BASIS    ) expiryDate=2026-12-15, purchaseDate=2026-11-26 -> 'expired'  [1->2->3->4->17]
[LULUS] WB-P2  (BASIS    ) expiryDate=2026-12-16, purchaseDate=null       -> 'critical' [1->2->3->5->6->7->8->17]
[LULUS] WB-P3  (BASIS    ) expiryDate=2026-12-26, purchaseDate=null       -> 'warning'  [1->2->3->5->6->7->9->10->17]
[LULUS] WB-P4  (BASIS    ) expiryDate=2027-02-14, purchaseDate=null       -> 'safe'     [1->2->3->5->6->7->9->11->17]
[LULUS] WB-P5  (BASIS    ) expiryDate=2026-12-20, purchaseDate=2026-11-01 -> 'critical' [1->2->3->5->6->12->13->17]
[LULUS] WB-P6  (BASIS    ) expiryDate=2027-01-05, purchaseDate=2026-11-26 -> 'warning'  [1->2->3->5->6->12->14->15->17]
[LULUS] WB-P7  (BASIS    ) expiryDate=2027-01-06, purchaseDate=2026-11-26 -> 'safe'     [1->2->3->5->6->12->14->16->17]
[LULUS] WB-P3b (PELENGKAP) expiryDate=2027-01-15, purchaseDate=null       -> 'warning'  [1->2->3->5->6->7->9->10->17]
[LULUS] WB-P5b (PELENGKAP) expiryDate=2026-12-16, purchaseDate=2026-11-16 -> 'critical' [1->2->3->5->6->12->13->17]
[LULUS] WB-P6b (PELENGKAP) expiryDate=2026-12-26, purchaseDate=2026-11-06 -> 'warning'  [1->2->3->5->6->12->14->15->17]
==============================================================================
RINGKASAN: 10 / 10 kasus LULUS (0 gagal), 30 asersi terverifikasi dalam 0.60 ms
CAKUPAN  : Sisi CFG = 22 / 22 (100.00%) | Cabang Keputusan = 12 / 12 (100.00%)
STATUS   : OK (100% LULUS)
```

- Membuat dokumen Google Docs baru berjudul `LAPORAN UAS IPPL - White-Box Testing Basis Path Testing PantauExp V2 - Mulyati Zohra Abdillah (531424084)` (akun Google `[DISAMARKAN]`), menyusun sampul berlogo resmi Universitas Negeri Gorontalo, Bab `1`–`4`, Lampiran (`Tabel 4.1`), serta mengekspor PDF untuk pemeriksaan visual.

---

### 4. Revisi 1 — Pemecahan Gambar 3.1 Menjadi 1 Gambar per Diagram (18 Desember 2026)

> di gambar 3.1 itu kan ada beberapa gambar didalamnya itu saya mau dibagi jadi 1 gambar 1 diagram

**Tindakan Asisten:**
- Memecah gambar komposit sebelumnya menjadi **7 diagram individual berukuran penuh** (`1` gambar = `1` diagram jalur basis):
  - `Gambar 3.1`: Jalur `WB-P1` (`1 -> 2 -> 3 -> 4 -> 17`, `4/22` sisi · `18,18%`)
  - `Gambar 3.2`: Jalur `WB-P2` (`1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 8 -> 17`, `9/22` sisi · `40,91%`)
  - `Gambar 3.3`: Jalur `WB-P3` (`1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 9 -> 10 -> 17`, `12/22` sisi · `54,55%`)
  - `Gambar 3.4`: Jalur `WB-P4` (`1 -> 2 -> 3 -> 5 -> 6 -> 7 -> 9 -> 11 -> 17`, `14/22` sisi · `63,64%`)
  - `Gambar 3.5`: Jalur `WB-P5` (`1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 13 -> 17`, `17/22` sisi · `77,27%`)
  - `Gambar 3.6`: Jalur `WB-P6` (`1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 14 -> 15 -> 17`, `20/22` sisi · `90,91%`)
  - `Gambar 3.7`: Jalur `WB-P7` (`1 -> 2 -> 3 -> 5 -> 6 -> 12 -> 14 -> 16 -> 17`, `22/22` sisi · `100,00%`)
- Memperbarui nomor gambar berikutnya menjadi `Gambar 3.8` (bukti eksekusi suite PHP) dan `Gambar 3.9` (jejak evaluasi variabel & cabang), menyelaraskan seluruh rujukan bukti pada **Tabel 3.1** dan prosa Subbab `3.3`, serta mengatur `pageBreakBefore` pada subjudul *Bukti Jejak Evaluasi* agar tidak terpisah dari `Gambar 3.9`.

---

### 5. Revisi 2 — Penambahan Penjelasan pada Setiap Gambar (18 Desember 2026)

> setiap gambar ditambah penjelasannya

**Tindakan Asisten:**
- Menambahkan paragraf penjelasan berbahasa Indonesia akademik tepat di bawah setiap keterangan gambar untuk seluruh **10 gambar** (`Gambar 2.1` dan `Gambar 3.1` sampai `Gambar 3.9`).
- Setiap penjelasan merinci urutan simpul, pasangan masukan tanggal, nilai hitung aktual `$days` dan `$pct`, evaluasi cabang biner `D1`–`D6`, keluaran yang dikembalikan, sisi baru yang ditambahkan, serta cakupan kumulatif (untuk diagram jalur), maupun hasil eksekusi aktual `10/10` kasus dan `30` asersi (untuk gambar bukti terminal).
- Menerapkan properti `keepWithNext` pada gambar dan keterangan serta merapikan *padding* tabel halaman `6` agar seluruh **19 halaman A4** ekspor PDF tersusun rapi tanpa halaman kosong atau keterangan yatim.

---

### 6. Audit Kesesuaian Panduan Dosen & Pemutakhiran Berkas Sesi Chat (19 Desember 2026)

> oke nice. sekarang verifikasi audit semua isi laporan UAS apakah sudah sesuai dengan instruksi panduan dari dosen `filedaridosendokumenutsdanuas/Panduan_Praktik_Black_Box_dan_White_Box_untuk_Tugas_Akhir_v10.html` `filedaridosendokumenutsdanuas/lampiranuas.png`

> iya

> buatkan file sesichat pengujian whitebox

**Hasil Audit Akhir Dokumen Google Docs & Pengujian Ulang Suite PHP:**
- **Kepatuhan Struktur & Substansi:** Seluruh 4 bab wajib UAS (`1. Identitas, Aplikasi, dan Fungsi`, `2. Graf Alur Kontrol dan Kompleksitas`, `3. Jalur dan Hasil Uji`, `4. Kesimpulan dan Tindak Lanjut`) beserta `Lampiran: Sesi Chat Penggunaan LLM` lengkap dan sesuai urutan pada `lampiranuas.png`.
- **Verifikasi Kode & Matematika:** Potongan kode pada Subbab `1.1` cocok baris demi baris terhadap `includes/functions.php` (`164–188`); `Tabel 2.3` terbukti menutupi seluruh `22/22` sisi CFG (`e1`–`e22`) tanpa duplikasi maupun sisi terlewat.
- **Kualitas Tipografi & Bahasa:** `19` halaman A4, `6` tabel utuh, `11` gambar (Logo UNG + `Gambar 2.1` + `Gambar 3.1`–`3.9`), nol font nyasar (`Times New Roman` dan `Courier New` saja), rerata kalimat prosa `18,12` kata (simpangan baku `7,93`), nol *em-dash*/*en-dash*, dan nol kata `merupakan`/`bila`.
- **Eksekusi Ulang Suite Uji (`19 Desember 2026`, `PHP 8.5.10`, zona `Asia/Makassar`):** `php -l tests/white_box_product_status.php && php tests/white_box_product_status.php` kembali menghasilkan **10 / 10 kasus LULUS (`0` gagal), `30` asersi dalam `1,75 ms`, cakupan sisi CFG `22 / 22 (100,00%)`, dan cakupan cabang keputusan `12 / 12 (100,00%)`**.
- **Pemutakhiran & Penyamaran Lampiran:** Memperbarui berkas `docs/sesi-chat-uas-basis-path.md` hingga mencakup seluruh revisi dan audit akhir dengan seluruh kredensial dan akun sensitif tetap disamarkan (`[DISAMARKAN]`).
