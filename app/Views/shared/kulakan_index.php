<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix     = $routePrefix ?? 'admin';
$produkList = $produkList ?? [];
?>
<script>
function kulakanPage() {
    return {
        produkId: '',
        namaBarang: '',
        satuan: 'pcs',
        hargaSatuan: '',
        qty: 1,
        produkMap: <?= json_encode(array_column($produkList, null, 'id'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        onProdukPick() {
            const p = this.produkMap[this.produkId];
            if (p) {
                this.namaBarang = p.nmproduk;
                this.satuan = p.satuan || 'pcs';
                this.hargaSatuan = p.harga_beli > 0 ? p.harga_beli : Math.floor(p.harga * 0.8);
            }
        }
    };
}
</script>
<div class="space-y-6" x-data="kulakanPage()">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5">
            <p class="text-xs text-slate-500">Total Belanja Kulakan Periode Terpilih</p>
            <p class="text-2xl font-extrabold text-forest-900 dark:text-limebrand-400 mt-1"><?= rupiah($totalKulakan ?? 0) ?></p>
        </div>
        <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 flex flex-wrap items-end gap-2 text-xs">
            <div class="flex-1 min-w-28">
                <label class="block font-bold mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="<?= esc($dari ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div class="flex-1 min-w-28">
                <label class="block font-bold mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="<?= esc($sampai ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Filter</button>
        </form>
    </div>

    <!-- Form Input Kulakan -->
    <form action="<?= site_url($prefix . '/kulakan/simpan') ?>" method="post"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-xs">
        <?= csrf_field() ?>
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-sm"><i class="bi bi-truck mr-1.5"></i> Catat Belanja Stok (Kulakan)</h3>
            <span class="text-[11px] text-slate-400">Otomatis tambah stok produk &amp; catat pengeluaran Arus Kas</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block font-bold mb-1">Pilih Produk Katalog (opsional)</label>
                <select name="produk_id" x-model="produkId" @change="onProdukPick()"
                        class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">— Barang Kulakan Umum —</option>
                    <?php foreach ($produkList as $pr): ?>
                        <option value="<?= (int) $pr['id'] ?>"><?= esc($pr['nmproduk']) ?> (Stok: <?= (int) $pr['stok'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Nama Barang *</label>
                <input type="text" name="nama_barang" x-model="namaBarang" required placeholder="Nama barang kulakan"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Supplier / Agen</label>
                <input type="text" name="supplier" value="" placeholder="Nama agen / grosir"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Kulakan</label>
                <input type="date" name="tanggal_kulakan" value="<?= date('Y-m-d') ?>"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Jumlah (Qty) *</label>
                <input type="number" name="qty" x-model.number="qty" min="1" required
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Satuan</label>
                <select name="satuan" x-model="satuan" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <?php foreach (($satuanList ?? []) as $sat): ?>
                        <option value="<?= esc($sat) ?>"><?= esc($sat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Harga Beli Satuan (Rp) *</label>
                <input type="number" name="harga_satuan" x-model.number="hargaSatuan" min="100" required placeholder="15000"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Expired Baru (opsional)</label>
                <input type="date" name="tanggal_expired_baru"
                       class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <input type="text" name="catatan" placeholder="Catatan kulakan..." class="flex-1 min-w-56 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                Simpan Kulakan (Total: Rp <span x-text="Number((qty || 0) * (hargaSatuan || 0)).toLocaleString('id-ID')"></span>)
            </button>
        </div>
    </form>

    <!-- Tabel Riwayat Kulakan -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Barang</th>
                        <th class="px-4 py-3 text-left">Supplier</th>
                        <th class="px-4 py-3 text-right">Qty</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Total Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($kulakanList)): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada catatan kulakan pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($kulakanList as $k): ?>
                            <tr>
                                <td class="px-4 py-3 font-extrabold whitespace-nowrap"><?= esc($k['kode_kulakan']) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap"><?= esc(indo_date($k['tanggal_kulakan'])) ?></td>
                                <td class="px-4 py-3 font-bold min-w-[180px]"><?= esc($k['nama_barang']) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap"><?= is_toko_field_filled($k['supplier'] ?? '') ? esc($k['supplier']) : '-' ?></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap"><?= (int) $k['qty'] ?> <?= esc($k['satuan']) ?></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap"><?= rupiah($k['harga_satuan']) ?></td>
                                <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap text-rose-600 dark:text-rose-400"><?= rupiah($k['total_biaya']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
