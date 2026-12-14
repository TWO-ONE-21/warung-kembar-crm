<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Filter Log -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-3">
            <label class="block text-xs font-bold text-slate-600 dark:text-emerald-200 mb-1">Modul</label>
            <select name="module" class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3 py-2 text-sm">
                <option value="">Semua Modul</option>
                <?php foreach ($modules ?? [] as $mod): ?>
                    <option value="<?= esc($mod) ?>" <?= ($filters['module'] ?? '') === $mod ? 'selected' : '' ?>><?= esc(strtoupper($mod)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-bold text-slate-600 dark:text-emerald-200 mb-1">Aktor</label>
            <select name="actor_type" class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3 py-2 text-sm">
                <option value="">Semua Aktor</option>
                <option value="staff" <?= ($filters['actor_type'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff Warung</option>
                <option value="member" <?= ($filters['actor_type'] ?? '') === 'member' ? 'selected' : '' ?>>Member</option>
                <option value="system" <?= ($filters['actor_type'] ?? '') === 'system' ? 'selected' : '' ?>>Otomasi Sistem</option>
                <option value="guest" <?= ($filters['actor_type'] ?? '') === 'guest' ? 'selected' : '' ?>>Tamu</option>
            </select>
        </div>
        <div class="md:col-span-4">
            <label class="block text-xs font-bold text-slate-600 dark:text-emerald-200 mb-1">Cari Aktivitas / Nama</label>
            <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari deskripsi, username, IP..."
                   class="w-full rounded-xl border border-slate-200 dark:border-forest-700 bg-white dark:bg-forest-800 px-3 py-2 text-sm">
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold text-sm">Filter</button>
            <a href="<?= site_url($routePrefix . '/log-aktivitas') ?>" class="py-2 px-3 rounded-xl border border-slate-200 dark:border-forest-700 text-sm font-semibold">Reset</a>
        </div>
    </form>

    <!-- Tabel Audit Log -->
    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-forest-900 dark:text-white">Jejak Audit Aktivitas &amp; Keamanan</h2>
                <p class="text-xs text-slate-500 dark:text-emerald-300/70">Menampilkan <?= count($logs ?? []) ?> aktivitas terbaru yang tercatat di sistem.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-forest-800/70 text-xs uppercase text-slate-500 dark:text-emerald-300/70">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Pelaku</th>
                        <th class="px-4 py-3 text-left">Modul / Aksi</th>
                        <th class="px-4 py-3 text-left">Deskripsi</th>
                        <th class="px-4 py-3 text-left">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500 dark:text-emerald-300/70">Belum ada log aktivitas yang sesuai filter.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-forest-800/40">
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500 dark:text-emerald-300/70">
                                <?= esc(date('d M Y H:i:s', strtotime((string) $log['created_at']))) ?>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900 dark:text-white text-xs"><?= esc($log['actor_name']) ?></p>
                                <p class="text-[11px] uppercase text-slate-500 dark:text-emerald-300/70"><?= esc($log['actor_role'] ?: $log['actor_type']) ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 dark:bg-forest-800 text-[11px] font-bold uppercase text-forest-800 dark:text-limebrand-400">
                                    <?= esc($log['module']) ?>
                                </span>
                                <p class="text-xs font-mono text-slate-500 mt-0.5"><?= esc($log['action']) ?></p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700 dark:text-emerald-100 max-w-md">
                                <?= esc($log['description']) ?>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-500 dark:text-emerald-300/70 whitespace-nowrap">
                                <?= esc($log['ip_address'] ?: '-') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
