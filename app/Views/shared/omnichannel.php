<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$prefix = $routePrefix ?? 'admin';
$flt    = $filters ?? ['channel' => '', 'status' => '', 'q' => ''];
?>
<div class="space-y-6" x-data="{ showManual: false }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-extrabold">Kotak Masuk Digital Terpadu (<?= (int) ($unreadCount ?? 0) ?> Pesan Baru)</h2>
            <p class="text-xs text-slate-500 dark:text-emerald-300/70">Semua pesan dari Live Chat, Form Kontak Web, WhatsApp, Instagram, dan Email masuk ke satu layar untuk dibalas atau dijadikan tiket komplain.</p>
        </div>
        <button type="button" @click="showManual = !showManual"
                class="px-4 py-2.5 rounded-xl bg-limebrand-500 text-forest-900 text-xs font-extrabold shadow">
            <i class="bi bi-plus-circle-fill mr-1"></i> Catat Pesan WA / IG / Email Masuk
        </button>
    </div>

    <!-- Form Rekam Pesan dari Saluran Eksternal -->
    <form x-show="showManual" x-cloak action="<?= site_url($prefix . '/inbox/simpan') ?>" method="post"
          class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3.5 text-xs shadow-sm">
        <?= csrf_field() ?>
        <h3 class="font-extrabold text-sm">Rekam Pesan Pelanggan dari WhatsApp, Instagram, atau Email</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <select name="channel" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="whatsapp">WhatsApp</option>
                <option value="instagram">Instagram DM</option>
                <option value="email">Email</option>
                <option value="contact_form">Form Kontak</option>
                <option value="live_chat">Live Chat</option>
            </select>
            <input type="text" name="sender_name" required placeholder="Nama Pengirim *" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="sender_phone" placeholder="No. WA / HP" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="email" name="sender_email" placeholder="Email Pengirim" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="sender_handle" placeholder="Akun IG (@...)" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
            <input type="text" name="subject" placeholder="Topik / Subjek" class="px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <textarea name="message" rows="2" required placeholder="Isi pesan pelanggan..." class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700"></textarea>
        <button type="submit" class="px-5 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-limebrand-500 dark:text-forest-900 font-extrabold">Masukkan ke Inbox</button>
    </form>

    <!-- Filter -->
    <form method="get" class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-4 grid grid-cols-1 md:grid-cols-12 gap-3 text-xs items-end">
        <div class="md:col-span-5">
            <label class="block font-bold mb-1">Cari Pengirim / Isi Pesan</label>
            <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="Nama, HP, email, pesan..."
                   class="w-full px-3.5 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
        </div>
        <div class="md:col-span-3">
            <label class="block font-bold mb-1">Saluran</label>
            <select name="channel" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Saluran</option>
                <?php foreach ($channels ?? [] as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>" <?= $flt['channel'] === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block font-bold mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                <option value="">Semua Status</option>
                <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                    <option value="<?= esc($sk) ?>" <?= $flt['status'] === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Filter</button>
            <a href="<?= site_url($prefix . '/inbox') ?>" class="py-2 px-3 rounded-xl border border-slate-200 dark:border-forest-700 font-semibold">Reset</a>
        </div>
    </form>

    <!-- Daftar Pesan -->
    <div class="space-y-4">
        <?php if (empty($messages)): ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-8 text-center text-xs text-slate-500">
                Belum ada pesan masuk di kotak masuk digital.
            </div>
        <?php endif; ?>
        <?php foreach ($messages ?? [] as $m): ?>
            <div class="rounded-2xl bg-white dark:bg-forest-900 border border-slate-200 dark:border-forest-800 p-5 space-y-3 text-xs shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full font-bold bg-limebrand-500/20 text-forest-900 dark:text-limebrand-400">
                            <?= esc($channels[$m['channel']] ?? $m['channel']) ?>
                        </span>
                        <span class="font-extrabold text-sm text-slate-900 dark:text-white"><?= esc($m['sender_name']) ?></span>
                        <?php if (! empty($m['member_id'])): ?>
                            <a href="<?= site_url($prefix . '/pelanggan/' . (int) $m['member_id']) ?>" class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300 font-bold">
                                Member: <?= esc($m['member_nama']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full font-bold uppercase bg-slate-100 dark:bg-forest-800">
                            <?= esc($statuses[$m['status']] ?? $m['status']) ?>
                        </span>
                        <span class="text-[11px] text-slate-400"><?= esc(indo_date($m['created_at'], true)) ?></span>
                    </div>
                </div>

                <div>
                    <?php if (! empty($m['subject'])): ?>
                        <p class="font-bold text-slate-800 dark:text-emerald-100"><?= esc($m['subject']) ?></p>
                    <?php endif; ?>
                    <p class="text-slate-600 dark:text-emerald-200/90 mt-1 leading-relaxed"><?= nl2br(esc($m['message'])) ?></p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        <?= esc($m['sender_phone'] ?: '') ?> <?= esc($m['sender_email'] ?: '') ?> <?= esc($m['sender_handle'] ?: '') ?>
                    </p>
                </div>

                <?php if (! empty($m['reply_text'])): ?>
                    <div class="p-3 rounded-xl bg-limebrand-500/10 border border-limebrand-500/30">
                        <p class="font-bold text-forest-900 dark:text-limebrand-400">Balasan (<?= esc($m['staff_nama'] ?: 'Tim Warung') ?> &middot; <?= esc(indo_date($m['replied_at'], true)) ?>):</p>
                        <p class="mt-0.5"><?= nl2br(esc($m['reply_text'])) ?></p>
                    </div>
                <?php endif; ?>

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 dark:border-forest-800">
                    <form action="<?= site_url($prefix . '/inbox/balas/' . (int) $m['id']) ?>" method="post" class="flex-1 min-w-[240px] flex gap-2">
                        <?= csrf_field() ?>
                        <input type="text" name="reply_text" required placeholder="Tulis balasan cepat untuk pelanggan..."
                               class="flex-1 px-3 py-2 rounded-xl bg-forest-50 dark:bg-forest-950 border border-slate-200 dark:border-forest-700">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-forest-900 dark:bg-limebrand-500 text-white dark:text-forest-900 font-bold">Balas</button>
                    </form>

                    <?php if (! empty($m['converted_complaint_id'])): ?>
                        <a href="<?= site_url($prefix . '/komplain/' . (int) $m['converted_complaint_id']) ?>"
                           class="px-3.5 py-2 rounded-xl bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 font-bold">
                            <i class="bi bi-ticket-detailed mr-1"></i> Lihat Tiket <?= esc($m['nomor_tiket']) ?>
                        </a>
                    <?php else: ?>
                        <form action="<?= site_url($prefix . '/inbox/tiket/' . (int) $m['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-300 text-rose-700 dark:border-rose-700 dark:text-rose-300 font-bold hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                <i class="bi bi-headset mr-1"></i> Jadikan Tiket Komplain
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
