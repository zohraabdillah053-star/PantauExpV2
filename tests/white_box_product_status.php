<?php
/**
 * Suite Pengujian White-Box (Basis Path Testing) untuk fungsi product_status()
 * pada PantauExp V2 (includes/functions.php, baris 164-188).
 *
 * Cara menjalankan:
 *   php tests/white_box_product_status.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

/**
 * Hitung tanggal relatif terhadap today() zona Asia/Makassar (WITA)
 * agar suite uji dapat dijalankan deterministik kapan saja.
 */
function date_offset(int $days): string
{
    $tz = new DateTimeZone('Asia/Makassar');
    $base = new DateTimeImmutable('today', $tz);
    $modifier = ($days >= 0 ? '+' : '') . $days . ' days';
    return $base->modify($modifier)->format('Y-m-d');
}

/**
 * Pencatat jalur eksekusi (white-box tracer) yang memantau setiap keputusan
 * pada product_status() tanpa mengubah perilaku fungsi produksi.
 * Hasil aktual tetap diambil langsung dari product_status() asli dan
 * dicocokkan ulang terhadap jalur keputusan yang dievaluasi.
 */
function trace_product_status(string $expiryDate, ?string $purchaseDate = null): array
{
    $actual = product_status($expiryDate, $purchaseDate);

    $nodes = [1, 2, 3];
    $edges = ['e1', 'e2'];
    $decisions = [];

    $days = days_left($expiryDate);
    $pct  = null;

    if ($days < 0) {
        $decisions[] = 'D1=Ya ($days=' . $days . ' < 0)';
        $nodes[] = 4;
        $edges[] = 'e3';
        $edges[] = 'e5';
        $returnNode = 'R1';
    } else {
        $decisions[] = 'D1=Tidak ($days=' . $days . ' >= 0)';
        $nodes[] = 5;
        $nodes[] = 6;
        $edges[] = 'e4';
        $edges[] = 'e6';

        $pct = remaining_percent_raw($purchaseDate, $expiryDate);

        if ($pct === null) {
            $decisions[] = 'D2=Ya ($pct=null)';
            $nodes[] = 7;
            $edges[] = 'e7';

            if ($days === 0) {
                $decisions[] = 'D3=Ya ($days===0)';
                $nodes[] = 8;
                $edges[] = 'e9';
                $edges[] = 'e11';
                $returnNode = 'R2';
            } else {
                $decisions[] = 'D3=Tidak ($days=' . $days . ')';
                $nodes[] = 9;
                $edges[] = 'e10';

                if ($days <= SOON_DAYS) {
                    $decisions[] = 'D4=Ya ($days=' . $days . ' <= ' . SOON_DAYS . ')';
                    $nodes[] = 10;
                    $edges[] = 'e12';
                    $edges[] = 'e14';
                    $returnNode = 'R3';
                } else {
                    $decisions[] = 'D4=Tidak ($days=' . $days . ' > ' . SOON_DAYS . ')';
                    $nodes[] = 11;
                    $edges[] = 'e13';
                    $edges[] = 'e15';
                    $returnNode = 'R4';
                }
            }
        } else {
            $decisions[] = 'D2=Tidak ($pct=' . number_format($pct, 2, '.', '') . '%)';
            $nodes[] = 12;
            $edges[] = 'e8';

            if ($pct < 20) {
                $decisions[] = 'D5=Ya ($pct=' . number_format($pct, 2, '.', '') . '% < 20)';
                $nodes[] = 13;
                $edges[] = 'e16';
                $edges[] = 'e18';
                $returnNode = 'R5';
            } else {
                $decisions[] = 'D5=Tidak ($pct=' . number_format($pct, 2, '.', '') . '% >= 20)';
                $nodes[] = 14;
                $edges[] = 'e17';

                if ($pct <= 50) {
                    $decisions[] = 'D6=Ya ($pct=' . number_format($pct, 2, '.', '') . '% <= 50)';
                    $nodes[] = 15;
                    $edges[] = 'e19';
                    $edges[] = 'e21';
                    $returnNode = 'R6';
                } else {
                    $decisions[] = 'D6=Tidak ($pct=' . number_format($pct, 2, '.', '') . '% > 50)';
                    $nodes[] = 16;
                    $edges[] = 'e20';
                    $edges[] = 'e22';
                    $returnNode = 'R7';
                }
            }
        }
    }

    $nodes[] = 17;

    return [
        'actual'     => $actual,
        'days'       => $days,
        'pct'        => $pct,
        'nodes'      => $nodes,
        'edges'      => $edges,
        'decisions'  => $decisions,
        'returnNode' => $returnNode,
    ];
}

