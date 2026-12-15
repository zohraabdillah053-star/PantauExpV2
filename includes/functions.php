<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Escape output HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect lalu hentikan eksekusi.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Ambil pesan flash dari session.
 */
function flash(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Baca dan hapus pesan flash.
 */
function get_flash(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Token CSRF untuk formulir.
 */
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validasi token CSRF.
 */
function csrf_verify(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return !empty($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Tanggal hari ini (zona Asia/Makassar) dalam format Y-m-d.
 */
function today(): string
{
    return (new DateTimeImmutable('today', new DateTimeZone('Asia/Makassar')))->format('Y-m-d');
}

/**
 * Hitung selisih hari dari hari ini ke tanggal kedaluwarsa.
 * Positif = masih di masa depan, 0 = hari ini, negatif = sudah lewat.
 */
function days_left(string $expiryDate): int
{
    $tz   = new DateTimeZone('Asia/Makassar');
    $now  = new DateTimeImmutable('today', $tz);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate, $tz);

    if (!$date) {
        return 0;
    }

    return (int) $now->diff($date)->format('%r%a');
}

/**
 * Total umur simpan (hari) dari tanggal beli sampai kedaluwarsa.
 * Null jika salah satu tanggal tidak valid.
 */
function shelf_life_days(string $purchaseDate, string $expiryDate): ?int
{
    $tz       = new DateTimeZone('Asia/Makassar');
    $purchase = DateTimeImmutable::createFromFormat('!Y-m-d', $purchaseDate, $tz);
    $expiry   = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate, $tz);

    if (!$purchase || !$expiry) {
        return null;
    }

    return (int) $purchase->diff($expiry)->format('%r%a');
}

/**
 * Persentase sisa umur simpan (belum dibulatkan, -100 sampai 100).
 * Null jika tanggal beli belum diisi atau tidak valid.
 */
function remaining_percent_raw(?string $purchaseDate, string $expiryDate): ?float
{
    if ($purchaseDate === null || $purchaseDate === '') {
        return null;
    }

    $total = shelf_life_days($purchaseDate, $expiryDate);
    if ($total === null) {
        return null;
    }

    $remaining = days_left($expiryDate);

    if ($total <= 0) {
        return $remaining > 0 ? 100.0 : 0.0;
    }

    $pct = $remaining / $total * 100;

    return max(-100.0, min(100.0, $pct));
}

/**
 * Persentase sisa umur simpan, dibulatkan ke bilangan bulat.
 */
function remaining_percent(?string $purchaseDate, string $expiryDate): ?int
{
    $pct = remaining_percent_raw($purchaseDate, $expiryDate);
    return $pct === null ? null : (int) round($pct);
}

/**
 * Tentukan status produk berdasarkan persentase sisa umur simpan.
 *
 * Kembalian:
 *  - expired  : tanggal kedaluwarsa sudah terlewati
 *  - critical : sisa umur di bawah 20%
 *  - warning  : sisa umur 20-50%
 *  - safe     : sisa umur di atas 50%
 *
 * Data lama tanpa tanggal beli memakai aturan jumlah hari:
 *  - 0 hari -> critical, 1-SOON_DAYS hari -> warning, lebih -> safe.
 */
function product_status(string $expiryDate, ?string $purchaseDate = null): string
{
    $days = days_left($expiryDate);

    if ($days < 0) {
        return 'expired';
    }

    $pct = remaining_percent_raw($purchaseDate, $expiryDate);

    if ($pct === null) {
        if ($days === 0) {
            return 'critical';
        }
        return $days <= SOON_DAYS ? 'warning' : 'safe';
    }

    if ($pct < 20) {
        return 'critical';
    }
    if ($pct <= 50) {
        return 'warning';
    }
    return 'safe';
}

/**
 * Label & kelas warna untuk status.
 */
function status_meta(string $status): array
{
    return match ($status) {
        'expired'  => ['label' => 'Kedaluwarsa', 'badge' => 'bg-red-50 text-red-700 ring-red-200', 'dot' => 'bg-red-500', 'text' => 'text-red-600'],
        'critical' => ['label' => 'Kritis', 'badge' => 'bg-orange-50 text-orange-700 ring-orange-200', 'dot' => 'bg-orange-500', 'text' => 'text-orange-600'],
        'warning'  => ['label' => 'Waspada', 'badge' => 'bg-amber-50 text-amber-700 ring-amber-200', 'dot' => 'bg-amber-500', 'text' => 'text-amber-600'],
        default    => ['label' => 'Aman', 'badge' => 'bg-pink-50 text-pink-600 ring-pink-200', 'dot' => 'bg-pink-500', 'text' => 'text-pink-600'],
    };
}

/**
 * Teks sisa waktu yang mudah dibaca (tanpa persentase).
 */
function days_left_label(string $expiryDate): string
{
    $days = days_left($expiryDate);

    if ($days < 0) {
        return abs($days) . ' hari lalu';
    }
    if ($days === 0) {
        return 'Hari ini';
    }
    return $days . ' hari lagi';
}

/**
 * Teks sisa waktu + persentase sisa umur simpan.
 */
function remaining_label(?string $purchaseDate, string $expiryDate): string
{
    $days = days_left($expiryDate);

    if ($days < 0) {
        return abs($days) . ' hari lalu';
    }
    if ($days === 0) {
        return 'Kedaluwarsa hari ini';
    }

    $pct  = remaining_percent($purchaseDate, $expiryDate);
    $text = $days . ' hari lagi';

    if ($pct !== null) {
        $text .= ' · ' . $pct . '%';
    }

    return $text;
}

/**
 * Format tanggal Indonesia, contoh: 12 Des 2026.
 */
function format_date(string $date): string
{
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$dt) {
        return $date;
    }
    return $dt->format('j') . ' ' . $bulan[(int) $dt->format('n')] . ' ' . $dt->format('Y');
}

/**
 * Nama bulan lengkap, contoh: Desember 2026.
 */
function month_label(string $month): string
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $dt = DateTimeImmutable::createFromFormat('!Y-m', $month);
    if (!$dt) {
        return $month;
    }
    return $bulan[(int) $dt->format('n')] . ' ' . $dt->format('Y');
}

