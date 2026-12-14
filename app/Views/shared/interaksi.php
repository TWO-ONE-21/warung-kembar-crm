<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$flt    = $filters ?? ['channel' => '', 'interaction_type' => '', 'status' => '', 'q' => ''];
?>
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Tambah Interaksi -->
        <form action="<?= site_url($prefix . '/interaksi/simpan') ?>" method="post"
              class="lg:col-span-4 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3.5 text-xs shadow-sm h-fit">
            <?= csrf_field() ?>
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white flex items-center gap-2">
                <i class="bi bi-chat-dots-fill text-limebrand-600"></i>
                Catat Interaksi Pelanggan
            </h2>
            <p class="text-slate-500 dark:text-emerald-300/70">Dokumentasikan setiap chat WA, Instagram, komplain, janji pesan barang, dan tindak lanjut.</p>

            <div>
                <label class="block font-bold mb-1">Pelanggan *</label>
                <select name="member_id" required class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($members ?? [] as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['no_hp'] ?: $m['username']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block font-bold mb-1">Saluran</label>
                    <select name="channel" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <?php foreach ($channels ?? [] as $k => $label): ?>
                            <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1">Jenis Interaksi</label>
                    <select name="interaction_type" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <?php foreach ($types ?? [] as $k => $label): ?>
                            <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-bold mb-1">Ringkasan Komunikasi *</label>
                <textarea name="ringkasan" rows="3" required placeholder="Mis. Ibu Rina tanya stok beras 10kg untuk besok pagi..."
                          class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
            </div>
            <div>
                <label class="block font-bold mb-1">Janji / Komitmen Tindak Lanjut</label>
                <input type="text" name="hasil_komitmen" placeholder="Mis. Sisihkan 2 karung & WA setelah barang tiba"
                       class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block font-bold mb-1">Jadwal Follow-Up</label>
                    <input type="datetime-local" name="follow_up_at" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Status</label>
                    <select name="status_tindak_lanjut" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <?php foreach ($statuses ?? [] as $k => $label): ?>
                            <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                Simpan Catatan Interaksi
            </button>
        </form>

        <!-- Filter & Riwayat Interaksi -->
        <div class="lg:col-span-8 space-y-4">
            <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 grid grid-cols-1 sm:grid-cols-12 gap-2.5 text-xs items-end">
                <div class="sm:col-span-4">
                    <label class="block font-bold mb-1">Cari Pelanggan / Isi Chat</label>
                    <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="Nama, WA, ringkasan..."
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div class="sm:col-span-3">
                    <label class="block font-bold mb-1">Saluran</label>
                    <select name="channel" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="">Semua Saluran</option>
                        <?php foreach ($channels ?? [] as $k => $label): ?>
                            <option value="<?= esc($k) ?>" <?= $flt['channel'] === $k ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label class="block font-bold mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="">Semua Status</option>
                        <?php foreach ($statuses ?? [] as $k => $label): ?>
                            <option value="<?= esc($k) ?>" <?= $flt['status'] === $k ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-1.5">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Filter</button>
                </div>
            </form>

            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 divide-y divide-slate-100 dark:divide-forest-800 overflow-hidden shadow-sm">
                <?php if (empty($interactions)): ?>
                    <p class="p-8 text-center text-xs text-slate-500">Belum ada jejak interaksi pelanggan.</p>
                <?php endif; ?>
                <?php foreach ($interactions ?? [] as $ix): ?>
                    <?php $badge = kategori_pelanggan_badge((string) ($ix['kategori_pelanggan'] ?? 'Baru')); ?>
                    <div class="p-4 text-xs space-y-2 hover:bg-slate-50/60 dark:hover:bg-forest-800/30">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?= site_url($prefix . '/pelanggan/' . (int) $ix['member_id']) ?>" class="font-extrabold text-sm text-forest-800 dark:text-limebrand-400 hover:underline">
                                    <?= esc($ix['member_nama']) ?>
                                </a>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= esc($badge['bg']) ?>"><?= esc($badge['label']) ?></span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-forest-800 font-bold uppercase text-[10px]">
                                    <?= esc($channels[$ix['channel']] ?? $ix['channel']) ?> &middot; <?= esc($types[$ix['interaction_type']] ?? $ix['interaction_type']) ?>
                                </span>
                            </div>
                            <span class="text-[11px] text-slate-400"><?= esc(indo_date($ix['created_at'], true)) ?> &middot; <?= esc($ix['staff_nama'] ?: 'Tim Warung') ?></span>
                        </div>
                        <p class="text-slate-700 dark:text-emerald-100 leading-relaxed"><?= esc($ix['ringkasan']) ?></p>
                        <?php if (! empty($ix['hasil_komitmen'])): ?>
                            <p class="text-[11px] text-amber-700 dark:text-amber-300 font-semibold">
                                <i class="bi bi-check2-circle mr-1"></i> Komitmen: <?= esc($ix['hasil_komitmen']) ?>
                            </p>
                        <?php endif; ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span class="text-[11px] text-slate-500">
                                Status: <strong><?= esc($statuses[$ix['status_tindak_lanjut']] ?? $ix['status_tindak_lanjut']) ?></strong>
                                <?= ! empty($ix['follow_up_at']) ? ' &middot; Jadwal: ' . esc(indo_date($ix['follow_up_at'], true)) : '' ?>
                            </span>
                            <form action="<?= site_url($prefix . '/interaksi/status/' . (int) $ix['id']) ?>" method="post" class="flex items-center gap-1.5">
                                <?= csrf_field() ?>
                                <select name="status_tindak_lanjut" class="px-2 py-1 rounded-lg border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 text-[11px]">
                                    <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                                        <option value="<?= esc($sk) ?>" <?= ($ix['status_tindak_lanjut'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold text-[11px]">Update</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