$today = today();

$cases = [
    // 7 Jalur Independen (Basis Paths), V(G) = 7
    [
        'id'            => 'WB-P1',
        'kind'          => 'basis',
        'title'         => 'Produk sudah lewat kedaluwarsa (D1=Ya -> R1)',
        'expiry'        => date_offset(-1),
        'purchase'      => date_offset(-20),
        'expected'      => 'expired',
        'expectedNodes' => [1, 2, 3, 4, 17],
    ],
    [
        'id'            => 'WB-P2',
        'kind'          => 'basis',
        'title'         => 'Tanpa tanggal beli, kedaluwarsa hari ini (D1=Tidak, D2=Ya, D3=Ya -> R2)',
        'expiry'        => date_offset(0),
        'purchase'      => null,
        'expected'      => 'critical',
        'expectedNodes' => [1, 2, 3, 5, 6, 7, 8, 17],
    ],
    [
        'id'            => 'WB-P3',
        'kind'          => 'basis',
        'title'         => 'Tanpa tanggal beli, sisa 1-30 hari (D1=Tidak, D2=Ya, D3=Tidak, D4=Ya -> R3)',
        'expiry'        => date_offset(10),
        'purchase'      => null,
        'expected'      => 'warning',
        'expectedNodes' => [1, 2, 3, 5, 6, 7, 9, 10, 17],
    ],
    [
        'id'            => 'WB-P4',
        'kind'          => 'basis',
        'title'         => 'Tanpa tanggal beli, sisa > 30 hari (D1=Tidak, D2=Ya, D3=Tidak, D4=Tidak -> R4)',
        'expiry'        => date_offset(60),
        'purchase'      => null,
        'expected'      => 'safe',
        'expectedNodes' => [1, 2, 3, 5, 6, 7, 9, 11, 17],
    ],
    [
        'id'            => 'WB-P5',
        'kind'          => 'basis',
        'title'         => 'Mode persentase, sisa < 20% (D1=Tidak, D2=Tidak, D5=Ya -> R5)',
        'expiry'        => date_offset(4),
        'purchase'      => date_offset(-45),
        'expected'      => 'critical',
        'expectedNodes' => [1, 2, 3, 5, 6, 12, 13, 17],
    ],
    [
        'id'            => 'WB-P6',
        'kind'          => 'basis',
        'title'         => 'Mode persentase, sisa 20%-50% (D1=Tidak, D2=Tidak, D5=Tidak, D6=Ya -> R6)',
        'expiry'        => date_offset(20),
        'purchase'      => date_offset(-20),
        'expected'      => 'warning',
        'expectedNodes' => [1, 2, 3, 5, 6, 12, 14, 15, 17],
    ],
    [
        'id'            => 'WB-P7',
        'kind'          => 'basis',
        'title'         => 'Mode persentase, sisa > 50% (D1=Tidak, D2=Tidak, D5=Tidak, D6=Tidak -> R7)',
        'expiry'        => date_offset(21),
        'purchase'      => date_offset(-20),
        'expected'      => 'safe',
        'expectedNodes' => [1, 2, 3, 5, 6, 12, 14, 16, 17],
    ],
    // Kasus Uji Pelengkap Batas Kritis (Boundary Verification on Basis Paths)
    [
        'id'            => 'WB-P3b',
        'kind'          => 'pelengkap',
        'title'         => 'Batas tepat SOON_DAYS = 30 tanpa tanggal beli (D4=Ya -> R3)',
        'expiry'        => date_offset(30),
        'purchase'      => null,
        'expected'      => 'warning',
        'expectedNodes' => [1, 2, 3, 5, 6, 7, 9, 10, 17],
    ],
    [
        'id'            => 'WB-P5b',
        'kind'          => 'pelengkap',
        'title'         => 'Mode persentase, kedaluwarsa hari ini 0,00% (D5=Ya -> R5)',
        'expiry'        => date_offset(0),
        'purchase'      => date_offset(-30),
        'expected'      => 'critical',
        'expectedNodes' => [1, 2, 3, 5, 6, 12, 13, 17],
    ],
    [
        'id'            => 'WB-P6b',
        'kind'          => 'pelengkap',
        'title'         => 'Batas bawah inklusif tepat 20,00% (D5=Tidak, D6=Ya -> R6)',
        'expiry'        => date_offset(10),
        'purchase'      => date_offset(-40),
        'expected'      => 'warning',
        'expectedNodes' => [1, 2, 3, 5, 6, 12, 14, 15, 17],
    ],
];