/**
 * Daftar kategori yang tersedia.
 */
function categories(): array
{
    return ['Makanan', 'Minuman', 'Obat-obatan', 'Kosmetik', 'Kebutuhan Rumah Tangga'];
}

/**
 * Label hasil akhir produk.
 */
function outcome_label(?string $outcome): string
{
    return match ($outcome) {
        'used'   => 'Habis Dipakai',
        'wasted' => 'Terbuang',
        default  => 'Belum Ditandai',
    };
}

/**
 * Label & kelas warna untuk hasil akhir produk.
 */
function outcome_meta(?string $outcome): array
{
    return match ($outcome) {
        'used'   => ['label' => 'Habis Dipakai', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500', 'icon' => 'circle-check'],
        'wasted' => ['label' => 'Terbuang', 'badge' => 'bg-red-50 text-red-700 ring-red-200', 'dot' => 'bg-red-500', 'icon' => 'circle-x'],
        default  => ['label' => 'Aktif', 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400', 'icon' => 'package'],
    };
}

/**
 * Samakan penulisan nama produk untuk pengelompokan di ringkasan kebiasaan:
 * huruf kecil, spasi dirapikan.
 */
function normalize_product_name(string $name): string
{
    $name = trim($name);
    $name = preg_replace('/\s+/u', ' ', $name) ?? $name;
    return mb_strtolower($name, 'UTF-8');
}

/**
 * Ambil produk aktif (belum ditandai habis/terbuang) dengan filter opsional.
 */
function get_products(string $search = '', string $category = '', string $status = '', string $sort = 'expiry_asc'): array
{
    $sql    = 'SELECT * FROM products WHERE outcome IS NULL';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (name LIKE :search OR brand LIKE :search2)';
        $params[':search']  = '%' . $search . '%';
        $params[':search2'] = '%' . $search . '%';
    }

    if ($category !== '' && in_array($category, categories(), true)) {
        $sql .= ' AND category = :category';
        $params[':category'] = $category;
    }

    $orderBy = match ($sort) {
        'expiry_desc' => 'expiry_date DESC, name ASC',
        'name_asc'    => 'name ASC',
        'created_desc' => 'created_at DESC',
        default       => 'expiry_date ASC, name ASC',
    };
    $sql .= ' ORDER BY ' . $orderBy;

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Filter status dihitung di PHP karena bergantung pada tanggal hari ini.
    if ($status !== '' && in_array($status, ['safe', 'warning', 'critical', 'expired'], true)) {
        $rows = array_values(array_filter($rows, static function (array $row) use ($status): bool {
            return product_status($row['expiry_date'], $row['purchase_date'] ?? null) === $status;
        }));
    }

    return $rows;
}

/**
 * Ambil satu produk berdasarkan ID.
 */
function get_product(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Statistik ringkasan dashboard (hanya produk aktif).
 */
function get_stats(): array
{
    $rows = db()->query('SELECT expiry_date, purchase_date FROM products WHERE outcome IS NULL')->fetchAll();

    $stats = ['total' => count($rows), 'safe' => 0, 'warning' => 0, 'critical' => 0, 'expired' => 0];
    foreach ($rows as $row) {
        $status = product_status($row['expiry_date'], $row['purchase_date'] ?? null);
        $stats[$status]++;
    }
    return $stats;
}

/**
 * Validasi data formulir produk.
 * Mengembalikan [data, errors].
 */
function validate_product(array $input): array
{
    $data = [
        'name'          => trim((string) ($input['name'] ?? '')),
        'brand'         => trim((string) ($input['brand'] ?? '')),
        'category'      => trim((string) ($input['category'] ?? '')),
        'quantity'      => trim((string) ($input['quantity'] ?? '')),
        'purchase_date' => trim((string) ($input['purchase_date'] ?? '')),
        'expiry_date'   => trim((string) ($input['expiry_date'] ?? '')),
        'notes'         => trim((string) ($input['notes'] ?? '')),
    ];

    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Nama produk maksimal 100 karakter.';
    }

    if (mb_strlen($data['brand']) > 100) {
        $errors['brand'] = 'Merek maksimal 100 karakter.';
    }

    if (!in_array($data['category'], categories(), true)) {
        $errors['category'] = 'Kategori tidak valid.';
    }

    if ($data['quantity'] === '') {
        $errors['quantity'] = 'Jumlah wajib diisi.';
    } elseif (!ctype_digit($data['quantity']) || (int) $data['quantity'] < 1 || (int) $data['quantity'] > 1000000) {
        $errors['quantity'] = 'Jumlah harus angka 1 - 1.000.000.';
    }

    if ($data['purchase_date'] === '') {
        $errors['purchase_date'] = 'Tanggal beli wajib diisi.';
    } else {
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data['purchase_date']);
        if (!$dt || $dt->format('Y-m-d') !== $data['purchase_date']) {
            $errors['purchase_date'] = 'Format tanggal tidak valid.';
        } elseif ((int) $dt->format('Y') < 1900 || (int) $dt->format('Y') > 2200) {
            $errors['purchase_date'] = 'Tahun tanggal beli tidak wajar.';
        }
    }

    if ($data['expiry_date'] === '') {
        $errors['expiry_date'] = 'Tanggal kedaluwarsa wajib diisi.';
    } else {
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data['expiry_date']);
        if (!$dt || $dt->format('Y-m-d') !== $data['expiry_date']) {
            $errors['expiry_date'] = 'Format tanggal tidak valid.';
        } elseif ((int) $dt->format('Y') < 1900 || (int) $dt->format('Y') > 2200) {
            $errors['expiry_date'] = 'Tahun tanggal kedaluwarsa tidak wajar.';
        }
    }

    if (!isset($errors['purchase_date']) && !isset($errors['expiry_date'])
        && $data['purchase_date'] > $data['expiry_date']) {
        $errors['purchase_date'] = 'Tanggal beli tidak boleh setelah tanggal kedaluwarsa.';
    }

    if (mb_strlen($data['notes']) > 500) {
        $errors['notes'] = 'Catatan maksimal 500 karakter.';
    }

    return [$data, $errors];
}

