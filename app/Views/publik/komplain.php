<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-forest-900 to-forest-700 text-white p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold mb-2">Portal Layanan Pelanggan</span>
            <h1 class="text-2xl font-extrabold">Komplain &amp; Bantuan Pesanan</h1>
            <p class="text-xs text-emerald-100/85 mt-1">Laporkan kendala barang, salah hitung, atau pengiriman langsung dari akun Anda tanpa harus menunggu balasan manual.</p>
        </div>
        <span class="px-4 py-2 rounded-2xl bg-white/10 border border-white/15 text-xs font-bold">
            Total Tiket Anda: <?= count($tickets ?? []) ?>
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Buat Tiket Komplain -->
        <form action="<?= site_url('komplain/kirim') ?>" method="post"
              class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 sm:p-6 space-y-4 shadow-xs h-fit text-xs">
            <?= csrf_field() ?>
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white flex items-center gap-2">
                <i class="bi bi-plus-circle-fill text-limebrand-600"></i>
                Buat Tiket Komplain Baru
            </h2>

            <div>
                <label class="block font-bold mb-1">Terkait Pesanan (Opsional)</label>
                <select name="pesanan_id" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">-- Tidak terkait invoice tertentu --</option>
                    <?php foreach ($orders ?? [] as $o): ?>
                        <option value="<?= (int) $o['id'] ?>">
                            <?= esc($o['kode_invoice']) ?> &middot; <?= rupiah($o['total']) ?> (<?= esc($o['status']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Kategori Keluhan</label>
                    <select name="kategori_masalah" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="Barang Kurang / Salah">Barang Kurang / Salah</option>
                        <option value="Kualitas Produk">Kualitas Produk</option>
                        <option value="Pengiriman">Pengiriman</option>
                        <option value="Pembayaran & Bon">Pembayaran &amp; Bon</option>
                        <option value="Layanan Warung">Layanan Warung</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">Prioritas</label>
                    <select name="prioritas" class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="normal">Normal</option>
                        <option value="tinggi">Tinggi</option>
                        <option value="mendesak">Mendesak</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">Judul Keluhan *</label>
                <input type="text" name="judul" required placeholder="Mis. Telur pecah 2 butir saat diantar"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>

            <div>
                <label class="block font-bold mb-1">Uraian Detail *</label>
                <textarea name="deskripsi" rows="4" required placeholder="Ceritakan kronologi dan barang yang terkendala agar tim warung bisa langsung menindaklanjuti..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition">
                Kirim Tiket Komplain
            </button>
        </form>

        <!-- Daftar Tiket Saya -->
        <div class="lg:col-span-7 space-y-4">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800">
                    <h2 class="text-base font-extrabold text-forest-900 dark:text-white">Riwayat Tiket Komplain Saya</h2>
                    <p class="text-xs text-slate-500 dark:text-emerald-300/70">Klik tiket untuk melihat percakapan dan membalas tanggapan dari tim CS Warung Kembar.</p>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($tickets)): ?>
                        <p class="p-8 text-center text-xs text-slate-500">Anda belum pernah mengajukan tiket komplain.</p>
                    <?php endif; ?>
                    <?php foreach ($tickets ?? [] as $t): ?>
                        <?php
                        $stColor = match ($t['status']) {
                            'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                            'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                            default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                        };
                        ?>
                        <a href="<?= site_url('komplain/' . (int) $t['id']) ?>" class="block p-4 hover:bg-forest-50/60 dark:hover:bg-forest-800/40 transition text-xs space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono font-bold text-forest-700 dark:text-limebrand-400"><?= esc($t['nomor_tiket']) ?></span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase <?= esc($stColor) ?>"><?= esc($t['status']) ?></span>
                            </div>
                            <p class="text-sm font-extrabold text-slate-900 dark:text-white"><?= esc($t['judul']) ?></p>
                            <p class="text-slate-500 dark:text-emerald-300/70 line-clamp-2"><?= esc($t['deskripsi']) ?></p>
                            <div class="flex flex-wrap items-center justify-between text-[11px] text-slate-400 pt-1">
                                <span><?= esc($t['kategori_masalah']) ?><?= ! empty($t['kode_invoice']) ? ' &middot; ' . esc($t['kode_invoice']) : '' ?></span>
                                <span>Diperbarui <?= esc(indo_date($t['updated_at'], true)) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
