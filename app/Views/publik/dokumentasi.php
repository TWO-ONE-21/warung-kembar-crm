<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$namaToko    = $profilToko['nama_toko'] ?? 'Warung Kembar';
$pemilik     = $profilToko['nama_pemilik'] ?? '';
$alamat      = $profilToko['alamat'] ?? '';
$mapsUrl     = $profilToko['maps_url'] ?? '';
$jamBuka     = $profilToko['jam_buka'] ?? '';
$noWa        = $profilToko['no_wa'] ?? '';
$sejarah     = $profilToko['sejarah_singkat'] ?? '';
$visiMisi    = $profilToko['visi_misi'] ?? '';
$fotoOutlet  = ! empty($profilToko['foto_outlet']) ? base_url($profilToko['foto_outlet']) : base_url('uploads/toko/doc-outlet.svg');
$fotoOwner   = ! empty($profilToko['foto_owner']) ? base_url($profilToko['foto_owner']) : base_url('uploads/toko/doc-owner.svg');
$fotoSuasana = ! empty($profilToko['foto_suasana']) ? base_url($profilToko['foto_suasana']) : base_url('uploads/toko/doc-suasana.svg');
$waHref      = wa_link($noWa, 'Halo ' . $namaToko . ', saya ingin bertanya tentang produk & pesanan.');
$hasMaps     = is_toko_field_filled($mapsUrl) && str_starts_with(trim((string) $mapsUrl), 'http');
$hasPemilik  = is_toko_field_filled($pemilik);
$hasJam      = is_toko_field_filled($jamBuka);
$hasWa       = is_toko_field_filled($noWa);
$hasAlamat   = is_toko_field_filled($alamat);
$hasSejarah  = is_toko_field_filled($sejarah);
$hasVisi     = is_toko_field_filled($visiMisi);
?>
<div class="space-y-6">
    <!-- Header Profil Warung -->
    <div class="rounded-3xl bg-gradient-to-br from-forest-900 via-forest-800 to-forest-700 text-white p-6 sm:p-9 space-y-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold">
            <i class="bi bi-building-check"></i> Tentang Warung Kembar
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold"><?= esc($namaToko) ?></h1>
        <p class="text-sm text-emerald-100/85 max-w-2xl">
            Warung kebutuhan harian yang menyediakan sembako, aneka jajanan pasar, jajanan anak, kue basah, makanan ringan kiloan/kemasan, hingga frozen food segar setiap hari.
        </p>
    </div>

    <!-- Identitas & Kontak -->
    <?php if ($hasPemilik || $hasJam || $hasWa || $hasAlamat || $hasMaps): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php if ($hasPemilik): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Nama Pemilik</p>
                    <p class="font-extrabold text-sm text-forest-900 dark:text-white"><?= esc($pemilik) ?></p>
                </div>
            <?php endif; ?>
            <?php if ($hasJam): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Jam Operasional</p>
                    <p class="font-extrabold text-sm text-forest-900 dark:text-white"><?= esc($jamBuka) ?></p>
                </div>
            <?php endif; ?>
            <?php if ($hasWa): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">WhatsApp Warung</p>
                    <p class="font-extrabold text-sm text-forest-900 dark:text-white"><?= esc($noWa) ?></p>
                    <?php if ($waHref !== '#'): ?>
                        <a href="<?= esc($waHref) ?>" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 dark:text-limebrand-400 hover:underline">
                            <i class="bi bi-whatsapp"></i> Chat WhatsApp
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($hasAlamat || $hasMaps): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Alamat &amp; Lokasi</p>
                    <?php if ($hasAlamat): ?>
                        <p class="font-bold text-xs text-forest-900 dark:text-white leading-relaxed"><?= esc($alamat) ?></p>
                    <?php endif; ?>
                    <?php if ($hasMaps): ?>
                        <a href="<?= esc($mapsUrl) ?>" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-forest-700 dark:text-limebrand-400 hover:underline">
                            <i class="bi bi-geo-alt-fill"></i> Buka Google Maps
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Sejarah & Visi Misi -->
    <?php if ($hasSejarah || $hasVisi): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php if ($hasSejarah): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-2">
                    <h2 class="text-base font-extrabold text-forest-900 dark:text-limebrand-400"><i class="bi bi-book-half mr-1.5"></i> Cerita Warung Kami</h2>
                    <p class="text-sm text-slate-600 dark:text-emerald-100/85 whitespace-pre-line leading-relaxed"><?= esc($sejarah) ?></p>
                </div>
            <?php endif; ?>
            <?php if ($hasVisi): ?>
                <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-2">
                    <h2 class="text-base font-extrabold text-forest-900 dark:text-limebrand-400"><i class="bi bi-bullseye mr-1.5"></i> Visi &amp; Misi Warung</h2>
                    <p class="text-sm text-slate-600 dark:text-emerald-100/85 whitespace-pre-line leading-relaxed"><?= esc($visiMisi) ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Galeri Warung -->
    <div class="space-y-3">
        <h2 class="text-lg font-extrabold text-forest-900 dark:text-white">Galeri Warung</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?php foreach ([
                ['Foto Outlet Warung', $fotoOutlet],
                ['Foto Pemilik UMKM', $fotoOwner],
                ['Suasana & Etalase Jajanan', $fotoSuasana],
            ] as [$caption, $imgUrl]): ?>
                <figure class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-xs">
                    <img src="<?= esc($imgUrl) ?>" alt="<?= esc($caption) ?>" class="w-full aspect-video object-cover bg-forest-900">
                    <figcaption class="p-3.5 text-xs font-bold text-forest-900 dark:text-emerald-100"><?= esc($caption) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
