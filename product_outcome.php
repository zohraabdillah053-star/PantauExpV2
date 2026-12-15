<?php
require_once __DIR__ . '/includes/functions.php';

// Tandai hasil akhir (habis dipakai / terbuang) hanya lewat POST + CSRF.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash('error', 'Permintaan tidak valid.');
    redirect('products.php');
}

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
    redirect('products.php');
}

$id      = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$outcome = (string) ($_POST['outcome'] ?? '');

if (!$id || !in_array($outcome, ['used', 'wasted'], true)) {
    flash('error', 'Permintaan tidak valid.');
    redirect('products.php');
}

$product = get_product((int) $id);
if (!$product) {
    flash('error', 'Produk tidak ditemukan.');
    redirect('products.php');
}

$back = ($_POST['return_to'] ?? '') === 'show'
    ? 'product_show.php?id=' . (int) $product['id']
    : 'products.php';

if ($product['outcome'] !== null) {
    flash('error', 'Produk "' . $product['name'] . '" sudah ditandai ' . mb_strtolower(outcome_label($product['outcome'])) . '.');
    redirect($back);
}

$stmt = db()->prepare(
    'UPDATE products
        SET outcome = :outcome, outcome_date = :outcome_date
      WHERE id = :id AND outcome IS NULL'
);
$stmt->execute([
    ':outcome'      => $outcome,
    ':outcome_date' => today(),
    ':id'           => (int) $product['id'],
]);

$message = $outcome === 'used'
    ? 'Produk "' . $product['name'] . '" ditandai habis dipakai.'
    : 'Produk "' . $product['name'] . '" ditandai terbuang.';

flash('success', $message);
redirect($back);
