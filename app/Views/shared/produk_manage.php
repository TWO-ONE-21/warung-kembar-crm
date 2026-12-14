<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix       = $routePrefix ?? 'admin';
$filterAktif  = $filterAktif ?? 'semua';
$katAktif     = $kategoriAktif ?? 'semua';
?>
<div class="space-y-5" x-data="{
    showModal: false,
    editId: null,
    formAction: '<?= site_url($prefix . '/produk/simpan') ?>',
    kdproduk: '',
    nmproduk: '',
    kategori: 'Sembako',
    satuan: 'pcs',
    harga_beli: 0,
    harga: 0,
    stok: 10,
    min_stok: 5,
    tanggal_expired: '',
    deskripsi: '',
    aktif: 'Y',
    openAdd() {
        this.editId = null;
        this.formAction = '<?= site_url($prefix . '/produk/simpan') ?>';
        this.kdproduk = '';
        this.nmproduk = '';
        this.kategori = 'Sembako';
        this.satuan = 'pcs';
        this.harga_beli = 0;
        this.harga = 0;
        this.stok = 10;
        this.min_stok = 5;
        this.tanggal_expired = '';
        this.deskripsi = '';
        this.aktif = 'Y';
        this.showModal = true;
    },
    openEdit(p) {
        this.editId = p.id;
        this.formAction = '<?= site_url($prefix . '/produk/update/') ?>' + p.id;
        this.kdproduk = p.kdproduk || '';
        this.nmproduk = p.nmproduk || '';
        this.kategori = p.kategori || 'Sembako';
        this.satuan = p.satuan || 'pcs';
        this.harga_beli = p.harga_beli || 0;
        this.harga = p.harga || 0;
        this.stok = p.stok || 0;
        this.min_stok = p.min_stok || 5;
        this.tanggal_expired = p.tanggal_expired || '';
        this.deskripsi = p.deskripsi || '';
        this.aktif = p.aktif || 'Y';
        this.showModal = true;
    }
}">
    <!-- Filter & Tombol Tambah -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <?php foreach ([
                'semua'     => 'Semua Produk',
                'low_stock' => 'Stok Menipis',
                'expired'   => 'Segera / Sudah Expired',
                'nonaktif'  => 'Nonaktif',
            ] as $fk => $fl): ?>
                <a href="<?= site_url($prefix . '/produk?filter=' . $fk . '&kategori=' . urlencode($katAktif)) ?>"
                   class="px-3.5 py-2 rounded-xl font-bold transition <?= $filterAktif === $fk
                       ? 'bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900'
                       : 'bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800' ?>">
                    <?= esc($fl) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <button type="button" @click="openAdd()"
                class="px-4 py-2.5 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-plus-circle-fill mr-1"></i> Tambah Produk Baru
        </button>
    </div>

    <!-- Search Bar -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 flex flex-wrap gap-3 text-xs">
        <input type="hidden" name="filter" value="<?= esc($filterAktif) ?>">
        <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama produk atau kode..."
               class="flex-1 min-w-48 px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        <select name="kategori" class="px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <option value="semua">Semua Kategori</option>
            <?php foreach (($kategoriList ?? []) as $kat): ?>
                <option value="<?= esc($kat) ?>" <?= $katAktif === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Cari</button>
    </form>

    <!-- Tabel Produk -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-right">Harga Beli / Jual</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-4 py-3 text-left">Kedaluwarsa (Exp)</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($produkList)): ?>
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada produk yang cocok.</td></tr>
                    <?php else: ?>
                        <?php foreach ($produkList as $p): ?>
                            <?php
                            $exp     = expired_status_badge($p['tanggal_expired'] ?? null);
                            $lowStok = (int) $p['stok'] <= (int) ($p['min_stok'] ?? 5);
                            ?>
                            <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                                <td class="px-4 py-3 min-w-[220px]">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= esc(produk_img_url($p['gambar'] ?? '')) ?>" alt="" class="w-11 h-11 rounded-xl object-cover shrink-0">
                                        <div>
                                            <p class="font-extrabold"><?= esc($p['nmproduk']) ?></p>
                                            <p class="text-[11px] text-slate-400 whitespace-nowrap"><?= esc($p['kdproduk']) ?> &middot; <?= ($p['aktif'] ?? 'Y') === 'Y' ? 'Aktif' : 'Nonaktif' ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-semibold whitespace-nowrap"><?= esc($p['kategori']) ?></td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <p class="font-extrabold text-forest-900 dark:text-limebrand-400"><?= rupiah($p['harga']) ?> / <?= esc($p['satuan']) ?></p>
                                    <p class="text-[11px] text-slate-400">Modal: <?= rupiah($p['harga_beli'] ?? 0) ?></p>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-extrabold <?= $lowStok ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' ?>">
                                        <?= (int) $p['stok'] ?> <?= esc($p['satuan']) ?>
                                    </span>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Min: <?= (int) $p['min_stok'] ?></p>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold <?= $exp['tone'] === 'danger' ? 'bg-rose-600 text-white' : ($exp['tone'] === 'warning' ? 'bg-amber-300 text-forest-950' : 'bg-slate-100 text-slate-700 dark:bg-forest-800 dark:text-emerald-200') ?>">
                                        <?= esc($exp['label']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-3">
                                        <button type="button"
                                                data-item="<?= esc(json_encode($p), 'attr') ?>"
                                                @click="openEdit(JSON.parse($el.dataset.item))"
                                                class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Edit</button>
                                        <form action="<?= site_url($prefix . '/produk/hapus/' . (int) $p['id']) ?>" method="post" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="font-bold text-rose-600 dark:text-rose-400 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah / Edit Produk -->
    <div x-show="showModal" x-cloak x-transition class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4 overflow-y-auto">
        <form :action="formAction" method="post" enctype="multipart/form-data" @click.outside="showModal = false"
              class="w-full max-w-2xl rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 p-6 space-y-4 text-xs shadow-2xl">
            <?= csrf_field() ?>
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-forest-800 pb-3">
                <h3 class="font-extrabold text-base" x-text="editId ? 'Edit Data Produk' : 'Tambah Produk Warung Kembar'"></h3>
                <button type="button" @click="showModal = false" class="p-1 text-slate-400 hover:text-rose-500"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Kode Produk</label>
                    <input type="text" name="kdproduk" x-model="kdproduk" placeholder="Otomatis jika kosong (WKB-xxx)"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Nama Produk *</label>
                    <input type="text" name="nmproduk" x-model="nmproduk" required
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Kategori *</label>
                    <select name="kategori" x-model="kategori" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <?php foreach (($kategoriList ?? []) as $kat): ?>
                            <option value="<?= esc($kat) ?>"><?= esc($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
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
                    <label class="block font-bold mb-1">Harga Kulakan / Modal (Rp)</label>
                    <input type="number" name="harga_beli" x-model="harga_beli" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Harga Jual (Rp) *</label>
                    <input type="number" name="harga" x-model="harga" min="100" required
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Stok Saat Ini *</label>
                    <input type="number" name="stok" x-model="stok" min="0" required
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Batas Minimum Stok (Alert)</label>
                    <input type="number" name="min_stok" x-model="min_stok" min="0"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Tanggal Kedaluwarsa (Expired)</label>
                    <input type="date" name="tanggal_expired" x-model="tanggal_expired"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Status Katalog</label>
                    <select name="aktif" x-model="aktif" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="Y">Aktif (Tampil di Toko)</option>
                        <option value="N">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">Foto Produk (JPG/PNG/WEBP/SVG, maks 3MB)</label>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,.svg"
                       class="block w-full file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:font-bold file:bg-forest-900 file:text-limebrand-400">
            </div>

            <div>
                <label class="block font-bold mb-1">Deskripsi Produk</label>
                <textarea name="deskripsi" x-model="deskripsi" rows="2" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="showModal = false" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-forest-700 font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
