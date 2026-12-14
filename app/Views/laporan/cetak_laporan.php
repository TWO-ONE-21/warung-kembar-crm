<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Penjualan & Keuangan') ?></title>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif; color: #0B130F; background: #F4F6F5; margin: 0; padding: 24px; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; border: 1px solid #D1FAE5; border-radius: 18px; padding: 28px; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #051C12; padding-bottom: 14px; margin-bottom: 18px; }
        h1 { font-size: 20px; margin: 0 0 4px; color: #051C12; }
        .muted { font-size: 12px; color: #64748B; margin: 2px 0; }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .card { border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px; background: #F8FAFC; }
        .card small { display: block; font-size: 10px; text-transform: uppercase; color: #64748B; font-weight: 700; }
        .card strong { font-size: 15px; color: #051C12; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
        th, td { border-bottom: 1px solid #E2E8F0; padding: 8px 6px; text-align: left; }
        th { background: #F4F6F5; text-transform: uppercase; font-size: 10px; color: #072F1F; }
        .right { text-align: right; }
        .actions { max-width: 960px; margin: 0 auto 12px; display: flex; justify-content: flex-end; }
        .btn { background: #051C12; color: #B4F105; border: none; border-radius: 10px; padding: 9px 18px; font-weight: 700; font-size: 12px; cursor: pointer; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: none; padding: 0; } .actions { display: none; } }
    </style>
</head>
<body>
<?php
$p   = $profil ?? toko_profil();
$rep = $report ?? [];
$kas = $kasSummary ?? [];
$hut = $hutangSummary ?? [];
?>
<div class="actions">
    <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<div class="sheet">
    <div class="head">
        <div>
            <h1><?= esc($p['nama_toko'] ?? 'Warung Kembar') ?> — Laporan Penjualan &amp; Keuangan</h1>
            <?php
            $lapMeta = [];
            if (is_toko_field_filled($p['nama_pemilik'] ?? '')) {
                $lapMeta[] = 'Pemilik: ' . esc($p['nama_pemilik']);
            }
            if (is_toko_field_filled($p['alamat'] ?? '')) {
                $lapMeta[] = 'Alamat: ' . esc($p['alamat']);
            }
            ?>
            <?php if (! empty($lapMeta)): ?>
                <p class="muted"><?= implode(' &bull; ', $lapMeta) ?></p>
            <?php endif; ?>
        </div>
        <div class="right">
            <strong style="font-size:13px;">Periode: <?= esc(indo_date($startDate)) ?> s/d <?= esc(indo_date($endDate)) ?></strong>
            <p class="muted">Channel: <?= strtoupper(esc($channel ?? 'all')) ?> &bull; Dicetak: <?= date('d/m/Y H:i') ?></p>
        </div>
    </div>

    <div class="cards">
        <div class="card"><small>Omzet Penjualan Netto</small><strong><?= rupiah($rep['total_netto'] ?? 0) ?></strong></div>
        <div class="card"><small>Total Pemasukan Kas</small><strong><?= rupiah($kas['total_masuk'] ?? 0) ?></strong></div>
        <div class="card"><small>Pengeluaran Kulakan &amp; Ops</small><strong><?= rupiah($kas['total_keluar'] ?? 0) ?></strong></div>
        <div class="card"><small>Uang Tertahan di Bon</small><strong><?= rupiah($hut['total_sisa_hutang'] ?? 0) ?></strong></div>
    </div>

    <p class="muted" style="margin-bottom:14px;"><strong>Estimasi Laba / Saldo Kas Bersih Periode Ini:</strong> <?= rupiah($kas['saldo_bersih'] ?? 0) ?> &bull; <strong>Target Bulanan:</strong> <?= rupiah($monthTarget ?? 0) ?></p>

    <h3 style="font-size:14px; margin:16px 0 6px;">Rincian Transaksi Selesai (<?= (int) ($rep['count'] ?? 0) ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Channel / Bayar</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($rep['orders'] ?? []) as $o): ?>
                <tr>
                    <td><strong><?= esc($o['kode_invoice']) ?></strong></td>
                    <td><?= esc(indo_date($o['created_at'], true)) ?></td>
                    <td><?= esc($o['nama_pelanggan']) ?></td>
                    <td><?= strtoupper(esc($o['channel'])) ?> / <?= esc(metode_bayar_label($o['pembayaran'])) ?></td>
                    <td class="right"><strong><?= rupiah($o['total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
