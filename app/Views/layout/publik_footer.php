<?php
$namaToko = $profilToko['nama_toko'] ?? 'Warung Kembar';
$alamat   = $profilToko['alamat'] ?? '';
$jamBuka  = $profilToko['jam_buka'] ?? '';
$noWa     = $profilToko['no_wa'] ?? '';
$infoParts = [];
if (is_toko_field_filled($alamat)) {
    $infoParts[] = '<i class="bi bi-geo-alt-fill text-forest-700 dark:text-limebrand-500"></i> ' . esc($alamat);
}
if (is_toko_field_filled($jamBuka)) {
    $infoParts[] = '<i class="bi bi-clock-fill"></i> ' . esc($jamBuka);
}
if (is_toko_field_filled($noWa)) {
    $infoParts[] = '<i class="bi bi-whatsapp"></i> ' . esc($noWa);
}
?>
<footer class="mt-auto border-t border-slate-200 dark:border-forest-800 bg-white dark:bg-forest-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-slate-600 dark:text-emerald-200/75">
        <div class="space-y-1">
            <p class="font-extrabold text-sm text-forest-900 dark:text-limebrand-400"><?= esc($namaToko) ?> — Sembako &amp; Aneka Jajanan Harian</p>
            <?php if (! empty($infoParts)): ?>
                <p><?= implode(' &middot; ', $infoParts) ?></p>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= site_url('dokumentasi') ?>" class="hover:text-forest-900 dark:hover:text-limebrand-400 font-semibold">Tentang Warung</a>
            <a href="<?= site_url('login') ?>" class="hover:text-forest-900 dark:hover:text-limebrand-400 font-semibold">Login Staff</a>
        </div>
    </div>
</footer>
