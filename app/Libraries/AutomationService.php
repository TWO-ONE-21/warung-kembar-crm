<?php

namespace App\Libraries;

use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\ProfilTokoModel;

class AutomationService
{
    /**
     * Menjalankan 3 aturan otomasi E-CRM:
     * 1. Ucapan Ulang Tahun + Voucher Spesial
     * 2. Promo Kangen untuk pelanggan pasif >= N hari (default 30 hari)
     * 3. Pengingat pembayaran pesanan online belum lunas & bon jatuh tempo
     *
     * @return array{ok: bool, skipped: bool, summary: array{birthday: int, winback: int, payment_reminder: int}}
     */
    public function runDailyAutomation(bool $force = false, ?int $triggeredBy = null): array
    {
        $profilModel = new ProfilTokoModel();
        $profilRow   = $profilModel->first();
        $cfg         = $profilModel->getAutomationConfig();
        $today       = date('Y-m-d');

        $summary = ['birthday' => 0, 'winback' => 0, 'payment_reminder' => 0];

        if (! $force) {
            if (empty($cfg['enabled']) || ($cfg['last_daily_run'] ?? '') === $today) {
                return ['ok' => true, 'skipped' => true, 'summary' => $summary];
            }
        }

        $db          = db_connect();
        $dispatcher  = new EmailDispatcher();
        $notif       = new NotifikasiModel();
        $memberModel = new MemberModel();
        $kuponModel  = new KuponModel();
        $namaToko    = (string) ($profilRow['nama_toko'] ?? 'Warung Kembar');

        // 1. Ucapan Ulang Tahun Member Hari Ini
        if (! empty($cfg['birthday_enabled'])) {
            $bdayVoucher = (string) ($cfg['birthday_voucher_code'] ?? 'KEMBAR10');
            if (! $kuponModel->where('kode', $bdayVoucher)->where('aktif', 'Y')->first()) {
                $bdayVoucher = 'KEMBAR10';
            }

            $todayMmDd = date('m-d');
            $members   = $memberModel->where('tanggal_lahir IS NOT NULL', null, false)->findAll();
            foreach ($members as $m) {
                if (substr((string) $m['tanggal_lahir'], 5, 5) !== $todayMmDd) {
                    continue;
                }
                $alreadyYear = $db->table('email_logs')
                    ->where('member_id', (int) $m['id'])
                    ->where('automation_type', 'birthday')
                    ->where('YEAR(created_at)', date('Y'))
                    ->countAllResults();
                if ($alreadyYear > 0) {
                    continue;
                }

                $msgHtml = '<p>Selamat Ulang Tahun dari seluruh keluarga <strong>' . htmlspecialchars($namaToko, ENT_QUOTES, 'UTF-8') . '</strong>! '
                    . 'Semoga sehat selalu, rezeki lancar, dan bahagia bersama keluarga.</p>'
                    . '<p>Sebagai kado kecil hari spesial Anda, gunakan kode voucher <strong>' . htmlspecialchars($bdayVoucher, ENT_QUOTES, 'UTF-8') . '</strong> saat checkout di website maupun kasir warung.</p>';

                $res = $dispatcher->dispatch(
                    (string) $m['email'],
                    (string) $m['nama'],
                    'Selamat Ulang Tahun dari ' . $namaToko . ' + Kado Voucher!',
                    'Selamat Ulang Tahun!',
                    $msgHtml,
                    'birthday',
                    (int) $m['id'],
                    $triggeredBy,
                    site_url('promo'),
                    'Pakai Voucher Sekarang'
                );

                if ($res['ok']) {
                    $summary['birthday']++;
                    $notif->notifyMember(
                        (int) $m['id'],
                        'Selamat Ulang Tahun!',
                        'Hadiah spesial dari ' . $namaToko . ': gunakan kode ' . $bdayVoucher . ' hari ini!',
                        site_url('promo'),
                        'success'
                    );
                }
            }
        }

        // 2. Promo Win-Back Pelanggan Pasif >= N Hari (default 30 hari)
        if (! empty($cfg['winback_enabled'])) {
            $winDays    = max(7, (int) ($cfg['inactive_days'] ?? 30));
            $winVoucher = (string) ($cfg['winback_voucher_code'] ?? 'WINBACK10K');
            if (! $kuponModel->where('kode', $winVoucher)->where('aktif', 'Y')->first()) {
                $winVoucher = 'WINBACK10K';
            }

            $rows = $db->table('members m')
                ->select('m.*, MAX(p.created_at) AS last_order_at')
                ->join('pesanan p', 'p.member_id = m.id AND p.status = "Selesai"', 'left')
                ->groupBy('m.id')
                ->get()
                ->getResultArray();

            $cutoffTs = strtotime('-' . $winDays . ' days');
            foreach ($rows as $r) {
                $refDate = $r['last_order_at'] ?: ($r['created_at'] ?? null);
                $refTs   = $refDate ? strtotime((string) $refDate) : false;
                if ($refTs === false || $refTs > $cutoffTs) {
                    continue;
                }

                $alreadyRecent = $db->table('email_logs')
                    ->where('member_id', (int) $r['id'])
                    ->where('automation_type', 'winback_30d')
                    ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')))
                    ->countAllResults();
                if ($alreadyRecent > 0) {
                    continue;
                }

                $daysIdle = (int) floor((time() - $refTs) / 86400);
                $msgHtml  = '<p>Sudah sekitar <strong>' . $daysIdle . ' hari</strong> sejak belanja terakhir Anda di ' . htmlspecialchars($namaToko, ENT_QUOTES, 'UTF-8') . '. Kami kangen dengan kunjungan Anda!</p>'
                    . '<p>Stok sembako segar &amp; jajanan favorit kembali lengkap hari ini. Gunakan kode promo kangen <strong>' . htmlspecialchars($winVoucher, ENT_QUOTES, 'UTF-8') . '</strong> untuk potongan belanja spesial Anda.</p>';

                $res = $dispatcher->dispatch(
                    (string) $r['email'],
                    (string) $r['nama'],
                    'Kami Kangen! Ada Voucher ' . $winVoucher . ' dari ' . $namaToko,
                    'Voucher Kangen Khusus Untuk Anda',
                    $msgHtml,
                    'winback_30d',
                    (int) $r['id'],
                    $triggeredBy,
                    site_url('/'),
                    'Belanja di Warung'
                );

                if ($res['ok']) {
                    $summary['winback']++;
                    $notif->notifyMember(
                        (int) $r['id'],
                        'Promo Kangen ' . $winVoucher,
                        'Sudah ' . $daysIdle . ' hari belum mampir. Yuk pakai voucher ' . $winVoucher . '!',
                        site_url('promo'),
                        'info'
                    );
                }
            }
        }

        // 3. Pengingat Pembayaran Pesanan & Buku Bon Jatuh Tempo (H-3 s/d Terlambat)
        if (! empty($cfg['payment_reminder_enabled'])) {
            // 3A. Pesanan transfer/qris belum dibayar
            $unpaidOrders = $db->table('pesanan p')
                ->select('p.*, m.email AS member_email, m.nama AS member_nama')
                ->join('members m', 'm.id = p.member_id', 'inner')
                ->where('p.status_bayar', 'unpaid')
                ->whereIn('p.pembayaran', ['transfer', 'qris'])
                ->whereIn('p.status', ['Menunggu Pembayaran', 'Menunggu Konfirmasi'])
                ->get()
                ->getResultArray();

            foreach ($unpaidOrders as $uo) {
                $mid = (int) $uo['member_id'];
                if ($this->hasRecentPaymentReminder($db, $mid)) {
                    continue;
                }
                $msgHtml = '<p>Kami mengingatkan bahwa pesanan <strong>' . htmlspecialchars((string) $uo['kode_invoice'], ENT_QUOTES, 'UTF-8') . '</strong> senilai <strong>' . rupiah($uo['total']) . '</strong> masih menunggu penyelesaian pembayaran.</p>'
                    . '<p>Jika sudah melakukan transfer atau scan QRIS, silakan unggah bukti bayar di halaman detail pesanan Anda agar segera kami siapkan.</p>';

                $res = $dispatcher->dispatch(
                    (string) $uo['member_email'],
                    (string) $uo['member_nama'],
                    'Pengingat Pembayaran Pesanan ' . $uo['kode_invoice'],
                    'Menunggu Pembayaran Pesanan',
                    $msgHtml,
                    'payment_reminder',
                    $mid,
                    $triggeredBy,
                    site_url('pesanan/' . (int) $uo['id']),
                    'Cek & Bayar Pesanan'
                );
                if ($res['ok']) {
                    $summary['payment_reminder']++;
                    $notif->notifyMember(
                        $mid,
                        'Pengingat Pembayaran ' . $uo['kode_invoice'],
                        'Pesanan senilai ' . rupiah($uo['total']) . ' menunggu konfirmasi pembayaran.',
                        site_url('pesanan/' . (int) $uo['id']),
                        'warning'
                    );
                }
            }

            // 3B. Buku Bon Jatuh Tempo <= 3 hari / Terlambat
            $dueBons = $db->table('hutang_pelanggan h')
                ->select('h.*, m.email AS member_email, m.nama AS member_nama')
                ->join('members m', 'm.id = h.member_id', 'inner')
                ->where('h.status !=', 'lunas')
                ->where('h.sisa_hutang >', 0)
                ->where('h.jatuh_tempo <=', date('Y-m-d', strtotime('+3 days')))
                ->get()
                ->getResultArray();

            foreach ($dueBons as $bon) {
                $mid = (int) $bon['member_id'];
                if ($this->hasRecentPaymentReminder($db, $mid)) {
                    continue;
                }
                $msgHtml = '<p>Pengingat halus mengenai catatan Buku Bon <strong>' . htmlspecialchars((string) $bon['kode_bon'], ENT_QUOTES, 'UTF-8') . '</strong> dengan sisa tagihan <strong>' . rupiah($bon['sisa_hutang']) . '</strong> (jatuh tempo ' . indo_date($bon['jatuh_tempo']) . ').</p>'
                    . '<p>Anda dapat mencicil atau melunasi langsung saat mampir ke ' . htmlspecialchars($namaToko, ENT_QUOTES, 'UTF-8') . '.</p>';

                $res = $dispatcher->dispatch(
                    (string) $bon['member_email'],
                    (string) $bon['member_nama'],
                    'Pengingat Buku Bon ' . $bon['kode_bon'] . ' — ' . $namaToko,
                    'Pengingat Catatan Bon Warung',
                    $msgHtml,
                    'payment_reminder',
                    $mid,
                    $triggeredBy,
                    site_url('member/hutang'),
                    'Lihat Rincian Bon Saya'
                );
                if ($res['ok']) {
                    $summary['payment_reminder']++;
                    $notif->notifyMember(
                        $mid,
                        'Pengingat Bon ' . $bon['kode_bon'],
                        'Sisa bon ' . rupiah($bon['sisa_hutang']) . ' jatuh tempo ' . indo_date($bon['jatuh_tempo']) . '.',
                        site_url('member/hutang'),
                        'warning'
                    );
                }
            }
        }

        // Simpan timestamp eksekusi terakhir
        $cfg['last_daily_run'] = $today;
        $cfg['last_run_at']    = date('Y-m-d H:i:s');
        if ($profilRow) {
            $profilModel->update((int) $profilRow['id'], [
                'automation_config_json' => json_encode($cfg),
                'updated_at'             => date('Y-m-d H:i:s'),
            ]);
        }

        $totalSent = array_sum($summary);
        if ($force || $totalSent > 0) {
            ActivityLogger::record(
                'run_automation',
                'otomatisasi',
                'Menjalankan otomasi E-CRM (Ultah: ' . $summary['birthday'] . ', Win-Back: ' . $summary['winback'] . ', Tagihan/Bon: ' . $summary['payment_reminder'] . ')',
                $triggeredBy ? [] : ['actor_type' => 'system', 'actor_id' => 0, 'actor_name' => 'Otomasi Harian Warung', 'actor_role' => 'system']
            );
        }

        return ['ok' => true, 'skipped' => false, 'summary' => $summary];
    }

    private function hasRecentPaymentReminder($db, int $memberId): bool
    {
        return $db->table('email_logs')
            ->where('member_id', $memberId)
            ->where('automation_type', 'payment_reminder')
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-3 days')))
            ->countAllResults() > 0;
    }
}
