<?php

namespace App\Controllers;

use App\Controllers\Traits\StaffSharedActionsTrait;
use App\Libraries\ActivityLogger;
use App\Libraries\AutomationService;
use App\Libraries\EmailDispatcher;
use App\Models\ActivityLogModel;
use App\Models\EmailLogModel;
use App\Models\HutangPelangganModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\ProfilTokoModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;
use App\Models\UserModel;

class OwnerController extends BaseController
{
    use StaffSharedActionsTrait;

    protected function staffPrefix(): string
    {
        return 'owner';
    }

    public function dashboard(): string
    {
        (new AutomationService())->runDailyAutomation(false);

        $rfmModel    = new RfmAnalyticsModel();
        $pesananModel = new PesananModel();
        $produkModel  = new ProdukModel();
        $bonModel     = new HutangPelangganModel();

        $matrix    = $rfmModel->getCustomerMatrix();
        $kpis      = $rfmModel->getOwnerKpis($matrix);
        $dist      = $rfmModel->getSegmentDistribution($matrix);
        $revSeries = $pesananModel->getMonthlyRevenueSeries(6);
        $catSeries = $pesananModel->getSalesByCategory();

        return view('owner/dashboard', $this->getStaffViewData([
            'title'          => 'Dashboard Analitik Owner',
            'activeMenu'     => 'dashboard',
            'kpis'           => $kpis,
            'execIndicators' => $rfmModel->getExecutiveIndicators($matrix),
            'segmentDist'    => $dist,
            'revSeries'      => $revSeries,
            'catSeries'      => $catSeries,
            'leaderboard'    => $rfmModel->getLeaderboard(5, $matrix),
            'lowStocks'      => $produkModel->getLowStockProducts(5),
            'expiringList'   => $produkModel->getExpiringOrExpiredProducts(14, 5),
            'dueBonList'     => $bonModel->getDueAndOverdueAlerts(3, 5),
        ]));
    }

    public function rfm(): string
    {
        $rfmModel = new RfmAnalyticsModel();
        $matrix   = $rfmModel->getCustomerMatrix();

        return view('owner/rfm', $this->getStaffViewData([
            'title'       => 'Analitik RFM & Loyalitas Pelanggan',
            'activeMenu'  => 'rfm',
            'matrix'      => $matrix,
            'segmentDist' => $rfmModel->getSegmentDistribution($matrix),
            'segments'    => RfmAnalyticsModel::SEGMENTS,
            'leaderboard' => $rfmModel->getLeaderboard(10, $matrix),
            'rfmConfig'   => (new ProfilTokoModel())->getRfmConfig(),
        ]));
    }

    public function profil(): string
    {
        $model = new ProfilTokoModel();

        return view('owner/profil', $this->getStaffViewData([
            'title'      => 'Pengaturan Warung, Target & Cadangan Data',
            'activeMenu' => 'profil',
            'profil'     => $model->getProfil(),
            'banks'      => array_values(bank_toko_list()),
            'rfmConfig'  => $model->getRfmConfig(),
            'targets'    => (new TargetPenjualanModel())->getAllOrdered(),
        ]));
    }

