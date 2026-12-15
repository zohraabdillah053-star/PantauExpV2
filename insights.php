<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle  = 'Kebiasaan Belanja';
$activePage = 'insights';

$monthKey     = substr(today(), 0, 7);
$monthLabel   = month_label($monthKey);
$summary      = get_month_summary($monthKey);
$topWasted    = get_top_wasted(3);
$historyCount = outcome_history_count();

require __DIR__ . '/includes/header.php';
?>

<div class="animate-fade-up space-y-6">

    <?php if ($historyCount > 0): ?>
        <div class="print-hide flex flex-wrap items-center justify-end gap-2">
            <a href="export.php?type=habits" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                <i data-lucide="download" class="h-4 w-4"></i>
                Unduh CSV
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                <i data-lucide="printer" class="h-4 w-4"></i>
                Cetak
            </button>
        </div>
    <?php endif; ?>

    <?php if ($historyCount === 0): ?>

        <!-- Riwayat masih kosong -->
        <section class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-16 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-pink-50 text-pink-500">
                <i data-lucide="package-x" class="h-7 w-7"></i>
            </span>
            <p class="mt-4 text-sm font-semibold text-slate-700">Riwayat masih kosong</p>
            <p class="mt-1 max-w-md text-xs text-slate-400">
                Mulai tandai barang yang habis dipakai atau terbuang di halaman Produk.
                Setelah beberapa minggu, ringkasan kebiasaan belanja Anda akan muncul di sini.
            </p>
            <a href="products.php" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-pink-500 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-600">
                <i data-lucide="package" class="h-4 w-4"></i>
                Buka Daftar Produk
            </a>
        </section>

    <?php else: ?>

        <!-- Ringkasan bulan ini -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-pink-50 text-pink-500">
                    <i data-lucide="chart-column" class="h-5 w-5"></i>
                </span>
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Perbandingan <?= e($monthLabel) ?></h2>
                    <p class="mt-0.5 text-sm text-slate-500">Berapa banyak barang yang habis terpakai dibanding yang terbuang.</p>
                </div>
            </div>

            <?php if ($summary['total'] === 0): ?>
                <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                    Belum ada barang yang ditandai selesai bulan ini.
                    <a href="products.php" class="font-semibold text-pink-500 hover:text-pink-600">Tandai barang yang habis atau terbuang</a>
                    agar ringkasan bulan ini terisi.
                </div>
            <?php else: ?>
                <p class="mt-5 text-lg font-bold text-slate-900">
                    Bulan ini <?= (int) $summary['pct_used'] ?>% habis terpakai, <?= (int) $summary['pct_wasted'] ?>% terbuang.
                </p>

                <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-slate-100">
                    <?php if ($summary['pct_used'] > 0): ?>
                        <div class="h-full bg-emerald-500" style="width: <?= (int) $summary['pct_used'] ?>%"></div>
                    <?php endif; ?>
                    <?php if ($summary['pct_wasted'] > 0): ?>
                        <div class="h-full bg-red-500" style="width: <?= (int) $summary['pct_wasted'] ?>%"></div>
                    <?php endif; ?>
                </div>

                <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Habis dipakai: <?= (int) $summary['used'] ?> barang (<?= (int) $summary['pct_used'] ?>%)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-red-500"></span>
                        Terbuang: <?= (int) $summary['wasted'] ?> barang (<?= (int) $summary['pct_wasted'] ?>%)
                    </span>
                </div>
            <?php endif; ?>
        </section>

        <!-- Tiga barang paling sering terbuang -->
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-start gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-500">
                    <i data-lucide="trash-2" class="h-5 w-5"></i>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Paling Sering Terbuang</h2>
                    <p class="text-xs text-slate-400">Tiga barang yang paling sering Anda buang.</p>
                </div>
            </div>

            <?php if (!$topWasted): ?>
                <div class="px-6 py-10 text-center text-sm text-slate-400">
                    Belum ada barang yang ditandai terbuang.
                </div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($topWasted as $index => $item): ?>
                        <li class="flex items-start gap-3 px-4 py-4 sm:px-6">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-500">
                                <?= $index + 1 ?>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-800"><?= e($item['name']) ?></p>
                                <p class="mt-0.5 text-xs text-slate-500">Sudah <?= (int) $item['count'] ?> kali terbuang.</p>
                                <?php if ($item['count'] >= 2): ?>
                                    <p class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-700">
                                        <i data-lucide="lightbulb" class="h-3.5 w-3.5 shrink-0"></i>
                                        <?= e($item['name']) ?> sudah <?= (int) $item['count'] ?> kali terbuang, pertimbangkan beli lebih sedikit.
                                    </p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
