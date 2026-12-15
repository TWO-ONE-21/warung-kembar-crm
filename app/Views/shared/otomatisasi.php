<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$cfg = $config ?? [];
?>
<div class="space-y-6" x-data="{ previewModal: false, previewSubject: '', previewHtml: '' }">
    <div class="rounded-2xl bg-forest-900 text-white p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-limebrand-400">Otomatisasi Promosi &amp; Pengingat Pelanggan</h2>
            <p class="text-xs text-emerald-100/80 mt-0.5">
                Sistem mengirim ucapan ulang tahun + voucher, promo kangen pelanggan pasif (&ge;<?= (int) ($cfg['inactive_days'] ?? 30) ?> hari), dan pengingat pembayaran/bon secara otomatis maupun manual.
            </p>
        </div>
        <form action="<?= site_url('owner/otomatisasi/jalankan') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-limebrand-500 hover:bg-limebrand-400 text-forest-900 text-xs font-extrabold shadow">
                <i class="bi bi-play-circle-fill mr-1"></i> Jalankan Pemeriksaan Otomatis Sekarang
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form action="<?= site_url('owner/otomatisasi/simpan') ?>" method="post"
              class="lg:col-span-6 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-4 text-xs shadow-sm">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm border-b border-slate-100 dark:border-forest-800 pb-2">Aturan Otomatis &amp; Konfigurasi Email SMTP</h3>

            <div class="space-y-2.5">
                <label class="flex items-center gap-2 font-bold">
                    <input type="checkbox" name="enabled" value="1" <?= ! empty($cfg['enabled']) ? 'checked' : '' ?> class="rounded">
                    <span>Aktifkan Otomatisasi Harian Warung Kembar</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="birthday_enabled" value="1" <?= ! empty($cfg['birthday_enabled']) ? 'checked' : '' ?> class="rounded">
                    <span>Kirim Email &amp; Notifikasi Ucapan Ulang Tahun</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="winback_enabled" value="1" <?= ! empty($cfg['winback_enabled']) ? 'checked' : '' ?> class="rounded">
                    <span>Kirim Promo Kangen untuk Pelanggan Tidak Belanja</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="payment_reminder_enabled" value="1" <?= ! empty($cfg['payment_reminder_enabled']) ? 'checked' : '' ?> class="rounded">
                    <span>Kirim Pengingat Pembayaran Pesanan &amp; Buku Bon Jatuh Tempo</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block font-bold mb-1">Batas Hari Pasif</label>
                    <input type="number" name="inactive_days" min="7" value="<?= (int) ($cfg['inactive_days'] ?? 30) ?>"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Kode Voucher Ultah</label>
                    <input type="text" name="birthday_voucher_code" value="<?= esc($cfg['birthday_voucher_code'] ?? 'KEMBAR10') ?>"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Kode Promo Kangen</label>
                    <input type="text" name="winback_voucher_code" value="<?= esc($cfg['winback_voucher_code'] ?? 'WINBACK10K') ?>"
                           class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-forest-800 space-y-3">
                <label class="flex items-center gap-2 font-bold">
                    <input type="checkbox" name="smtp_enabled" value="1" <?= ! empty($cfg['smtp_enabled']) ? 'checked' : '' ?> class="rounded">
                    <span>Kirim Langsung via SMTP (Gmail / Mail Server)</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <input type="text" name="smtp_host" value="<?= esc($cfg['smtp_host'] ?? 'smtp.gmail.com') ?>" placeholder="SMTP Host" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="number" name="smtp_port" value="<?= (int) ($cfg['smtp_port'] ?? 587) ?>" placeholder="Port" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <select name="smtp_crypto" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <option value="tls" <?= ($cfg['smtp_crypto'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                        <option value="ssl" <?= ($cfg['smtp_crypto'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                        <option value="" <?= ($cfg['smtp_crypto'] ?? '') === '' ? 'selected' : '' ?>>Tanpa Enkripsi</option>
                    </select>
                    <input type="text" name="smtp_user" value="<?= esc($cfg['smtp_user'] ?? '') ?>" placeholder="Email / Username SMTP" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="password" name="smtp_pass" placeholder="App Password SMTP (opsional)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <input type="email" name="from_email" value="<?= esc($cfg['from_email'] ?? 'halo@warungkembar.id') ?>" placeholder="Email Pengirim" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <input type="hidden" name="from_name" value="<?= esc($cfg['from_name'] ?? 'Warung Kembar') ?>">
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">
                Simpan Pengaturan
            </button>
        </form>

        <form action="<?= site_url('owner/otomatisasi/kirim-manual') ?>" method="post"
              x-data="{ targetMode: 'member' }"
              class="lg:col-span-6 rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3.5 text-xs shadow-sm h-fit">
            <?= csrf_field() ?>
            <h3 class="font-extrabold text-sm border-b border-slate-100 dark:border-forest-800 pb-2">Kirim Email Penawaran Personal</h3>
            <div>
                <label class="block font-bold mb-1.5">Tujuan Penerima *</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center gap-2 px-3 py-2 rounded-xl border cursor-pointer transition"
                           :class="targetMode === 'member' ? 'bg-limebrand-500/15 border-limebrand-500 text-forest-900 dark:text-limebrand-400 font-bold' : 'bg-forest-50 dark:bg-forest-950 border-slate-200 dark:border-forest-700'">
                        <input type="radio" name="target_mode" value="member" x-model="targetMode" class="accent-forest-900">
                        <span>Member Terdaftar</span>
                    </label>
                    <label class="flex items-center gap-2 px-3 py-2 rounded-xl border cursor-pointer transition"
                           :class="targetMode === 'custom' ? 'bg-limebrand-500/15 border-limebrand-500 text-forest-900 dark:text-limebrand-400 font-bold' : 'bg-forest-50 dark:bg-forest-950 border-slate-200 dark:border-forest-700'">
                        <input type="radio" name="target_mode" value="custom" x-model="targetMode" class="accent-forest-900">
                        <span>Ketik Email Lain</span>
                    </label>
                </div>
            </div>
            <div x-show="targetMode === 'member'">
                <label class="block font-bold mb-1">Pilih Pelanggan Member *</label>
                <select name="member_id" :required="targetMode === 'member'" class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">-- Pilih Member --</option>
                    <?php foreach ($members ?? [] as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div x-show="targetMode === 'custom'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold mb-1">Alamat Email Tujuan *</label>
                    <input type="email" name="custom_email" :required="targetMode === 'custom'" placeholder="contoh@email.com"
                           class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Nama Penerima (Opsional)</label>
                    <input type="text" name="custom_name" placeholder="Default: Pelanggan"
                           class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                </div>
            </div>
            <div>
                <label class="block font-bold mb-1">Subjek Email *</label>
                <input type="text" name="subject" required placeholder="Mis. Paket Hemat Sembako Mingguan Khusus Anda"
                       class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            </div>
            <div>
                <label class="block font-bold mb-1">Isi Pesan *</label>
                <textarea name="pesan" rows="5" required placeholder="Tulis sapaan dan info promo untuk pelanggan..."
                          class="w-full px-3 py-2.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 font-extrabold">
                Kirim Email Sekarang
            </button>
        </form>
    </div>

    <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-forest-800 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-extrabold text-sm">Riwayat Email Keluar &amp; Pratinjau (Outbox)</h3>
                <p class="text-xs text-slate-500 dark:text-emerald-300/70">Semua ucapan ulang tahun, promo kangen, pengingat bon/pesanan, dan notifikasi komplain tercatat di sini.</p>
            </div>
            <form method="get" class="flex gap-2 text-xs">
                <select name="type" class="px-3 py-1.5 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($emailTypes ?? [] as $tk => $tl): ?>
                        <option value="<?= esc($tk) ?>" <?= ($typeFilter ?? '') === $tk ? 'selected' : '' ?>><?= esc($tl) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-forest-50 dark:bg-forest-950 text-slate-500 uppercase whitespace-nowrap">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Jenis</th>
                        <th class="px-4 py-3 text-left">Penerima</th>
                        <th class="px-4 py-3 text-left">Subjek</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Pratinjau</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-forest-800">
                    <?php if (empty($emailLogs)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada email keluar yang tercatat.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($emailLogs ?? [] as $e): ?>
                        <tr class="hover:bg-forest-50/40 dark:hover:bg-forest-800/30">
                            <td class="px-4 py-3 whitespace-nowrap text-slate-400"><?= esc(indo_date($e['created_at'], true)) ?></td>
                            <td class="px-4 py-3 whitespace-nowrap font-bold"><?= esc($emailTypes[$e['automation_type']] ?? $e['automation_type']) ?></td>
                            <td class="px-4 py-3">
                                <p class="font-bold"><?= esc($e['recipient_name']) ?></p>
                                <p class="text-[11px] text-slate-400"><?= esc($e['recipient_email']) ?></p>
                            </td>
                            <td class="px-4 py-3 max-w-sm">
                                <p class="font-bold truncate"><?= esc($e['subject']) ?></p>
                                <p class="text-[11px] text-slate-400 truncate"><?= esc($e['body_preview']) ?></p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] <?= ($e['status'] ?? '') === 'sent' ? 'bg-emerald-100 text-emerald-800' : 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300' ?>">
                                    <?= ($e['status'] ?? '') === 'sent' ? 'Terkirim SMTP' : 'Tersimpan Outbox' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button"
                                        @click="previewSubject = <?= htmlspecialchars(json_encode($e['subject']), ENT_QUOTES, 'UTF-8') ?>; previewHtml = <?= htmlspecialchars(json_encode($e['body_html'] ?? ''), ENT_QUOTES, 'UTF-8') ?>; previewModal = true;"
                                        class="px-3 py-1 rounded-lg border border-slate-200 dark:border-forest-700 font-bold hover:bg-slate-100 dark:hover:bg-forest-800">
                                    Lihat Email
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div @click.outside="previewModal = false" class="w-full max-w-2xl rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-700 overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-forest-800 flex items-center justify-between">
                <h4 class="font-extrabold text-sm" x-text="previewSubject"></h4>
                <button type="button" @click="previewModal = false" class="text-slate-400 hover:text-slate-700 dark:hover:text-white"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="p-4 max-h-[75vh] overflow-y-auto bg-slate-100" x-html="previewHtml"></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
