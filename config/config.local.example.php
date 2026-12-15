<?php
/**
 * Contoh konfigurasi lokal / hosting.
 *
 * Cara pakai di InfinityFree:
 *   1. Salin file ini menjadi config.local.php di folder yang sama.
 *   2. Isi nilai dari Control Panel > MySQL Databases.
 *
 * File config.local.php tidak ikut git, jadi aman menyimpan
 * password di sana dan tidak tertimpa saat mengunggah ulang aplikasi.
 *
 * Catatan InfinityFree:
 *   - DB_HOST berisi sqlXXX.infinityfree.com (bukan localhost / 127.0.0.1)
 *   - DB_NAME dan DB_USER diawali if0_xxxxxxxx
 */

define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_PORT', '3306');
define('DB_NAME', 'if0_xxxxxxxx_pantauexp');
define('DB_USER', 'if0_xxxxxxxx');
define('DB_PASS', 'ganti-dengan-password-database');