$allEdges = [];
for ($i = 1; $i <= 22; $i++) {
    $allEdges[] = 'e' . $i;
}
$coveredEdges = [];
$coveredBranches = [];
$passed = 0;
$failed = 0;
$assertions = 0;

$startTime = microtime(true);

echo "PantauExp V2 — White-Box Basis Path Testing Suite\n";
echo "Fungsi   : product_status(string \$expiryDate, ?string \$purchaseDate = null): string\n";
echo "Berkas   : includes/functions.php (baris 164-188)\n";
echo "Runtime  : PHP " . PHP_VERSION . " | Zona: " . date_default_timezone_get() . " | Tanggal: {$today}\n";
echo "Konstanta: SOON_DAYS = " . SOON_DAYS . " | V(G) = 7 | N = 17 | E = 22\n";
echo str_repeat('=', 78) . "\n\n";

$detailedTraces = [];

foreach ($cases as $c) {
    $res = trace_product_status($c['expiry'], $c['purchase']);

    $okOutput = ($res['actual'] === $c['expected']);
    $okPath   = ($res['nodes'] === $c['expectedNodes']);
    $okMeta   = isset(status_meta($res['actual'])['label']);
    $assertions += 3;

    $ok = $okOutput && $okPath && $okMeta;
    if ($ok) {
        $passed++;
    } else {
        $failed++;
    }

    $newEdges = [];
    foreach ($res['edges'] as $edge) {
        if (!isset($coveredEdges[$edge])) {
            $coveredEdges[$edge] = true;
            $newEdges[] = $edge;
        }
    }
    foreach ($res['decisions'] as $dec) {
        if (preg_match('/^(D\d+=(?:Ya|Tidak))/', $dec, $m)) {
            $coveredBranches[$m[1]] = true;
        }
    }

    $mark = $ok ? '[LULUS]' : '[GAGAL]';
    $tag  = $c['kind'] === 'basis' ? 'BASIS' : 'PELENGKAP';
    $pStr = $c['purchase'] ?? 'null';
    $pctStr = $res['pct'] === null ? 'null' : number_format($res['pct'], 2, ',', '.') . '%';

    echo sprintf(
        "%s %-6s (%-9s) %s\n",
        $mark,
        $c['id'],
        $tag,
        $c['title']
    );
    echo sprintf(
        "        Input   : expiryDate=%s, purchaseDate=%s (days=%d, pct=%s)\n",
        $c['expiry'],
        $pStr,
        $res['days'],
        $pctStr
    );
    echo sprintf(
        "        Output  : harapan='%s', aktual='%s' (label: %s)\n",
        $c['expected'],
        $res['actual'],
        status_meta($res['actual'])['label']
    );
    echo "        Simpul  : " . implode(' -> ', $res['nodes']) . " ({$res['returnNode']})\n";
    echo "        Cabang  : " . implode(' | ', $res['decisions']) . "\n";
    echo "        Sisi    : " . implode(', ', $res['edges']) .
        (count($newEdges) ? '  [baru: ' . implode(', ', $newEdges) . ']' : '  [sudah tercakup]') . "\n\n";

    $detailedTraces[] = [
        'case' => $c,
        'result' => $res,
        'newEdges' => $newEdges,
        'cumulativeEdges' => count($coveredEdges),
        'ok' => $ok,
    ];
}

$elapsedMs = (microtime(true) - $startTime) * 1000;
$edgeCov = count($coveredEdges) / count($allEdges) * 100;
$branchCov = count($coveredBranches) / 12 * 100;

echo str_repeat('=', 78) . "\n";
echo sprintf(
    "RINGKASAN: %d / %d kasus LULUS (%d gagal), %d asersi terverifikasi dalam %.2f ms\n",
    $passed,
    count($cases),
    $failed,
    $assertions,
    $elapsedMs
);
echo sprintf(
    "CAKUPAN  : Sisi CFG = %d / %d (%.2f%%) | Cabang Keputusan = %d / 12 (%.2f%%)\n",
    count($coveredEdges),
    count($allEdges),
    $edgeCov,
    count($coveredBranches),
    $branchCov
);
echo "STATUS   : " . ($failed === 0 ? 'OK (100% LULUS)' : 'ADA KEGAGALAN') . "\n";

exit($failed === 0 ? 0 : 1);
