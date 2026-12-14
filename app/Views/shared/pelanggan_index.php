<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix  = $routePrefix ?? 'admin';
$canEdit = ! empty($canEdit);
$sum     = $summary ?? ['total' => 0, 'baru' => 0, 'loyal' => 0, 'vip' => 0];
$flt     = $filters ?? ['q' => '', 'kategori' => '', 'pipeline' => ''];
?>
<div class="space-y-6" x-data="{ showAdd: false }">
    <!-- Ringkasan Kategori Pelanggan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Total Pelanggan</p>
            <p class="text-2xl font-extrabold text-forest-900 dark:text-white mt-1"><?= (int) ($sum['total'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Pelanggan Baru</p>
            <p class="text-2xl font-extrabold text-sky-600 dark:text-sky-400 mt-1"><?= (int) ($sum['baru'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Pelanggan Loyal</p>
            <p class="text-2xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= (int) ($sum['loyal'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Pelanggan VIP</p>
            <p class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-1"><?= (int) ($sum['vip'] ?? 0) ?></p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Data Pelanggan, Kategori &amp; Loyalitas</h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Kelola data pelanggan, kategori Baru/Loyal/VIP, tahap penjualan, riwayat belanja, dan limit buku bon.</p>
        </div>
        <?php if ($canEdit): ?>
            <button type="button" @click="showAdd = !showAdd"
                    class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow hover:bg-limebrand-400 transition">
                <i class="bi bi-person-plus-fill mr-1"></i> Tambah Pelanggan Baru
            </button>
        <?php endif; ?>
    </div>

    <?php if ($canEdit): ?>
        <form x-show="showAdd" x-cloak action="<?= site_url($prefix . '/pelanggan/tambah') ?>" method="post"
              class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-sm">
            <?= csrf_field() ?>
            <div class="flex items-center justify-between">
                <h3 class="font-extrabold text-sm">Daftarkan Pelanggan Baru</h3>
                <button type="button" @click="showAdd = false" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input type="text" name="nama" required placeholder="Nama Lengkap *" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="username" placeholder="Username (otomatis jika kosong)" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="email" name="email" required placeholder="Email *" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="no_hp" placeholder="No. WhatsApp" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="date" name="tanggal_lahir" title="Tanggal Lahir" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <select name="kategori_pelanggan" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="Baru">Kategori: Baru</option>
                    <option value="Loyal">Kategori: Loyal</option>
                    <option value="VIP">Kategori: VIP</option>
                </select>
                <select name="pipeline_stage" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="prospek">Pipeline: Prospek</option>
                    <option value="negosiasi">Pipeline: Negosiasi</option>
                    <option value="deal">Pipeline: Deal</option>
                    <option value="loyal">Pipeline: Loyal</option>
                </select>
                <input type="number" name="limit_bon" value="150000" min="0" placeholder="Limit Bon (Rp)" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="text" name="alamat" placeholder="Alamat Lengkap" class="sm:col-span-2 lg:col-span-3 px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <input type="password" name="password" placeholder="Password (default: member123)" class="px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Simpan Pelanggan</button>
        </form>
    <?php endif; ?>

    <!-- Pencarian & Filter -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-end text-xs">
        <div class="md:col-span-5">
            <label class="block font-bold mb-1 text-slate-600 dark:text-emerald-200">Cari Nama, No. HP, Email, atau Alamat</label>
            <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="Ketik nama / WA / email..."
                   class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <div class="md:col-span-3">
            <label class="block font-bold mb-1 text-slate-600 dark:text-emerald-200">Kategori Pelanggan</label>
            <select name="kategori" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Kategori</option>
                <option value="Baru" <?= $flt['kategori'] === 'Baru' ? 'selected' : '' ?>>Baru</option>
                <option value="Loyal" <?= $flt['kategori'] === 'Loyal' ? 'selected' : '' ?>>Loyal</option>
                <option value="VIP" <?= $flt['kategori'] === 'VIP' ? 'selected' : '' ?>>VIP</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block font-bold mb-1 text-slate-600 dark:text-emerald-200">Tahap Pipeline</label>
            <select name="pipeline" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Tahap</option>
                <option value="prospek" <?= $flt['pipeline'] === 'prospek' ? 'selected' : '' ?>>Prospek</option>
                <option value="negosiasi" <?= $flt['pipeline'] === 'negosiasi' ? 'selected' : '' ?>>Negosiasi</option>
                <option value="deal" <?= $flt['pipeline'] === 'deal' ? 'selected' : '' ?>>Deal</option>
                <option value="loyal" <?= $flt['pipeline'] === 'loyal' ? 'selected' : '' ?>>Loyal</option>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-extrabold">Cari</button>
            <a href="<?= site_url($prefix . '/pelanggan') ?>" class="py-2.5 px-3 rounded-xl border border-slate-200 dark:border-forest-700 font-semibold">Reset</a>
        </div>
    </form>

    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Kategori &amp; Pipeline</th>
                        <th class="px-4 py-3 text-left">Segmen RFM</th>
                        <th class="px-4 py-3 text-right">Poin</th>
                        <th class="px-4 py-3 text-right">Total Belanja</th>
                        <th class="px-4 py-3 text-right">Bon Aktif</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-emerald-300/70">Belum ada data pelanggan yang cocok dengan filter pencarian.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach (($customers ?? []) as $c): ?>
                        <?php
                        $katBadge  = kategori_pelanggan_badge((string) ($c['kategori_pelanggan'] ?? 'Baru'));
                        $pipeMeta  = pipeline_stage_meta((string) ($c['pipeline_stage'] ?? 'prospek'));
                        ?>
                        <tr class="hover:bg-forest-50/50 dark:hover:bg-forest-800/40">
                            <td class="px-4 py-3 min-w-[200px]">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>" class="font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <p class="text-[11px] text-slate-400 whitespace-nowrap">@<?= esc($c['username']) ?> &middot; <?= esc($c['no_hp'] ?: '-') ?></p>
                                <p class="text-[11px] text-slate-400 truncate max-w-[220px]"><?= esc($c['email']) ?></p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap space-y-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold <?= esc($katBadge['bg']) ?>">
                                    <?= esc($katBadge['label']) ?>
                                </span>
                                <div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold <?= esc($pipeMeta['bg']) ?>">
                                        <?= esc($pipeMeta['label']) ?>
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg font-bold bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400">
                                    <?= esc($c['segment_label']) ?> (<?= (int) $c['rfm_total'] ?>)
                                </span>
                                <p class="text-[10px] text-slate-400 mt-0.5"><?= (int) $c['frequency'] ?>x order &middot; Badge <?= esc($c['tier']['label']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap"><?= number_format((int) $c['poin'], 0, ',', '.') ?> pts</td>
                            <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap"><?= rupiah($c['monetary']) ?></td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap <?= (int) $c['sisa_bon'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' ?>">
                                <?= rupiah($c['sisa_bon']) ?>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $c['member_id']) ?>"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-forest-50 dark:bg-forest-800 font-bold text-forest-700 dark:text-limebrand-400 hover:bg-forest-100">
                                    <i class="bi bi-eye"></i> Detail / Edit
                                </a>
                                <?php if ($canEdit): ?>
                                    <form action="<?= site_url($prefix . '/pelanggan/hapus/' . (int) $c['member_id']) ?>" method="post" class="inline"
                                          onsubmit="return confirm('Hapus data pelanggan ini secara permanen?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 font-bold hover:bg-rose-100">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