    public function simpanProfil()
    {
        $model   = new ProfilTokoModel();
        $current = $model->first();

        $namaToko    = trim((string) $this->request->getPost('nama_toko'));
        $namaPemilik = trim((string) $this->request->getPost('nama_pemilik'));
        if ($namaToko === '' || $namaPemilik === '') {
            return redirect()->to(site_url('owner/profil'))->with('error', 'Nama warung dan nama pemilik wajib diisi.');
        }

        $bankKode = (array) ($this->request->getPost('bank_kode') ?? []);
        $bankNama = (array) ($this->request->getPost('bank_nama') ?? []);
        $bankNo   = (array) ($this->request->getPost('bank_nomor') ?? []);
        $bankAn   = (array) ($this->request->getPost('bank_atas_nama') ?? []);
        $rekening = [];

        foreach ($bankNama as $idx => $bn) {
            $bn = trim((string) $bn);
            if ($bn === '') {
                continue;
            }
            $kd = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) ($bankKode[$idx] ?? $bn)));
            if ($kd === '') {
                $kd = 'bank' . ($idx + 1);
            }
            $rekening[] = [
                'kode'      => $kd,
                'bank'      => $bn,
                'nomor'     => trim((string) ($bankNo[$idx] ?? 'xyz')) ?: 'xyz',
                'atas_nama' => trim((string) ($bankAn[$idx] ?? 'xyz')) ?: 'xyz',
            ];
        }
        if (empty($rekening)) {
            $rekening = ProfilTokoModel::defaultRekening();
        }

        $payload = [
            'nama_toko'       => $namaToko,
            'nama_pemilik'    => $namaPemilik,
            'nmid'            => trim((string) $this->request->getPost('nmid')) ?: 'xyz',
            'alamat'          => trim((string) $this->request->getPost('alamat')) ?: 'xyz',
            'maps_url'        => trim((string) $this->request->getPost('maps_url')) ?: 'xyz',
            'jam_buka'          => trim((string) $this->request->getPost('jam_buka')) ?: 'xyz',
            'no_wa'             => trim((string) $this->request->getPost('no_wa')) ?: 'xyz',
            'contact_email'     => trim((string) $this->request->getPost('contact_email')) ?: 'halo@warungkembar.id',
            'contact_instagram' => trim((string) $this->request->getPost('contact_instagram')) ?: '@warungkembar.id',
            'sejarah_singkat'   => trim((string) $this->request->getPost('sejarah_singkat')) ?: 'xyz',
            'visi_misi'       => trim((string) $this->request->getPost('visi_misi')) ?: 'xyz',
            'rekening_json'   => json_encode($rekening, JSON_UNESCAPED_UNICODE),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        foreach (['qris_image', 'foto_outlet', 'foto_owner', 'foto_suasana'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (! $file->isValid() || $file->hasMoved()) {
                    return redirect()->to(site_url('owner/profil'))->with('error', 'Gagal mengunggah file ' . $field . '.');
                }
                $ext = strtolower($file->getExtension() ?: $file->getClientExtension());
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                    return redirect()->to(site_url('owner/profil'))->with('error', 'Format file ' . $field . ' harus JPG/PNG/WEBP/SVG.');
                }
                $dir = FCPATH . 'uploads/toko';
                if (! is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $newName = $field . '_' . $file->getRandomName();
                $file->move($dir, $newName);
                $payload[$field] = 'uploads/toko/' . $newName;
            }
        }

        if ($current) {
            $model->update((int) $current['id'], $payload);
        } else {
            $payload['rfm_config_json'] = json_encode(ProfilTokoModel::defaultRfmConfig());
            $model->insert($payload);
        }

        return redirect()->to(site_url('owner/profil'))->with('success', 'Profil Warung Kembar, rekening & aset dokumentasi berhasil disimpan.');
    }

    public function simpanTarget()
    {
        $tahun   = (int) $this->request->getPost('tahun');
        $bulan   = (int) $this->request->getPost('bulan');
        $nominal = (int) $this->request->getPost('target_nominal');

        if ($tahun < 2020 || $tahun > 2100 || $bulan < 1 || $bulan > 12 || $nominal < 0) {
            return redirect()->to(site_url('owner/profil'))->with('error', 'Periode atau nominal target tidak valid.');
        }

        (new TargetPenjualanModel())->upsertTarget($tahun, $bulan, $nominal, (int) session()->get('staff_id'));

        return redirect()->to(site_url('owner/profil'))->with('success', 'Target penjualan bulanan berhasil disimpan.');
    }

    public function simpanRfmConfig()
    {
        $config = [
            'recency' => [
                's5' => max(1, (int) $this->request->getPost('r_s5')),
                's4' => max(2, (int) $this->request->getPost('r_s4')),
                's3' => max(3, (int) $this->request->getPost('r_s3')),
                's2' => max(4, (int) $this->request->getPost('r_s2')),
            ],
            'frequency' => [
                's5' => max(5, (int) $this->request->getPost('f_s5')),
                's4' => max(4, (int) $this->request->getPost('f_s4')),
                's3' => max(3, (int) $this->request->getPost('f_s3')),
                's2' => max(2, (int) $this->request->getPost('f_s2')),
            ],
            'monetary' => [
                's5' => max(10000, (int) $this->request->getPost('m_s5')),
                's4' => max(5000, (int) $this->request->getPost('m_s4')),
                's3' => max(3000, (int) $this->request->getPost('m_s3')),
                's2' => max(1000, (int) $this->request->getPost('m_s2')),
            ],
        ];

        $model   = new ProfilTokoModel();
        $current = $model->first();
        if ($current) {
            $model->update((int) $current['id'], [
                'rfm_config_json' => json_encode($config),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(site_url('owner/profil'))->with('success', 'Konfigurasi ambang batas skor RFM berhasil diperbarui.');
    }

    public function backupDb()
    {
        $db     = db_connect();
        $tables = [
            'users', 'members', 'produk', 'kupon', 'pesanan', 'pesanan_item',
            'keranjang_aktif', 'ulasan_pesanan', 'notifikasi', 'target_penjualan',
            'profil_toko', 'hutang_pelanggan', 'hutang_pembayaran', 'kulakan_stok', 'arus_kas',
            'customer_interactions', 'complaints', 'complaint_replies', 'omnichannel_messages',
            'email_logs', 'activity_logs',
        ];

        $sql  = "-- Backup Database Warung Kembar CRM\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (! $db->tableExists($table)) {
                continue;
            }
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = $db->table($table)->get()->getResultArray();
            if (! empty($rows)) {
                $colList = implode(', ', array_map(static fn ($c) => "`{$c}`", array_keys($rows[0])));
                foreach ($rows as $row) {
                    $vals = array_map(static fn ($v) => $v === null ? 'NULL' : $db->escape($v), $row);
                    $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $filename = 'backup_warung_kembar_crm_' . date('Ymd_His') . '.sql';

        return $this->response
            ->setHeader('Content-Type', 'application/sql; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($sql);
    }

    public function staff(): string
    {
        $userModel = new UserModel();
        $staffList = $userModel->getStaffAccounts();

        $activeCount = count(array_filter($staffList, static fn ($s) => ($s['aktif'] ?? 'N') === 'Y'));
        $csCount     = count(array_filter($staffList, static fn ($s) => strtolower((string) ($s['role'] ?? '')) === 'cs'));

        return view('owner/staff', $this->getStaffViewData([
            'title'       => 'Kelola Akses Staff & Tim CS',
            'activeMenu'  => 'staff',
            'staffList'   => $staffList,
            'activeCount' => $activeCount,
            'csCount'     => $csCount,
        ]));
    }

    public function simpanStaff()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $username = strtolower(trim((string) $this->request->getPost('username')));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $role     = strtolower(trim((string) $this->request->getPost('role')));
        $password = (string) $this->request->getPost('password');

        if ($nama === '' || $username === '' || $email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Nama, username, email, dan password staff wajib diisi.');
        }
        if (! preg_match('/^[a-z0-9._-]{3,40}$/', $username)) {
            return redirect()->back()->withInput()->with('error', 'Username staff minimal 3 karakter (huruf kecil, angka, titik, underscore, strip).');
        }
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Format email staff tidak valid.');
        }
        if (! in_array($role, ['owner', 'admin', 'cs'], true)) {
            return redirect()->back()->withInput()->with('error', 'Role staff tidak valid.');
        }
        if (mb_strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password staff minimal 6 karakter.');
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan staff lain.');
        }
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan staff lain.');
        }

        $newId = (int) $userModel->insert([
            'nama'     => $nama,
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role,
            'aktif'    => 'Y',
        ], true);

        ActivityLogger::record(
            'create_staff',
            'staff',
            'Menambahkan akun staff baru: ' . $nama . ' (@' . $username . ', role ' . role_label($role) . ')',
            [],
            ['subject_type' => 'user', 'subject_id' => $newId, 'after' => ['username' => $username, 'role' => $role, 'aktif' => 'Y']]
        );

        return redirect()->to(site_url('owner/staff'))->with('success', 'Akun staff ' . $nama . ' berhasil ditambahkan.');
    }

    public function updateStaff(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun staff tidak ditemukan.');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $role     = strtolower(trim((string) $this->request->getPost('role')));
        $password = (string) $this->request->getPost('password');

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! in_array($role, ['owner', 'admin', 'cs'], true)) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Nama, email valid, dan role wajib diisi.');
        }

        $duplicate = $userModel->where('email', $email)->where('id !=', $id)->first();
        if ($duplicate) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Email tersebut sudah dipakai akun lain.');
        }

        if ($id === (int) session()->get('staff_id') && $role !== 'owner') {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $update = [
            'nama'  => $nama,
            'email' => $email,
            'role'  => $role,
        ];
        if ($password !== '') {
            if (mb_strlen($password) < 6) {
                return redirect()->to(site_url('owner/staff'))->with('error', 'Password baru minimal 6 karakter.');
            }
            $update['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $update);

        ActivityLogger::record(
            'update_staff',
            'staff',
            'Memperbarui akun staff @' . $target['username'] . ' (' . role_label($role) . ')' . ($password !== '' ? ' beserta reset password' : ''),
            [],
            [
                'subject_type' => 'user',
                'subject_id'   => $id,
                'before'       => ['nama' => $target['nama'], 'email' => $target['email'], 'role' => $target['role']],
                'after'        => ['nama' => $nama, 'email' => $email, 'role' => $role],
            ]
        );

        return redirect()->to(site_url('owner/staff'))->with('success', 'Data staff ' . $nama . ' berhasil diperbarui.');
    }

    public function toggleStaff(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun staff tidak ditemukan.');
        }

        if ($id === (int) session()->get('staff_id')) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun Owner yang sedang aktif login tidak bisa dinonaktifkan.');
        }

        $newStatus = ($target['aktif'] ?? 'Y') === 'Y' ? 'N' : 'Y';
        $userModel->update($id, ['aktif' => $newStatus]);

        ActivityLogger::record(
            $newStatus === 'N' ? 'deactivate_staff' : 'activate_staff',
            'staff',
            ($newStatus === 'N' ? 'Menonaktifkan akses staff @' : 'Mengaktifkan kembali akses staff @') . $target['username'],
            [],
            ['subject_type' => 'user', 'subject_id' => $id, 'after' => ['aktif' => $newStatus]]
        );

        $msg = $newStatus === 'N'
            ? 'Akun @' . $target['username'] . ' dinonaktifkan. Sesi aktif staff tersebut akan otomatis diputus.'
            : 'Akun @' . $target['username'] . ' berhasil diaktifkan kembali.';

        return redirect()->to(site_url('owner/staff'))->with('success', $msg);
    }

    public function logAktivitas(): string
    {
        $filters = [
            'module'     => trim((string) $this->request->getGet('module')),
            'actor_type' => trim((string) $this->request->getGet('actor_type')),
            'q'          => trim((string) $this->request->getGet('q')),
        ];

        $logModel = new ActivityLogModel();

        return view('shared/activity_logs', $this->getStaffViewData(array_merge([
            'title'      => 'Log Aktivitas & Audit Keamanan',
            'activeMenu' => 'log_aktivitas',
        ], $logModel->buildFilterViewData($filters, 150))));
    }

    public function otomatisasi(): string
    {
        $profilModel = new ProfilTokoModel();
        $typeFilter  = trim((string) $this->request->getGet('type'));

        return view('shared/otomatisasi', $this->getStaffViewData([
            'title'        => 'Otomatisasi Promosi & Outbox Email',
            'activeMenu'   => 'otomatisasi',
            'config'       => $profilModel->getAutomationConfig(),
            'emailLogs'    => (new EmailLogModel())->getRecent(80, $typeFilter !== '' ? $typeFilter : null),
            'emailTypes'   => EmailLogModel::TYPES,
            'typeFilter'   => $typeFilter,
            'kupons'       => (new KuponModel())->where('aktif', 'Y')->orderBy('id', 'DESC')->findAll(),
            'members'      => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
        ]));
    }

    public function simpanOtomatisasi()
    {
        $profilModel = new ProfilTokoModel();
        $row         = $profilModel->first();
        $current     = $profilModel->getAutomationConfig();

        $smtpPassInput = (string) $this->request->getPost('smtp_pass');
        $config = [
            'enabled'                  => (bool) $this->request->getPost('enabled'),
            'inactive_days'            => max(7, (int) ($this->request->getPost('inactive_days') ?: 30)),
            'birthday_enabled'         => (bool) $this->request->getPost('birthday_enabled'),
            'birthday_voucher_code'    => strtoupper(trim((string) ($this->request->getPost('birthday_voucher_code') ?: 'KEMBAR10'))),
            'winback_enabled'          => (bool) $this->request->getPost('winback_enabled'),
            'winback_voucher_code'     => strtoupper(trim((string) ($this->request->getPost('winback_voucher_code') ?: 'WINBACK10K'))),
            'payment_reminder_enabled' => (bool) $this->request->getPost('payment_reminder_enabled'),
            'smtp_enabled'             => (bool) $this->request->getPost('smtp_enabled'),
            'smtp_host'                => trim((string) ($this->request->getPost('smtp_host') ?: 'smtp.gmail.com')),
            'smtp_port'                => max(1, (int) ($this->request->getPost('smtp_port') ?: 587)),
            'smtp_crypto'              => in_array((string) $this->request->getPost('smtp_crypto'), ['tls', 'ssl', ''], true) ? (string) $this->request->getPost('smtp_crypto') : 'tls',
            'smtp_user'                => trim((string) $this->request->getPost('smtp_user')),
            'smtp_pass'                => $smtpPassInput !== '' ? $smtpPassInput : (string) ($current['smtp_pass'] ?? ''),
            'from_name'                => trim((string) ($this->request->getPost('from_name') ?: 'Warung Kembar')),
            'from_email'               => trim((string) ($this->request->getPost('from_email') ?: 'halo@warungkembar.id')),
            'last_daily_run'           => (string) ($current['last_daily_run'] ?? ''),
        ];

        if ($row) {
            $profilModel->update((int) $row['id'], [
                'automation_config_json' => json_encode($config),
                'updated_at'             => date('Y-m-d H:i:s'),
            ]);
        }

        ActivityLogger::record('update_automation', 'otomatisasi', 'Memperbarui pengaturan otomatisasi & konfigurasi email warung');

        return redirect()->to(site_url('owner/otomatisasi'))->with('success', 'Pengaturan otomatisasi & pengiriman email berhasil disimpan.');
    }

    public function jalankanOtomatisasi()
    {
        $res = (new AutomationService())->runDailyAutomation(true, (int) session()->get('staff_id'));
        $s   = $res['summary'];
        $msg = 'Otomatisasi dijalankan — Ucapan Ultah: ' . $s['birthday']
            . ', Promo Kangen (>=30 hr): ' . $s['winback']
            . ', Pengingat Bayar/Bon: ' . $s['payment_reminder'] . ' pesan diproses.';

        return redirect()->to(site_url('owner/otomatisasi'))->with('success', $msg);
    }

    public function kirimOtomatisasiManual()
    {
        $targetMode  = (string) ($this->request->getPost('target_mode') ?: 'member');
        $memberId    = (int) $this->request->getPost('member_id');
        $customEmail = trim((string) $this->request->getPost('custom_email'));
        $customName  = trim((string) $this->request->getPost('custom_name'));
        $subject     = trim((string) $this->request->getPost('subject'));
        $pesan       = trim((string) $this->request->getPost('pesan'));

        if ($subject === '' || $pesan === '') {
            return redirect()->to(site_url('owner/otomatisasi'))->with('error', 'Subjek dan isi pesan email wajib diisi.');
        }

        if ($targetMode === 'custom') {
            if (! filter_var($customEmail, FILTER_VALIDATE_EMAIL)) {
                return redirect()->to(site_url('owner/otomatisasi'))->with('error', 'Masukkan alamat email tujuan yang valid.');
            }
            $recipientEmail = $customEmail;
            $recipientName  = $customName !== '' ? $customName : 'Pelanggan';
            $logMemberId    = null;
        } else {
            $member = (new MemberModel())->find($memberId);
            if (! $member) {
                return redirect()->to(site_url('owner/otomatisasi'))->with('error', 'Pilih pelanggan member yang valid.');
            }
            $recipientEmail = (string) $member['email'];
            $recipientName  = (string) $member['nama'];
            $logMemberId    = $memberId;
        }

        $res = (new EmailDispatcher())->dispatch(
            $recipientEmail,
            $recipientName,
            $subject,
            $subject,
            '<p>' . nl2br(htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8')) . '</p>',
            'manual_broadcast',
            $logMemberId,
            (int) session()->get('staff_id'),
            site_url('promo'),
            'Lihat Promo Warung'
        );

        ActivityLogger::record('manual_email', 'otomatisasi', 'Mengirim email personal ke ' . $recipientName . ' <' . $recipientEmail . '> (' . $subject . ')');

        $successMsg = ($res['status'] ?? '') === 'sent'
            ? 'Email berhasil dikirim via SMTP ke ' . $recipientEmail . '.'
            : 'Pesan email tercatat di Outbox untuk ' . $recipientEmail . '.';

        return redirect()->to(site_url('owner/otomatisasi'))->with($res['ok'] ? 'success' : 'error', $res['ok'] ? $successMsg : ($res['error'] ?? 'Gagal mengirim email.'));
    }
}
