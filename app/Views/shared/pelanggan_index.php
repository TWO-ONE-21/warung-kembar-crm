<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix  = $routePrefix ?? 'admin';
$canEdit = ! empty($canEdit);
?>
<div class="space-y-6" x-data="{ showAdd: false }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Data Pelanggan &amp; Loyalitas</h2>
            <p class="text-xs text-slate-500">Klik nama pelanggan untuk melihat riwayat transaksi, buku bon, poin loyalitas, dan segmen pelanggan.</p>
        </div>
        <?php if ($canEdit): ?>
            <button type="button" @click="showAdd = !showAdd"
                    class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
                <i class="bi bi-person-plus-fill mr-1"></i> Tambah Member Baru
            </button>
        <?php endif; ?>
    </div>

    <?php if ($canEdit): ?>
        <form x-show="showAdd" x-cloak action="<?= site_url('admin/pelanggan/tambah') ?>" method="post"
              class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm">Daftarkan Member Baru</h3>
            <p class="text-[11px] text-slate-500">Password awal akun baru akan ditampilkan setelah pendaftaran berhasil dan dapat langsung diganti oleh member.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input type="text" name="nama" required placeholder="Nama Lengkap *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="username" required placeholder="Username *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="email" name="email" required placeholder="Email *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="no_hp" placeholder="No. WhatsApp" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="number" name="limit_bon" value="150000" min="0" placeholder="Limit Bon (Rp)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="alamat" placeholder="Alamat" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Member</button>
        </form>
    <?php endif; ?>

    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Segmen</th>
                        <th class="px-4 py-3 text-center">Badge</th>
                        <th class="px-4 py-3 text-right">Poin</th>
                        <th class="px-4 py-3 text-right">Total Belanja</th>
                        <th class="px-4 py-3 text-right">Bon Aktif</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php foreach (($customers ?? []) as $c): ?>
                        <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                            <td class="px-4 py-3 min-w-[180px]">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>" class="font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <p class="text-[11px] text-slate-400 whitespace-nowrap">@<?= esc($c['username']) ?> &middot; <?= esc($c['no_hp'] ?: '-') ?></p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-lg font-bold bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400">
                                    <?= esc($c['segment_label']) ?> (<?= (int) $c['rfm_total'] ?>)
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold whitespace-nowrap"><?= esc($c['tier']['label']) ?></td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap"><?= number_format((int) $c['poin'], 0, ',', '.') ?> pts</td>
                            <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap"><?= rupiah($c['monetary']) ?></td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap <?= (int) $c['sisa_bon'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' ?>">
                                <?= rupiah($c['sisa_bon']) ?>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>" class="font-bold text-forest-700 dark:text-limebrand-400 hover:underline">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
