<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Daftar Produk';
$activePage = 'products';

$search   = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['category'] ?? ''));
$status   = trim((string) ($_GET['status'] ?? ''));
$sort     = trim((string) ($_GET['sort'] ?? 'expiry_asc'));

$products = get_products($search, $category, $status, $sort);

$statusOptions = [
    ''         => 'Semua Status',
    'safe'     => 'Aman',
    'warning'  => 'Waspada',
    'critical' => 'Kritis',
    'expired'  => 'Kedaluwarsa',
];

$sortOptions = [
    'expiry_asc'   => 'Kedaluwarsa terdekat',
    'expiry_desc'  => 'Kedaluwarsa terjauh',
    'name_asc'     => 'Nama A-Z',
    'created_desc' => 'Terbaru ditambahkan',
];

$hasFilter = $search !== '' || $category !== '' || $status !== '';

$exportParams = array_filter([
    'type'     => 'products',
    'q'        => $search,
    'category' => $category,
    'status'   => $status,
    'sort'     => $sort,
], static fn (string $value): bool => $value !== '');
$exportUrl = 'export.php?' . http_build_query($exportParams);

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up space-y-5">

    <!-- Filter -->
    <form method="get" action="products.php" class="print-hide rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-2 gap-3 xl:grid-cols-12">
            <div class="relative col-span-2 xl:col-span-4">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari nama atau merek produk..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
            </div>

            <div class="col-span-2 sm:col-span-1 xl:col-span-3">
                <select name="category" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                    <option value="">Semua Kategori</option>
                    <?php foreach (categories() as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-span-1 xl:col-span-2">
                <select name="status" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-span-1 xl:col-span-2">
                <select name="sort" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                    <?php foreach ($sortOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-span-2 flex gap-2 xl:col-span-1">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-pink-500 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-pink-600" title="Terapkan filter">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                </button>
                <?php if ($hasFilter || $sort !== 'expiry_asc'): ?>
                    <a href="products.php" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-3 py-2.5 text-slate-500 transition hover:bg-slate-50 hover:text-slate-700" title="Reset filter">
                        <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <!-- Tabel produk -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Data Produk</h2>
                <p class="text-xs text-slate-400">Menampilkan <?= count($products) ?> produk aktif<?= $hasFilter ? ' sesuai filter' : '' ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-2 print-hide">
                <a href="<?= e($exportUrl) ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    Unduh CSV
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                    <i data-lucide="printer" class="h-4 w-4"></i>
                    Cetak
                </button>
                <a href="product_create.php" class="inline-flex items-center gap-2 rounded-xl bg-pink-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-pink-600">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Produk
                </a>
            </div>
        </div>

        <?php if (!$products): ?>
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <i data-lucide="package-search" class="h-7 w-7"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-700">Tidak ada produk ditemukan</p>
                <p class="mt-1 max-w-sm text-xs text-slate-400">
                    <?= $hasFilter ? 'Coba ubah kata kunci atau reset filter untuk melihat semua produk.' : 'Belum ada produk aktif yang dicatat. Mulai dengan menambahkan produk pertama Anda.' ?>
                </p>
                <div class="mt-4 flex gap-2">
                    <?php if ($hasFilter): ?>
                        <a href="products.php" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset filter</a>
                    <?php endif; ?>
                    <a href="product_create.php" class="rounded-xl bg-pink-500 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-600">Tambah Produk</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Daftar kartu untuk layar kecil -->
            <div class="print-hide divide-y divide-slate-100 md:hidden">
                <?php foreach ($products as $row): ?>
                    <?php
                    $cardStatus = product_status($row['expiry_date'], $row['purchase_date'] ?? null);
                    $cardMeta   = status_meta($cardStatus);
                    ?>
                    <div class="px-4 py-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="product_show.php?id=<?= (int) $row['id'] ?>" class="block truncate text-sm font-semibold text-slate-800">
                                    <?= e($row['name']) ?>
                                </a>
                                <p class="mt-0.5 truncate text-xs text-slate-400"><?= $row['brand'] ? e($row['brand']) : 'Tanpa merek' ?></p>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= e($cardMeta['badge']) ?>">
                                <span class="h-1.5 w-1.5 rounded-full <?= e($cardMeta['dot']) ?>"></span>
                                <?= e($cardMeta['label']) ?>
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2 text-xs text-slate-500">
                            <p class="flex min-w-0 items-center gap-1.5">
                                <i data-lucide="tag" class="h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                                <span class="truncate"><?= e($row['category']) ?></span>
                            </p>
                            <p class="flex items-center gap-1.5">
                                <i data-lucide="boxes" class="h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                                <?= (int) $row['quantity'] ?> unit
                            </p>
                            <p class="flex items-center gap-1.5">
                                <i data-lucide="calendar-days" class="h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                                <?= e(format_date($row['expiry_date'])) ?>
                            </p>
                            <p class="flex items-center gap-1.5 font-medium <?= e($cardMeta['text']) ?>">
                                <i data-lucide="clock" class="h-3.5 w-3.5 shrink-0"></i>
                                <?= e(remaining_label($row['purchase_date'] ?? null, $row['expiry_date'])) ?>
                            </p>
                        </div>

                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <form method="post" action="product_outcome.php"
                                  data-confirm="Tandai &quot;<?= e($row['name']) ?>&quot; sebagai habis dipakai? Barang akan hilang dari daftar utama.">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <input type="hidden" name="outcome" value="used">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                                    <i data-lucide="circle-check" class="h-3.5 w-3.5"></i> Habis Dipakai
                                </button>
                            </form>
                            <form method="post" action="product_outcome.php"
                                  data-confirm="Tandai &quot;<?= e($row['name']) ?>&quot; sebagai terbuang? Barang akan hilang dari daftar utama.">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <input type="hidden" name="outcome" value="wasted">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">
                                    <i data-lucide="circle-x" class="h-3.5 w-3.5"></i> Terbuang
                                </button>
                            </form>
                        </div>

                        <div class="mt-2 flex items-center gap-2">
                            <a href="product_show.php?id=<?= (int) $row['id'] ?>"
                               class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i> Lihat
                            </a>
                            <a href="product_edit.php?id=<?= (int) $row['id'] ?>"
                               class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i> Edit
                            </a>
                            <form method="post" action="product_delete.php" class="flex-1"
                                  data-confirm="Hapus produk &quot;<?= e($row['name']) ?>&quot;? Tindakan ini tidak bisa dibatalkan.">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Tabel untuk layar lebar -->
            <div class="print-table hidden overflow-x-auto md:block">
                <table class="w-full min-w-[960px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-5 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 font-semibold">Kategori</th>
                            <th class="px-4 py-3 font-semibold">Jumlah</th>
                            <th class="px-4 py-3 font-semibold">Kedaluwarsa</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="print-hide px-4 py-3 font-semibold">Tandai Selesai</th>
                            <th class="print-hide px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($products as $row): ?>
                            <?php
                            $productStatus = product_status($row['expiry_date'], $row['purchase_date'] ?? null);
                            $meta = status_meta($productStatus);
                            ?>
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <a href="product_show.php?id=<?= (int) $row['id'] ?>" class="block font-semibold text-slate-800 hover:text-pink-600">
                                        <?= e($row['name']) ?>
                                    </a>
                                    <span class="text-xs text-slate-400"><?= $row['brand'] ? e($row['brand']) : 'Tanpa merek' ?></span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600"><?= e($row['category']) ?></span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600"><?= (int) $row['quantity'] ?></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-slate-700"><?= e(format_date($row['expiry_date'])) ?></p>
                                    <p class="text-xs <?= e($meta['text']) ?>"><?= e(remaining_label($row['purchase_date'] ?? null, $row['expiry_date'])) ?></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset <?= e($meta['badge']) ?>">
                                        <span class="h-1.5 w-1.5 rounded-full <?= e($meta['dot']) ?>"></span>
                                        <?= e($meta['label']) ?>
                                    </span>
                                </td>
                                <td class="print-hide px-4 py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <form method="post" action="product_outcome.php" class="inline"
                                              data-confirm="Tandai &quot;<?= e($row['name']) ?>&quot; sebagai habis dipakai?">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <input type="hidden" name="outcome" value="used">
                                            <button type="submit" title="Tandai habis dipakai"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1.5 text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                                <i data-lucide="circle-check" class="h-3.5 w-3.5"></i> Habis
                                            </button>
                                        </form>
                                        <form method="post" action="product_outcome.php" class="inline"
                                              data-confirm="Tandai &quot;<?= e($row['name']) ?>&quot; sebagai terbuang?">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <input type="hidden" name="outcome" value="wasted">
                                            <button type="submit" title="Tandai terbuang"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2 py-1.5 text-[11px] font-semibold text-red-700 transition hover:bg-red-100">
                                                <i data-lucide="circle-x" class="h-3.5 w-3.5"></i> Terbuang
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="print-hide px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="product_show.php?id=<?= (int) $row['id'] ?>" title="Lihat detail"
                                           class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>
                                        <a href="product_edit.php?id=<?= (int) $row['id'] ?>" title="Edit"
                                           class="rounded-lg p-2 text-slate-400 transition hover:bg-pink-50 hover:text-pink-500">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>
                                        <form method="post" action="product_delete.php" data-confirm="Hapus produk &quot;<?= e($row['name']) ?>&quot;? Tindakan ini tidak bisa dibatalkan." class="inline">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button type="submit" title="Hapus"
                                                    class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600">
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
