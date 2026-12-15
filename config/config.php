<?php
/**
 * Konfigurasi aplikasi PantauExp.
 * Ubah nilai DB_* sesuai server MySQL Anda.
 */

// Zona waktu aplikasi
date_default_timezone_set('Asia/Makassar');

// Konfigurasi lokal, tidak ikut git. Berguna di hosting: salin
// config.local.example.php menjadi config.local.php lalu isi kredensial.
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require $localConfig;
}

// Konfigurasi database
if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('PANTAUEXP_DB_HOST') ?: '127.0.0.1');
}
if (!defined('DB_PORT')) {
    define('DB_PORT', getenv('PANTAUEXP_DB_PORT') ?: '3306');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('PANTAUEXP_DB_NAME') ?: 'pantauexp');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('PANTAUEXP_DB_USER') ?: 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('PANTAUEXP_DB_PASS') !== false ? getenv('PANTAUEXP_DB_PASS') : '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

// Batas hari untuk status "segera kedaluwarsa"
if (!defined('SOON_DAYS')) {
    define('SOON_DAYS', 30);
}

// Nama aplikasi
if (!defined('APP_NAME')) {
    define('APP_NAME', 'PantauExp');
}
