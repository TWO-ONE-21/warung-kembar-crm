<?php

namespace App\Controllers;

use App\Controllers\Traits\StaffSharedActionsTrait;
use App\Models\ArusKasModel;
use App\Models\HutangPelangganModel;
use App\Models\KeranjangAktifModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;

class AdminController extends BaseController
{
    use StaffSharedActionsTrait;

    protected function staffPrefix(): string
    {
        return 'admin';
    }

    public function dashboard(): string
    {
        $db           = db_connect();
        $today        = date('Y-m-d');
        $pesananModel = new PesananModel();
        $produkModel  = new ProdukModel();
        $bonModel     = new HutangPelangganModel();

        $pendingCount = (int) $db->table('pesanan')->whereIn('status', ['Menunggu Konfirmasi', 'Menunggu Pembayaran'])->countAllResults();
        $activeCount  = (int) $db->table('pesanan')->whereIn('status', ['Diproses', 'Siap Diambil', 'Dikirim'])->countAllResults();
        $todayAgg     = $db->table('pesanan')
            ->select('COUNT(id) AS cnt, COALESCE(SUM(total), 0) AS rev')
            ->where('status', 'Selesai')
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRowArray();

        return view('admin/dashboard', $this->getStaffViewData([
            'title'          => 'Dashboard Operasional Penjaga Warung',
            'activeMenu'     => 'dashboard',
            'pendingCount'   => $pendingCount,
            'activeCount'    => $activeCount,
            'proofPending'   => $pesananModel->countPerluVerifikasiBukti(),
            'todayOrders'    => (int) ($todayAgg['cnt'] ?? 0),
            'todayRevenue'   => (int) ($todayAgg['rev'] ?? 0),
            'lowStocks'      => $produkModel->getLowStockProducts(8),
            'expiringList'   => $produkModel->getExpiringOrExpiredProducts(14, 8),
            'dueBonList'     => $bonModel->getDueAndOverdueAlerts(3, 8),
            'bonSummary'     => $bonModel->getSummary(),
            'kasToday'       => (new ArusKasModel())->getSummary($today, $today),
            'activeCarts'    => (int) (new KeranjangAktifModel())->where('jumlah_item >', 0)->countAllResults(),
            'ratingToko'     => (new UlasanPesananModel())->getSummary(),
            'recentOrders'   => $pesananModel->getOrdersWithItems([], 6),
        ]));
    }

    public function dashboardData()
    {
        $db           = db_connect();
        $today        = date('Y-m-d');
        $pesananModel = new PesananModel();
        $todayAgg     = $db->table('pesanan')
            ->select('COUNT(id) AS cnt, COALESCE(SUM(total), 0) AS rev')
            ->where('status', 'Selesai')
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRowArray();

        return $this->response->setJSON([
            'ok'              => true,
            'pendingCount'    => (int) $db->table('pesanan')->whereIn('status', ['Menunggu Konfirmasi', 'Menunggu Pembayaran'])->countAllResults(),
            'activeCount'     => (int) $db->table('pesanan')->whereIn('status', ['Diproses', 'Siap Diambil', 'Dikirim'])->countAllResults(),
            'proofPending'    => $pesananModel->countPerluVerifikasiBukti(),
            'todayOrders'     => (int) ($todayAgg['cnt'] ?? 0),
            'todayRevenueFmt' => rupiah((int) ($todayAgg['rev'] ?? 0)),
            'activeCarts'     => (int) (new KeranjangAktifModel())->where('jumlah_item >', 0)->countAllResults(),
        ]);
    }

    public function kasir(): string
    {
        $kuponModel = new KuponModel();
        $members    = array_map(static fn (array $m): array => [
            'id'            => (int) $m['member_id'],
            'nama'          => $m['nama'],
            'username'      => $m['username'],
            'no_hp'         => $m['no_hp'],
            'segment_key'   => $m['segment_key'],
            'segment_label' => $m['segment_label'],
            'sisa_bon'      => (int) $m['sisa_bon'],
            'limit_bon'     => (int) $m['limit_bon'],
        ], (new RfmAnalyticsModel())->getCustomerMatrix());

        usort($members, static fn ($a, $b) => strcmp($a['nama'], $b['nama']));

        $promos = array_map(static fn (array $pr): array => [
            'kode'           => $pr['kode'],
            'judul'          => $pr['judul'] ?: $pr['kode'],
            'jenis'          => $pr['jenis'],
            'nilai'          => (int) $pr['nilai'],
            'maks_diskon'    => (int) ($pr['maks_diskon'] ?? 0),
            'min_belanja'    => (int) ($pr['min_belanja'] ?? 0),
            'target_segment' => $pr['target_segment'],
            'segment_label'  => KuponModel::SEGMENT_LABELS[$pr['target_segment']] ?? $pr['target_segment'],
        ], $kuponModel->getAktifPublik());

        return view('admin/pos', $this->getStaffViewData([
            'title'      => 'Kasir Warung & Pencatatan Bon',
            'activeMenu' => 'kasir',
            'produk'     => (new ProdukModel())->where('aktif', 'Y')->where('stok >', 0)->orderBy('nmproduk', 'ASC')->findAll(),
            'members'    => $members,
            'promos'     => $promos,
        ]));
    }

