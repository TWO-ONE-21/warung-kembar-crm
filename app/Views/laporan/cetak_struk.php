<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Struk Pembelian — Warung Kembar') ?></title>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif; color: #0B130F; background: #F4F6F5; margin: 0; padding: 24px; }
        .sheet { max-width: 700px; margin: 0 auto; background: #FFFFFF; border: 1px solid #D1FAE5; border-radius: 20px; padding: 28px; box-shadow: 0 12px 32px rgba(5, 28, 18, 0.06); }
        .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #051C12; padding-bottom: 16px; margin-bottom: 18px; gap: 16px; }
        .brand { font-size: 20px; font-weight: 800; color: #051C12; margin: 0 0 4px; }
        .muted { color: #64748B; font-size: 12px; margin: 2px 0; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #B4F105; color: #051C12; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 13px; }
        th, td { border-bottom: 1px solid #E2E8F0; padding: 9px 6px; text-align: left; }
        th { color: #072F1F; font-size: 11px; text-transform: uppercase; background: #F4F6F5; }
        .right { text-align: right; }
        .totals { margin-top: 16px; margin-left: auto; max-width: 290px; font-size: 13px; }
        .totals div { display: flex; justify-content: space-between; padding: 4px 0; }
        .grand { border-top: 2px solid #051C12; margin-top: 8px; padding-top: 8px !important; font-size: 16px; font-weight: 800; color: #051C12; }
        .actions { max-width: 700px; margin: 0 auto 14px; display: flex; justify-content: flex-end; gap: 8px; }
        .btn { background: #051C12; color: #B4F105; border: none; border-radius: 12px; padding: 9px 18px; font-weight: 700; font-size: 12px; cursor: pointer; text-decoration: none; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: none; box-shadow: none; padding: 0; } .actions { display: none; } }
    </style>
</head>
<body>
<?php
$p   = $profil ?? toko_profil();
$inv = $pesanan['kode_invoice'] ?: ('#' . $pesanan['id']);
$stBayar = ($pesanan['status_bayar'] ?? 'unpaid') === 'paid'
    ? 'Lunas'
    : (($pesanan['status_bayar'] ?? '') === 'bon' ? 'Masuk Buku Bon' : 'Belum Lunas');
?>
<div class="actions">
    <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
</div>
<div class="sheet">
    <div class="top">
        <div>
            <h1 class="brand"><?= esc($p['nama_toko'] ?? 'Warung Kembar') ?></h1>
            <?php
            $strukMeta = [];
            if (is_toko_field_filled($p['nama_pemilik'] ?? '')) {
                $strukMeta[] = 'Pemilik: ' . esc($p['nama_pemilik']);
            }
            if (is_toko_field_filled($p['no_wa'] ?? '')) {
                $strukMeta[] = 'WA: ' . esc($p['no_wa']);
            }
            ?>
            <?php if (! empty($strukMeta)): ?>
                <p class="muted"><?= implode(' &bull; ', $strukMeta) ?></p>
            <?php endif; ?>
            <?php if (is_toko_field_filled($p['alamat'] ?? '')): ?>
                <p class="muted"><?= esc($p['alamat']) ?></p>
            <?php endif; ?>
        </div>
        <div class="right">
            <div style="font-weight:800; font-size:15px;"><?= esc($inv) ?></div>
            <p class="muted"><?= esc(indo_date($pesanan['created_at'], true)) ?></p>
            <span class="badge"><?= esc($pesanan['status']) ?></span>
        </div>
    </div>

    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px; font-size:13px;">
        <div>
            <strong>Pelanggan:</strong> <?= esc($pesanan['nama_pelanggan'] ?: ($pesanan['member_nama'] ?? 'Pembeli Langsung')) ?><br>
            <span class="muted"><?= esc($pesanan['alamat'] ?: '-') ?></span>
        </div>
        <div class="right">
            <strong>Pembayaran:</strong> <?= esc(metode_bayar_label($pesanan['pembayaran'])) ?><br>
            <span class="muted">Status Bayar: <?= esc($stBayar) ?></span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Harga</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (($pesanan['items'] ?? []) as $it): ?>
                <tr>
                    <td><?= esc($it['nmproduk']) ?></td>
                    <td class="right"><?= rupiah($it['harga']) ?></td>
                    <td class="right"><?= (int) $it['qty'] ?></td>
                    <td class="right"><strong><?= rupiah((int) ($it['subtotal_item'] ?: ((int) $it['harga'] * (int) $it['qty']))) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <div><span>Subtotal</span><span><?= rupiah($pesanan['subtotal']) ?></span></div>
        <?php if ((int) $pesanan['diskon'] > 0): ?>
            <div><span>Diskon <?= esc($pesanan['kode_kupon'] ?: '') ?></span><span>-<?= rupiah($pesanan['diskon']) ?></span></div>
        <?php endif; ?>
        <?php if ((int) $pesanan['poin_dipakai'] > 0): ?>
            <div><span>Potongan Poin</span><span>-<?= rupiah((int) $pesanan['poin_dipakai'] * \App\Models\PesananModel::NILAI_POIN) ?></span></div>
        <?php endif; ?>
        <?php if ((int) ($pesanan['ongkir'] ?? 0) > 0): ?>
            <div><span>Ongkos Kirim</span><span><?= rupiah($pesanan['ongkir']) ?></span></div>
        <?php endif; ?>
        <div class="grand"><span>Total</span><span><?= rupiah($pesanan['total']) ?></span></div>
    </div>

    <p class="muted" style="margin-top:24px; text-align:center;">Terima kasih telah berbelanja di <?= esc($p['nama_toko'] ?? 'Warung Kembar') ?>.</p>
</div>
</body>
</html>
