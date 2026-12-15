<?php
require_once __DIR__ . '/includes/functions.php';

/**
 * Ekspor data ke CSV:
 *  - type=products : daftar produk aktif (mengikuti filter yang aktif)
 *  - type=habits   : ringkasan kebiasaan bulan ini + barang paling sering terbuang
 */
$type  = trim((string) ($_GET['type'] ?? 'products'));
$today = today();

/**
 * Netralkan teks agar tidak dianggap rumus oleh aplikasi spreadsheet.
 */
function csv_safe(string $value): string
{
    if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
        return "'" . $value;
    }
    return $value;
}

/**
 * Tulis satu baris CSV.
 */
function csv_row($handle, array $row): void
{
    fputcsv($handle, $row, ',', '"', '');
}

if ($type === 'habits') {
    $monthKey   = substr($today, 0, 7);
    $monthLabel = month_label($monthKey);
    $summary    = get_month_summary($monthKey);
    $topWasted  = get_top_wasted(3);
    $filename   = 'pantauexp-kebiasaan-' . $monthKey . '.csv';
} else {
    $type     = 'products';
    $search   = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? ''));
    $status   = trim((string) ($_GET['status'] ?? ''));
    $sort     = trim((string) ($_GET['sort'] ?? 'expiry_asc'));
    $products = get_products($search, $category, $status, $sort);
    $filename = 'pantauexp-produk-' . $today . '.csv';
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store');

$out = fopen('php://output', 'w');

// Penanda BOM agar Excel membaca huruf non-ASCII dengan benar.
fwrite($out, "\xEF\xBB\xBF");

if ($type === 'habits') {
    csv_row($out, ['Ringkasan Kebiasaan Belanja']);
    csv_row($out, ['Bulan', $monthLabel]);
    csv_row($out, ['Habis Dipakai', (int) $summary['used']]);
    csv_row($out, ['Terbuang', (int) $summary['wasted']]);
    csv_row($out, ['Total Selesai', (int) $summary['total']]);
    csv_row($out, ['Persen Habis Dipakai', (int) $summary['pct_used'] . '%']);
    csv_row($out, ['Persen Terbuang', (int) $summary['pct_wasted'] . '%']);
    csv_row($out, []);
    csv_row($out, ['Paling Sering Terbuang']);
    csv_row($out, ['Peringkat', 'Nama', 'Jumlah Terbuang', 'Saran']);

    if (!$topWasted) {
        csv_row($out, ['-', 'Belum ada barang terbuang', 0, '']);
    }

    foreach ($topWasted as $index => $item) {
        $count = (int) $item['count'];
        $saran = $count >= 2
            ? $item['name'] . ' sudah ' . $count . ' kali terbuang, pertimbangkan beli lebih sedikit.'
            : '';
        csv_row($out, [
            $index + 1,
            csv_safe((string) $item['name']),
            $count,
            csv_safe($saran),
        ]);
    }
} else {
    csv_row($out, [
        'Nama', 'Merek', 'Kategori', 'Jumlah',
        'Tanggal Beli', 'Tanggal Kedaluwarsa',
        'Sisa Hari', 'Persentase Sisa Umur', 'Status',
    ]);

    foreach ($products as $row) {
        $state = product_status($row['expiry_date'], $row['purchase_date'] ?? null);
        $meta  = status_meta($state);
        $pct   = remaining_percent($row['purchase_date'] ?? null, $row['expiry_date']);

        csv_row($out, [
            csv_safe((string) $row['name']),
            csv_safe((string) ($row['brand'] ?? '')),
            csv_safe((string) $row['category']),
            (int) $row['quantity'],
            $row['purchase_date'] ?: '',
            $row['expiry_date'],
            days_left($row['expiry_date']),
            $pct === null ? '' : $pct . '%',
            $meta['label'],
        ]);
    }
}

fclose($out);
exit;
