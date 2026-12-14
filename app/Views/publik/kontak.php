<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$p     = $profilToko ?? toko_profil();
$m     = $memberData ?? [];
$waRaw = is_toko_field_filled($p['no_wa'] ?? '') ? preg_replace('/\D+/', '', (string) $p['no_wa']) : '';
if (str_starts_with($waRaw, '0')) {
    $waRaw = '62' . substr($waRaw, 1);
}
$igHandle = ltrim((string) ($p['contact_instagram'] ?? '@warungkembar.id'), '@');
$emailTo  = (string) ($p['contact_email'] ?? 'halo@warungkembar.id');
?>
<div class="space-y-6">
    <div class="rounded-3xl bg-gradient-to-r from-forest-900 to-forest-700 text-white p-6 sm:p-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-limebrand-500/20 text-limebrand-400 text-xs font-bold mb-2">Saluran Komunikasi Resmi</span>
            <h1 class="text-2xl font-extrabold">Hubungi <?= esc($p['nama_toko'] ?? 'Warung Kembar') ?></h1>
            <p class="text-xs text-emerald-100/85 mt-1">Pesan dari formulir website, Live Chat, WhatsApp, Instagram, dan Email langsung masuk ke tim CS Warung Kembar.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Form Kontak Website -->
        <form action="<?= site_url('kontak/kirim') ?>" method="post"
              class="lg:col-span-7 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4 text-xs shadow-xs">
            <?= csrf_field() ?>
            <h2 class="text-base font-extrabold text-forest-900 dark:text-white">Kirim Pesan Melalui Website</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama" value="<?= esc(old('nama') ?: ($m['nama'] ?? '')) ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="<?= esc(old('no_hp') ?: ($m['no_hp'] ?? '')) ?>" placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Email</label>
                    <input type="email" name="email" value="<?= esc(old('email') ?: ($m['email'] ?? '')) ?>" placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Topik Pesan *</label>
                    <input type="text" name="subjek" value="<?= esc(old('subjek')) ?>" required placeholder="Mis. Tanya stok grosir / saran"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">Isi Pesan *</label>
                <textarea name="pesan" rows="4" required placeholder="Tuliskan pertanyaan, permintaan barang, atau masukan Anda untuk Warung Kembar..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"><?= esc(old('pesan')) ?></textarea>
            </div>

            <button type="submit" class="px-6 py-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold text-sm hover:opacity-95 transition">
                Kirim Pesan Sekarang
            </button>
        </form>

        <!-- Saluran Digital Resmi Warung Kembar -->
        <div class="lg:col-span-5 space-y-4 text-xs">
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-6 space-y-4 shadow-xs">
                <h2 class="text-base font-extrabold text-forest-900 dark:text-white">Saluran Respon Cepat</h2>

                <div class="p-3.5 rounded-xl bg-emerald-50 dark:bg-forest-950 border border-emerald-200 dark:border-forest-800 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-extrabold text-emerald-800 dark:text-limebrand-400"><i class="bi bi-whatsapp mr-1"></i> WhatsApp Warung</p>
                        <p class="text-slate-600 dark:text-emerald-200 mt-0.5"><?= is_toko_field_filled($p['no_wa'] ?? '') ? esc($p['no_wa']) : 'Hubungi Penjaga Warung' ?></p>
                    </div>
                    <?php if ($waRaw !== ''): ?>
                        <a href="https://wa.me/<?= esc($waRaw) ?>" target="_blank" rel="noopener"
                           class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold">Chat WA</a>
                    <?php endif; ?>
                </div>

                <div class="p-3.5 rounded-xl bg-pink-50 dark:bg-forest-950 border border-pink-200 dark:border-forest-800 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-extrabold text-pink-700 dark:text-pink-300"><i class="bi bi-instagram mr-1"></i> Instagram Resmi</p>
                        <p class="text-slate-600 dark:text-emerald-200 mt-0.5">@<?= esc($igHandle) ?></p>
                    </div>
                    <a href="https://instagram.com/<?= esc($igHandle) ?>" target="_blank" rel="noopener"
                       class="px-3 py-1.5 rounded-lg bg-pink-600 text-white font-bold">Buka IG</a>
                </div>

                <div class="p-3.5 rounded-xl bg-sky-50 dark:bg-forest-950 border border-sky-200 dark:border-forest-800 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-extrabold text-sky-700 dark:text-sky-300"><i class="bi bi-envelope-fill mr-1"></i> Email Warung</p>
                        <p class="text-slate-600 dark:text-emerald-200 mt-0.5"><?= esc($emailTo) ?></p>
                    </div>
                    <a href="mailto:<?= esc($emailTo) ?>" class="px-3 py-1.5 rounded-lg bg-sky-600 text-white font-bold">Kirim Email</a>
                </div>

                <div class="p-3.5 rounded-xl bg-limebrand-500/15 border border-limebrand-500/40 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-extrabold text-forest-900 dark:text-limebrand-400"><i class="bi bi-chat-dots-fill mr-1"></i> Live Chat di Website</p>
                        <p class="text-slate-600 dark:text-emerald-200 mt-0.5">Klik tombol Live Chat di pojok kanan bawah kapan saja.</p>
                    </div>
                    <button type="button" @click="chatOpen = true; pollLiveChat();"
                            class="px-3 py-1.5 rounded-lg bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Buka Chat</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
