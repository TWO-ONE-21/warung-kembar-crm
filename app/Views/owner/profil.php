<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$p         = $profil ?? toko_profil();
$banks     = $banks ?? [];
$rfmConfig = $rfmConfig ?? \App\Models\ProfilTokoModel::defaultRfmConfig();
?>
<div class="space-y-6">
    <!-- Banner Info Backup DB -->
    <div class="rounded-2xl bg-forest-900 text-white p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-limebrand-400">Pengaturan Profil Warung, Pembayaran &amp; Cadangan Data</h2>
            <p class="text-xs text-emerald-100/80 mt-0.5">Kelola identitas warung, rekening bank, QRIS, target penjualan bulanan, serta pengaturan segmentasi pelanggan.</p>
        </div>
        <a href="<?= site_url('owner/backup-db') ?>"
           class="px-4 py-2.5 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-database-down mr-1"></i> Backup Database (.sql)
        </a>
    </div>

    <!-- Form 1: Profil Warung, Rekening Bank, QRIS Statis & Foto Dokumentasi -->
    <script>
    function profilBanks() {
        return { banks: <?= json_encode($banks, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> };
    }
    </script>
    <form action="<?= site_url('owner/profil/simpan') ?>" method="post" enctype="multipart/form-data"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-5 text-xs shadow-xs"
          x-data="profilBanks()">
        <?= csrf_field() ?>
        <h3 class="font-extrabold text-base border-b border-slate-100 dark:border-forest-800 pb-3">1. Identitas UMKM, Rekening, QRIS &amp; Dokumentasi</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block font-bold mb-1">Nama Warung / Toko *</label>
                <input type="text" name="nama_toko" value="<?= esc($p['nama_toko'] ?? 'Warung Kembar') ?>" required
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Nama Pemilik *</label>
                <input type="text" name="nama_pemilik" value="<?= esc($p['nama_pemilik'] ?? 'xyz') ?>" required
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">No. WhatsApp Warung</label>
                <input type="text" name="no_wa" value="<?= esc($p['no_wa'] ?? 'xyz') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Jam Operasional</label>
                <input type="text" name="jam_buka" value="<?= esc($p['jam_buka'] ?? 'xyz') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Tautan Google Maps</label>
                <input type="text" name="maps_url" value="<?= esc($p['maps_url'] ?? 'xyz') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">NMID QRIS</label>
                <input type="text" name="nmid" value="<?= esc($p['nmid'] ?? 'xyz') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Email Resmi Warung</label>
                <input type="email" name="contact_email" value="<?= esc($p['contact_email'] ?? 'halo@warungkembar.id') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Instagram Warung</label>
                <input type="text" name="contact_instagram" value="<?= esc($p['contact_instagram'] ?? '@warungkembar.id') ?>"
                       class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
        </div>

        <div>
            <label class="block font-bold mb-1">Alamat Lengkap Warung</label>
            <textarea name="alamat" rows="2" class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($p['alamat'] ?? 'xyz') ?></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold mb-1">Cerita Singkat Warung (Halaman Tentang Warung)</label>
                <textarea name="sejarah_singkat" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($p['sejarah_singkat'] ?? 'xyz') ?></textarea>
            </div>
            <div>
                <label class="block font-bold mb-1">Visi &amp; Misi Warung (Halaman Tentang Warung)</label>
                <textarea name="visi_misi" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc($p['visi_misi'] ?? 'xyz') ?></textarea>
            </div>
        </div>

        <!-- Rekening Bank Dinamis -->
        <div class="space-y-2.5 pt-2 border-t border-slate-100 dark:border-forest-800">
            <div class="flex items-center justify-between">
                <label class="font-extrabold text-sm">Daftar Rekening Bank Transfer</label>
                <button type="button" @click="banks.push({ kode: '', bank: '', nomor: 'xyz', atas_nama: 'xyz' })"
                        class="px-3 py-1 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-bold">
                    + Tambah Rekening
                </button>
            </div>
            <template x-for="(b, idx) in banks" :key="idx">
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 items-center">
                    <input type="hidden" name="bank_kode[]" :value="b.kode">
                    <input type="text" name="bank_nama[]" x-model="b.bank" placeholder="Nama Bank (mis. Bank BRI)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="text" name="bank_nomor[]" x-model="b.nomor" placeholder="Nomor Rekening" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="text" name="bank_atas_nama[]" x-model="b.atas_nama" placeholder="Atas Nama" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <button type="button" @click="banks.splice(idx, 1)" class="px-3 py-2 rounded-xl bg-rose-50 text-rose-600 font-bold">Hapus</button>
                </div>
            </template>
        </div>

        <!-- Upload QRIS Statis & 3 Foto Dokumentasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2 border-t border-slate-100 dark:border-forest-800">
            <div>
                <label class="block font-bold mb-1">Gambar QRIS Statis</label>
                <input type="file" name="qris_image" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full">
            </div>
            <div>
                <label class="block font-bold mb-1">Foto Outlet Warung</label>
                <input type="file" name="foto_outlet" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full">
            </div>
            <div>
                <label class="block font-bold mb-1">Foto Pemilik Warung</label>
                <input type="file" name="foto_owner" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full">
            </div>
            <div>
                <label class="block font-bold mb-1">Foto Suasana &amp; Etalase</label>
                <input type="file" name="foto_suasana" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full">
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm">
            Simpan Profil &amp; Aset Warung
        </button>
    </form>

    <!-- Form 2 & 3: Target Penjualan & Ambang Batas RFM -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="<?= site_url('owner/target/simpan') ?>" method="post"
              class="lg:col-span-5 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4 text-xs shadow-xs">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm">2. Pengaturan Target Omzet Bulanan</h3>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Tahun</label>
                    <input type="number" name="tahun" value="<?= date('Y') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Bulan (1–12)</label>
                    <input type="number" name="bulan" min="1" max="12" value="<?= date('n') ?>" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>
            <div>
                <label class="block font-bold mb-1">Target Nominal (Rp)</label>
                <input type="number" name="target_nominal" min="0" value="1000000" required class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Target</button>

            <div class="pt-2 border-t border-slate-100 dark:border-forest-800 space-y-1">
                <p class="font-bold text-slate-400 uppercase">Riwayat Target Terpasang</p>
                <?php foreach (array_slice($targets ?? [], 0, 4) as $t): ?>
                    <div class="flex justify-between">
                        <span>Bulan <?= str_pad((string) $t['bulan'], 2, '0', STR_PAD_LEFT) ?>/<?= (int) $t['tahun'] ?></span>
                        <strong><?= rupiah($t['target_nominal']) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        </form>

        <form id="rfm-config" action="<?= site_url('owner/rfm-config/simpan') ?>" method="post"
              class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4 text-xs shadow-xs">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm">3. Konfigurasi Ambang Batas Skor RFM</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-2">
                    <p class="font-extrabold">Recency (Maks. Hari)</p>
                    <?php foreach (['s5' => 'Skor 5 <=', 's4' => 'Skor 4 <=', 's3' => 'Skor 3 <=', 's2' => 'Skor 2 <='] as $k => $lbl): ?>
                        <label class="flex items-center justify-between gap-2">
                            <span><?= $lbl ?></span>
                            <input type="number" name="r_<?= $k ?>" value="<?= (int) ($rfmConfig['recency'][$k] ?? 7) ?>" class="w-20 px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="space-y-2">
                    <p class="font-extrabold">Frequency (Min. Order)</p>
                    <?php foreach (['s5' => 'Skor 5 >=', 's4' => 'Skor 4 >=', 's3' => 'Skor 3 >=', 's2' => 'Skor 2 >='] as $k => $lbl): ?>
                        <label class="flex items-center justify-between gap-2">
                            <span><?= $lbl ?></span>
                            <input type="number" name="f_<?= $k ?>" value="<?= (int) ($rfmConfig['frequency'][$k] ?? 2) ?>" class="w-20 px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="space-y-2">
                    <p class="font-extrabold">Monetary (Min. Rp)</p>
                    <?php foreach (['s5' => 'Skor 5 >=', 's4' => 'Skor 4 >=', 's3' => 'Skor 3 >=', 's2' => 'Skor 2 >='] as $k => $lbl): ?>
                        <label class="flex items-center justify-between gap-2">
                            <span><?= $lbl ?></span>
                            <input type="number" name="m_<?= $k ?>" value="<?= (int) ($rfmConfig['monetary'][$k] ?? 50000) ?>" class="w-24 px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Konfigurasi RFM</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