/**
 * Ringkasan hasil akhir pada satu bulan (format Y-m).
 * Mengembalikan used, wasted, total, pct_used, pct_wasted.
 */
function get_month_summary(string $month): array
{
    $tz    = new DateTimeZone('Asia/Makassar');
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', $month . '-01', $tz);
    if (!$start) {
        $start = new DateTimeImmutable('first day of this month', $tz);
    }
    $end = $start->modify('first day of next month');

    $stmt = db()->prepare(
        "SELECT outcome, COUNT(*) AS total
           FROM products
          WHERE outcome IS NOT NULL
            AND outcome_date >= :start
            AND outcome_date < :end
       GROUP BY outcome"
    );
    $stmt->execute([
        ':start' => $start->format('Y-m-d'),
        ':end'   => $end->format('Y-m-d'),
    ]);

    $summary = ['used' => 0, 'wasted' => 0, 'total' => 0];
    foreach ($stmt->fetchAll() as $row) {
        $key = (string) $row['outcome'];
        if (isset($summary[$key])) {
            $summary[$key] = (int) $row['total'];
        }
    }

    $summary['total'] = $summary['used'] + $summary['wasted'];
    if ($summary['total'] > 0) {
        $summary['pct_used']   = (int) round($summary['used'] / $summary['total'] * 100);
        $summary['pct_wasted'] = 100 - $summary['pct_used'];
    } else {
        $summary['pct_used']   = 0;
        $summary['pct_wasted'] = 0;
    }

    return $summary;
}

/**
 * Barang yang paling sering terbuang, dikelompokkan per nama
 * (huruf besar/kecil dan spasi disamakan).
 */
function get_top_wasted(int $limit = 3): array
{
    $rows = db()->query(
        "SELECT name, COUNT(*) AS total
           FROM products
          WHERE outcome = 'wasted'
       GROUP BY name
       ORDER BY total DESC, name ASC"
    )->fetchAll();

    $grouped = [];
    foreach ($rows as $row) {
        $name = trim((string) $row['name']);
        $key  = normalize_product_name($name);
        if (!isset($grouped[$key])) {
            $grouped[$key] = ['name' => $name, 'count' => 0];
        }
        $grouped[$key]['count'] += (int) $row['total'];
    }

    $grouped = array_values($grouped);
    usort($grouped, static function (array $a, array $b): int {
        return ($b['count'] <=> $a['count']) ?: strcmp($a['name'], $b['name']);
    });

    return array_slice($grouped, 0, $limit);
}

/**
 * Jumlah semua produk yang sudah punya hasil akhir (habis/terbuang).
 */
function outcome_history_count(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM products WHERE outcome IS NOT NULL')->fetchColumn();
}