    public function prosesKasir()
    {
        $produkIds   = (array) ($this->request->getPost('produk_id') ?? []);
        $quantities  = (array) ($this->request->getPost('qty') ?? []);
        $catatanList = (array) ($this->request->getPost('catatan_item') ?? []);

        $produkModel = new ProdukModel();
        $selected    = [];
        foreach ($produkIds as $idx => $pid) {
            $pid = (int) $pid;
            $qty = (int) ($quantities[$idx] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                continue;
            }
            $pr = $produkModel->find($pid);
            if (! $pr || (int) $pr['stok'] < $qty) {
                return redirect()->to(site_url('admin/kasir'))->withInput()->with('error', 'Stok ' . ($pr['nmproduk'] ?? 'produk') . ' tidak mencukupi.');
            }
            $selected[] = [
                'produk'  => $pr,
                'qty'     => $qty,
                'catatan' => trim((string) ($catatanList[$idx] ?? '')),
            ];
        }

        $memberId      = (int) $this->request->getPost('member_id');
        $namaPembeli   = trim((string) $this->request->getPost('nama_pelanggan'));
        $noHpPembeli   = trim((string) $this->request->getPost('no_hp_pelanggan'));
        $kodeKupon     = trim((string) $this->request->getPost('kode_kupon'));
        $pembayaran    = (string) ($this->request->getPost('pembayaran') ?: 'tunai');
        $jatuhTempoBon = trim((string) ($this->request->getPost('jatuh_tempo_bon') ?? ''));

        $res = (new PesananModel())->buatKasirPos(
            $selected,
            $memberId > 0 ? $memberId : null,
            $namaPembeli,
            $noHpPembeli,
            $kodeKupon !== '' ? $kodeKupon : null,
            $pembayaran,
            $jatuhTempoBon !== '' ? $jatuhTempoBon : null,
            (int) session()->get('staff_id')
        );

        if (! $res['ok']) {
            return redirect()->to(site_url('admin/kasir'))->withInput()->with('error', $res['error'] ?? 'Transaksi kasir gagal.');
        }

        $msg = $pembayaran === 'bon'
            ? 'Transaksi kasir ' . $res['kode_invoice'] . ' selesai dan otomatis tercatat di Buku Hutang (Bon).'
            : 'Transaksi kasir ' . $res['kode_invoice'] . ' berhasil diproses & masuk Arus Kas.';

        return redirect()->to(site_url('admin/transaksi/' . $res['id']))->with('success', $msg);
    }

    public function updateStatus(int $id)
    {
        $model   = new PesananModel();
        $pesanan = $model->find($id);
        if (! $pesanan) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $nextStatus = (string) $this->request->getPost('status');
        $catatan    = (string) $this->request->getPost('catatan_tracking');
        $ok         = $model->ubahStatus($pesanan, $nextStatus, $catatan, false);

        return redirect()->to(site_url('admin/transaksi/' . $id))
            ->with($ok ? 'success' : 'error', $ok ? 'Status pesanan diperbarui menjadi ' . $nextStatus . '.' : 'Transisi status tidak diizinkan.');
    }

    public function verifikasiBayar(int $id)
    {
        $ok = (new PesananModel())->verifikasiLunas($id);
        return redirect()->to(site_url('admin/transaksi/' . $id))
            ->with($ok ? 'success' : 'error', $ok ? 'Pembayaran berhasil diverifikasi LUNAS & tercatat di Arus Kas.' : 'Gagal memverifikasi pembayaran.');
    }

    public function tambahPelanggan()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $username = strtolower(trim((string) $this->request->getPost('username')));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $noHp     = trim((string) $this->request->getPost('no_hp'));
        $alamat   = trim((string) $this->request->getPost('alamat'));
        $limitBon = max(0, (int) ($this->request->getPost('limit_bon') ?? 150000));

        if ($nama === '' || $username === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Nama, username, dan email valid wajib diisi.');
        }

        $model = new MemberModel();
        if ($model->where('username', $username)->first() || $model->where('email', $email)->first()) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Username atau email member sudah digunakan.');
        }

        $mid = (int) $model->insert([
            'nama'      => $nama,
            'username'  => $username,
            'email'     => $email,
            'no_hp'     => $noHp !== '' ? $noHp : null,
            'alamat'    => $alamat !== '' ? $alamat : null,
            'password'  => password_hash('member123', PASSWORD_DEFAULT),
            'poin'      => 0,
            'limit_bon' => $limitBon,
        ], true);

        (new NotifikasiModel())->notifyRole(
            'owner',
            'Member Baru Ditambahkan Admin',
            $nama . ' (@' . $username . ') didaftarkan oleh Penjaga Warung.',
            site_url('owner/pelanggan/' . $mid),
            'info'
        );

        return redirect()->to(site_url('admin/pelanggan'))
            ->with('success', 'Member ' . $nama . ' berhasil didaftarkan (password awal: member123).');
    }

    public function updatePelanggan(int $id)
    {
        $model  = new MemberModel();
        $member = $model->find($id);
        if (! $member) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Member tidak ditemukan.');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $noHp     = trim((string) $this->request->getPost('no_hp'));
        $alamat   = trim((string) $this->request->getPost('alamat'));
        $limitBon = max(0, (int) ($this->request->getPost('limit_bon') ?? $member['limit_bon']));

        if ($nama === '') {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Nama member wajib diisi.');
        }

        $model->update($id, [
            'nama'      => $nama,
            'no_hp'     => $noHp !== '' ? $noHp : null,
            'alamat'    => $alamat !== '' ? $alamat : null,
            'limit_bon' => $limitBon,
        ]);

        return redirect()->to(site_url('admin/pelanggan/' . $id))->with('success', 'Data pelanggan & limit bon diperbarui.');
    }
}
