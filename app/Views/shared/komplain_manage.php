<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$cnt    = $counts ?? ['terbuka' => 0, 'diproses' => 0, 'selesai' => 0];
$flt    = $filters ?? ['status' => '', 'channel' => '', 'q' => ''];
?>
<div class="space-y-6" x-data="{ showCreate: false }">
    <!-- Ringkasan Status Komplain -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Terbuka (Menunggu Respon)</p>
            <p class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= (int) ($cnt['terbuka'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Sedang Diproses</p>
            <p class="text-3xl font-extrabold text-amber-600 dark:text-amber-400 mt-1"><?= (int) ($cnt['diproses'] ?? 0) ?></p>
        </div>
        <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-emerald-300/70">Selesai Ditangani</p>
            <p class="text-3xl font-extrabold text-emerald-600 dark:text-limebrand-400 mt-1"><?= (int) ($cnt['selesai'] ?? 0) ?></p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Pusat Tiket Komplain &amp; Layanan Pelanggan</h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Kelola komplain dari Portal Member, WhatsApp, Instagram, maupun Email dalam satu daftar terhubung.</p>
        </div>
        <button type="button" @click="showCreate = !showCreate"
                class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-plus-circle-fill mr-1"></i> Catat Komplain Lintas Saluran
        </button>
    </div>

    <!-- Form Catat Komplain Lintas Saluran (WA / IG / Email) -->
    <form x-show="showCreate" x-cloak action="<?= site_url($prefix . '/komplain/simpan') ?>" method="post"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-sm">
        <?= csrf_field() ?>
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-sm">Catat Komplain dari WhatsApp / Instagram / Email / Warung</h3>
                <p class="text-[11px] text-slate-500">Jika Email, No. HP, atau Username cocok dengan member, sistem otomatis menghubungkannya ke 1 profil pelanggan.</p>
            </div>
            <button type="button" @click="showCreate = false" class="text-slate-400 hover:text-slate-600"><i class="bi bi-x-lg"></i></button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <div>
                <label class="block font-bold mb-1">Saluran Asal</label>
                <select name="channel" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <?php foreach ($channels ?? [] as $ck => $cl): ?>
                        <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Hubungkan ke Member (Opsional)</label>
                <select name="member_id" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">-- Otomatis cocokkan dari HP/Email --</option>
                    <?php foreach ($members ?? [] as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['no_hp'] ?: $m['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Prioritas</label>
                <select name="prioritas" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <?php foreach ($priorities ?? [] as $pk => $pl): ?>
                        <option value="<?= esc($pk) ?>"><?= esc($pl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <input type="text" name="pelapor_nama" placeholder="Nama Pelapor" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="pelapor_hp" placeholder="No. HP / WhatsApp" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="email" name="pelapor_email" placeholder="Email Pelapor" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="pelapor_sosmed" placeholder="Akun IG / Sosmed (@...)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="kategori_masalah" value="Pesanan & Produk" placeholder="Kategori Masalah" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="judul" required placeholder="Judul Komplain *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <textarea name="deskripsi" rows="3" required placeholder="Uraian lengkap keluhan pelanggan..." class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Buat Tiket Komplain</button>
    </form>

    <!-- Filter -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 grid grid-cols-1 md:grid-cols-12 gap-3 text-xs items-end">
        <div class="md:col-span-5">
            <label class="block font-bold mb-1">Cari Tiket, Pelanggan, atau Invoice</label>
            <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="KMP-..., nama pelanggan, judul..."
                   class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <div class="md:col-span-3">
            <label class="block font-bold mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Status</option>
                <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                    <option value="<?= esc($sk) ?>" <?= $flt['status'] === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block font-bold mb-1">Saluran</label>
            <select name="channel" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Saluran</option>
                <?php foreach ($channels ?? [] as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>" <?= $flt['channel'] === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Filter</button>
            <a href="<?= site_url($prefix . '/komplain') ?>" class="py-2 px-3 rounded-xl border border-slate-200 dark:border-forest-700 font-semibold">Reset</a>
        </div>
    </form>

    <!-- Daftar Tiket -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Tiket &amp; Saluran</th>
                        <th class="px-4 py-3 text-left">Pelanggan Terhubung</th>
                        <th class="px-4 py-3 text-left">Masalah</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada tiket komplain yang sesuai filter.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($tickets ?? [] as $t): ?>
                        <?php
                        $stBadge = match ($t['status']) {
                            'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                            'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                            default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                        };
                        ?>
                        <tr class="hover:bg-forest-50/40 dark:hover:bg-forest-800/30">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="<?= site_url($prefix . '/komplain/' . (int) $t['id']) ?>" class="font-mono font-extrabold text-forest-700 dark:text-limebrand-400 hover:underline">
                                    <?= esc($t['nomor_tiket']) ?>
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5"><?= esc($channels[$t['channel']] ?? $t['channel']) ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <?php if (! empty($t['member_id'])): ?>
                                    <a href="<?= site_url($prefix . '/pelanggan/' . (int) $t['member_id']) ?>" class="font-bold text-slate-900 dark:text-white hover:underline">
                                        <?= esc($t['member_nama'] ?: $t['pelapor_nama']) ?>
                                    </a>
                                    <p class="text-[11px] text-emerald-600 dark:text-limebrand-400">Terhubung ke Member (<?= esc($t['kategori_pelanggan'] ?: 'Baru') ?>)</p>
                                <?php else: ?>
                                    <p class="font-bold"><?= esc($t['pelapor_nama']) ?></p>
                                    <p class="text-[11px] text-slate-400"><?= esc($t['pelapor_hp'] ?: $t['pelapor_email'] ?: '-') ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 max-w-sm">
                                <p class="font-bold text-slate-900 dark:text-white"><?= esc($t['judul']) ?></p>
                                <p class="text-[11px] text-slate-500 line-clamp-1"><?= esc($t['deskripsi']) ?></p>
                                <?php if (! empty($t['merged_into_id'])): ?>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-forest-800 text-[10px] font-bold">Digabungkan ke Tiket #<?= (int) $t['merged_into_id'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase <?= esc($stBadge) ?>">
                                    <?= esc($statuses[$t['status']] ?? $t['status']) ?>
                                </span>
                                <p class="text-[10px] text-slate-400 mt-1"><?= esc(indo_date($t['updated_at'], true)) ?></p>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= site_url($prefix . '/komplain/' . (int) $t['id']) ?>"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">
                                    Tangani
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
