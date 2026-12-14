<?php

namespace App\Controllers;

use App\Controllers\Traits\StaffSharedActionsTrait;
use App\Models\HutangPelangganModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\ProfilTokoModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;

class OwnerController extends BaseController
{
    use StaffSharedActionsTrait;

    protected function staffPrefix(): string
    {
        return 'owner';
    }

    public function dashboard(): string
    {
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
            'title'         => 'Dashboard Analitik Owner',
            'activeMenu'    => 'dashboard',
            'kpis'          => $kpis,
            'segmentDist'   => $dist,
            'revSeries'     => $revSeries,
            'catSeries'     => $catSeries,
            'leaderboard'   => $rfmModel->getLeaderboard(5, $matrix),
            'lowStocks'     => $produkModel->getLowStockProducts(5),
            'expiringList'  => $produkModel->getExpiringOrExpiredProducts(14, 5),
            'dueBonList'    => $bonModel->getDueAndOverdueAlerts(3, 5),
        ]));
    }

    public function rfm(): string
    {
        $rfmModel = new RfmAnalyticsModel();
        $matrix   = $rfmModel->getCustomerMatrix();

        return view('owner/rfm', $this->getStaffViewData([
            'title'       => 'Analitik RFM & Gamifikasi PBL',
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
            'jam_buka'        => trim((string) $this->request->getPost('jam_buka')) ?: 'xyz',
            'no_wa'           => trim((string) $this->request->getPost('no_wa')) ?: 'xyz',
            'sejarah_singkat' => trim((string) $this->request->getPost('sejarah_singkat')) ?: 'xyz',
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
}
