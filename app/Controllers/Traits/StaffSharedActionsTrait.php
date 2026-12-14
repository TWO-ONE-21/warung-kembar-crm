<?php

namespace App\Controllers\Traits;

use App\Libraries\HutangService;
use App\Libraries\KuponCrudService;
use App\Libraries\ProdukCrudService;
use App\Models\ArusKasModel;
use App\Models\HutangPelangganModel;
use App\Models\KeranjangAktifModel;
use App\Models\KulakanStokModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;

trait StaffSharedActionsTrait
{
    abstract protected function staffPrefix(): string;

    // ===== Transaksi & Bukti Bayar (Lightbox) =====
    public function transaksi(): string
    {
        $prefix      = $this->staffPrefix();
        $status      = (string) ($this->request->getGet('status') ?? 'semua');
        $channel     = (string) ($this->request->getGet('channel') ?? 'semua');
        $statusBayar = (string) ($this->request->getGet('status_bayar') ?? 'semua');
        $q           = trim((string) ($this->request->getGet('q') ?? ''));
        $model       = new PesananModel();

        return view('shared/transaksi_index', $this->getStaffViewData([
            'title'        => 'Transaksi & Verifikasi Bukti Bayar',
            'activeMenu'   => 'transaksi',
            'canManage'    => $prefix === 'admin',
            'orders'       => $model->getOrdersWithItems([
                'status'       => $status,
                'channel'      => $channel,
                'status_bayar' => $statusBayar,
                'q'            => $q,
            ]),
            'proofPending' => $model->countPerluVerifikasiBukti(),
            'status'       => $status,
            'channel'      => $channel,
            'statusBayar'  => $statusBayar,
            'q'            => $q,
        ]));
    }

    public function transaksiData()
    {
        $model  = new PesananModel();
        $orders = $model->getOrdersWithItems([
            'status'       => (string) ($this->request->getGet('status') ?? 'semua'),
            'channel'      => (string) ($this->request->getGet('channel') ?? 'semua'),
            'status_bayar' => (string) ($this->request->getGet('status_bayar') ?? 'semua'),
            'q'            => trim((string) ($this->request->getGet('q') ?? '')),
        ]);

        return $this->response->setJSON([
            'ok'           => true,
            'proofPending' => $model->countPerluVerifikasiBukti(),
            'count'        => count($orders),
            'orders'       => array_map(static fn ($o) => [
                'id'           => (int) $o['id'],
                'kode_invoice' => $o['kode_invoice'],
                'status'       => $o['status'],
                'status_bayar' => $o['status_bayar'],
                'total'        => (int) $o['total'],
            ], $orders),
        ]);
    }

    public function detailTransaksi(int $id)
    {
        $prefix  = $this->staffPrefix();
        $pesanan = (new PesananModel())->getDetailWithItems($id);
        if (! $pesanan) {
            return redirect()->to(site_url($prefix . '/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('shared/transaksi_detail', $this->getStaffViewData([
            'title'      => 'Detail Transaksi ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'activeMenu' => 'transaksi',
            'canManage'  => $prefix === 'admin',
            'pesanan'    => $pesanan,
            'ulasan'     => $pesanan['ulasan'] ?? null,
        ]));
    }

    public function struk(int $id)
    {
        $prefix  = $this->staffPrefix();
        $pesanan = (new PesananModel())->getDetailWithItems($id);
        if (! $pesanan) {
            return redirect()->to(site_url($prefix . '/transaksi'))->with('error', 'Faktur tidak ditemukan.');
        }

        return view('laporan/cetak_struk', [
            'title'   => 'Struk ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pesanan' => $pesanan,
            'profil'  => toko_profil(),
        ]);
    }

    // ===== KHAS WARUNG KEMBAR: Buku Hutang / Bon Pelanggan =====
    public function hutang(): string
    {
        $status   = (string) ($this->request->getGet('status') ?? 'semua');
        $q        = trim((string) ($this->request->getGet('q') ?? ''));
        $bonModel = new HutangPelangganModel();

        return view('shared/hutang_index', $this->getStaffViewData([
            'title'      => 'Buku Hutang / Bon Pelanggan',
            'activeMenu' => 'hutang',
            'bonList'    => $bonModel->getFilteredList(['status' => $status, 'q' => $q], 150),
            'summary'    => $bonModel->getSummary(),
            'members'    => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
            'status'     => $status,
            'q'          => $q,
        ]));
    }

    public function detailHutang(int $id)
    {
        $prefix = $this->staffPrefix();
        $bon    = (new HutangPelangganModel())->getDetailWithPayments($id);
        if (! $bon) {
            return redirect()->to(site_url($prefix . '/hutang'))->with('error', 'Data bon tidak ditemukan.');
        }

        return view('shared/hutang_detail', $this->getStaffViewData([
            'title'      => 'Detail Bon ' . $bon['kode_bon'],
            'activeMenu' => 'hutang',
            'bon'        => $bon,
        ]));
    }

    public function simpanHutang()
    {
        $prefix   = $this->staffPrefix();
        $memberId = (int) $this->request->getPost('member_id');
        $res      = (new HutangService())->buatBon([
            'member_id'      => $memberId > 0 ? $memberId : null,
            'nama_pelanggan' => (string) $this->request->getPost('nama_pelanggan'),
            'no_hp'          => (string) $this->request->getPost('no_hp'),
            'rincian_barang' => (string) $this->request->getPost('rincian_barang'),
            'total_hutang'   => (int) $this->request->getPost('total_hutang'),
            'tanggal_hutang' => (string) ($this->request->getPost('tanggal_hutang') ?: date('Y-m-d')),
            'jatuh_tempo'    => (string) ($this->request->getPost('jatuh_tempo') ?: date('Y-m-d', strtotime('+7 days'))),
            'catatan'        => (string) $this->request->getPost('catatan'),
            'dicatat_oleh'   => (int) session()->get('staff_id'),
        ]);

        return redirect()->to(site_url($prefix . '/hutang'))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function bayarHutang(int $id)
    {
        $prefix  = $this->staffPrefix();
        $nominal = (int) $this->request->getPost('nominal');
        $metode  = (string) ($this->request->getPost('metode') ?: 'tunai');
        $catatan = (string) ($this->request->getPost('catatan') ?? '');

        $res = (new HutangService())->bayarCicilan(
            $id,
            $nominal,
            $metode,
            $catatan,
            (int) session()->get('staff_id')
        );

        return redirect()->to(site_url($prefix . '/hutang/' . $id))
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    // ===== KHAS WARUNG KEMBAR: Belanja Stok (Kulakan) =====
    public function kulakan(): string
    {
        $dari   = trim((string) ($this->request->getGet('dari') ?? date('Y-m-01')));
        $sampai = trim((string) ($this->request->getGet('sampai') ?? date('Y-m-t')));
        $model  = new KulakanStokModel();

        return view('shared/kulakan_index', $this->getStaffViewData([
            'title'        => 'Belanja Stok (Kulakan)',
            'activeMenu'   => 'kulakan',
            'kulakanList'  => $model->getListWithProduk($dari ?: null, $sampai ?: null, 120),
            'totalKulakan' => $model->getTotalKulakan($dari ?: null, $sampai ?: null),
            'produkList'   => (new ProdukModel())->orderBy('nmproduk', 'ASC')->findAll(),
            'satuanList'   => satuan_produk_list(),
            'dari'         => $dari,
            'sampai'       => $sampai,
        ]));
    }

    public function simpanKulakan()
    {
        $prefix    = $this->staffPrefix();
        $produkId  = (int) $this->request->getPost('produk_id');
        $namaBrg   = trim((string) $this->request->getPost('nama_barang'));
        $supplier  = trim((string) ($this->request->getPost('supplier') ?: 'xyz'));
        $qty       = max(1, (int) $this->request->getPost('qty'));
        $satuan    = trim((string) ($this->request->getPost('satuan') ?: 'pcs'));
        $hargaSat  = max(0, (int) $this->request->getPost('harga_satuan'));
        $tgl       = trim((string) ($this->request->getPost('tanggal_kulakan') ?: date('Y-m-d')));
        $expBaru   = trim((string) ($this->request->getPost('tanggal_expired_baru') ?? ''));
        $catatan   = trim((string) ($this->request->getPost('catatan') ?? ''));

        $produkModel = new ProdukModel();
        if ($produkId > 0) {
            $pr = $produkModel->find($produkId);
            if ($pr) {
                if ($namaBrg === '') {
                    $namaBrg = (string) $pr['nmproduk'];
                }
                if ($satuan === 'pcs' && ! empty($pr['satuan'])) {
                    $satuan = (string) $pr['satuan'];
                }
            } else {
                $produkId = 0;
            }
        }

        if ($namaBrg === '' || $hargaSat <= 0) {
            return redirect()->to(site_url($prefix . '/kulakan'))
                ->withInput()
                ->with('error', 'Nama barang dan harga kulakan satuan wajib diisi.');
        }

        $totalBiaya   = $qty * $hargaSat;
        $kulakanModel = new KulakanStokModel();
        $kode         = $kulakanModel->generateKodeKulakan();
        $staffId      = (int) session()->get('staff_id');

        $db = db_connect();
        $db->transStart();

        $kulakanModel->insert([
            'kode_kulakan'         => $kode,
            'produk_id'            => $produkId > 0 ? $produkId : null,
            'nama_barang'          => $namaBrg,
            'supplier'             => $supplier,
            'qty'                  => $qty,
            'satuan'               => $satuan,
            'harga_satuan'         => $hargaSat,
            'total_biaya'          => $totalBiaya,
            'tanggal_kulakan'      => $tgl,
            'tanggal_expired_baru' => $expBaru !== '' ? $expBaru : null,
            'catatan'              => $catatan !== '' ? $catatan : null,
            'dicatat_oleh'         => $staffId,
            'created_at'           => date('Y-m-d H:i:s'),
        ]);

        if ($produkId > 0) {
            $produkModel->tambahStok($produkId, $qty, $expBaru !== '' ? $expBaru : null, $hargaSat);
        }

        (new ArusKasModel())->catat(
            'keluar',
            'kulakan',
            $totalBiaya,
            'Kulakan ' . $namaBrg . ' (' . $qty . ' ' . $satuan . ') - Supplier: ' . $supplier,
            $kode,
            $staffId,
            $tgl
        );

        $db->transComplete();

        return redirect()->to(site_url($prefix . '/kulakan'))
            ->with('success', 'Belanja kulakan ' . $kode . ' (' . rupiah($totalBiaya) . ') tersimpan' . ($produkId > 0 ? ' dan stok produk otomatis bertambah.' : '.'));
    }

    // ===== KHAS WARUNG KEMBAR: Arus Kas Harian =====
    public function arusKas(): string
    {
        $dari     = trim((string) ($this->request->getGet('dari') ?? date('Y-m-01')));
        $sampai   = trim((string) ($this->request->getGet('sampai') ?? date('Y-m-t')));
        $jenis    = trim((string) ($this->request->getGet('jenis') ?? 'semua'));
        $kasModel = new ArusKasModel();

        return view('shared/arus_kas_index', $this->getStaffViewData([
            'title'         => 'Arus Kas Harian Warung',
            'activeMenu'    => 'arus_kas',
            'kasList'       => $kasModel->getFilteredList($dari ?: null, $sampai ?: null, $jenis !== 'semua' ? $jenis : null, 150),
            'summary'       => $kasModel->getSummary($dari ?: null, $sampai ?: null),
            'hutangSummary' => (new HutangPelangganModel())->getSummary(),
            'dari'          => $dari,
            'sampai'        => $sampai,
            'jenis'         => $jenis,
        ]));
    }

    public function simpanArusKas()
    {
        $prefix     = $this->staffPrefix();
        $jenis      = $this->request->getPost('jenis') === 'masuk' ? 'masuk' : 'keluar';
        $kategori   = (string) ($this->request->getPost('kategori') ?: 'operasional');
        $nominal    = max(0, (int) $this->request->getPost('nominal'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));
        $tanggal    = trim((string) ($this->request->getPost('tanggal') ?: date('Y-m-d')));

        if (! array_key_exists($kategori, ArusKasModel::KATEGORI_LABELS)) {
            $kategori = 'operasional';
        }
        if ($nominal <= 0 || $keterangan === '') {
            return redirect()->to(site_url($prefix . '/arus-kas'))
                ->with('error', 'Keterangan dan nominal arus kas wajib diisi.');
        }

        (new ArusKasModel())->catat(
            $jenis,
            $kategori,
            $nominal,
            $keterangan,
            'KAS-' . date('YmdHis'),
            (int) session()->get('staff_id'),
            $tanggal
        );

        return redirect()->to(site_url($prefix . '/arus-kas'))
            ->with('success', 'Catatan arus kas berhasil disimpan.');
    }

    // ===== Produk, Stok & Kedaluwarsa =====
    public function produk(): string
    {
        $filter   = (string) ($this->request->getGet('filter') ?? 'semua');
        $kategori = (string) ($this->request->getGet('kategori') ?? 'semua');
        $q        = trim((string) ($this->request->getGet('q') ?? ''));

        return view('shared/produk_manage', $this->getStaffViewData([
            'title'         => 'Kelola Produk, Stok & Kedaluwarsa',
            'activeMenu'    => 'produk',
            'produkList'    => (new ProdukModel())->getAdminList($filter, $kategori, $q),
            'kategoriList'  => kategori_warung_list(),
            'satuanList'    => satuan_produk_list(),
            'filterAktif'   => $filter,
            'kategoriAktif' => $kategori,
            'q'             => $q,
        ]));
    }

    public function simpanProduk()
    {
        $prefix = $this->staffPrefix();
        $res    = (new ProdukCrudService())->save($this->request);
        return redirect()->to(site_url($prefix . '/produk'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updateProduk(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new ProdukCrudService())->save($this->request, $id);
        return redirect()->to(site_url($prefix . '/produk'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function hapusProduk(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new ProdukCrudService())->delete($id);
        return redirect()->to(site_url($prefix . '/produk'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    // ===== Pelanggan & Keranjang Aktif =====
    public function pelanggan(): string
    {
        $prefix = $this->staffPrefix();
        return view('shared/pelanggan_index', $this->getStaffViewData([
            'title'      => 'Data Pelanggan & Loyalitas',
            'activeMenu' => 'pelanggan',
            'canEdit'    => $prefix === 'admin',
            'customers'  => (new RfmAnalyticsModel())->getCustomerMatrix(),
        ]));
    }

    public function detailPelanggan(int $id)
    {
        $prefix = $this->staffPrefix();
        $member = (new MemberModel())->find($id);
        if (! $member) {
            return redirect()->to(site_url($prefix . '/pelanggan'))->with('error', 'Data member tidak ditemukan.');
        }

        return view('shared/pelanggan_detail', $this->getStaffViewData([
            'title'      => 'Detail Pelanggan — ' . $member['nama'],
            'activeMenu' => 'pelanggan',
            'member'     => $member,
            'rfm'        => (new RfmAnalyticsModel())->getCustomerProfile($id),
            'orders'     => (new PesananModel())->getDaftarUntukMember($id),
            'bonList'    => (new HutangPelangganModel())->getFilteredList(['member_id' => $id], 50),
        ]));
    }

    public function keranjang(): string
    {
        return view('shared/keranjang_aktif', $this->getStaffViewData([
            'title'      => 'Keranjang Belanja Belum Checkout',
            'activeMenu' => 'keranjang',
            'carts'      => (new KeranjangAktifModel())->getActiveCartsWithMembers(),
        ]));
    }

    public function keranjangData()
    {
        $carts = (new KeranjangAktifModel())->getActiveCartsWithMembers();
        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($carts),
            'carts' => $carts,
        ]);
    }

    // ===== Promo & Ulasan =====
    public function promo(): string
    {
        return view('shared/promo_manage', $this->getStaffViewData([
            'title'         => 'Manajemen Voucher & Promo',
            'activeMenu'    => 'promo',
            'promotions'    => (new KuponModel())->orderBy('id', 'DESC')->findAll(),
            'segmentLabels' => KuponModel::SEGMENT_LABELS,
        ]));
    }

    public function simpanPromo()
    {
        $prefix = $this->staffPrefix();
        $res    = (new KuponCrudService())->save($this->request);
        return redirect()->to(site_url($prefix . '/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function updatePromo(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new KuponCrudService())->save($this->request, $id);
        return redirect()->to(site_url($prefix . '/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function togglePromo(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new KuponCrudService())->toggle($id);
        return redirect()->to(site_url($prefix . '/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function hapusPromo(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new KuponCrudService())->delete($id);
        return redirect()->to(site_url($prefix . '/promo'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function ulasan(): string
    {
        $bintangRaw   = $this->request->getGet('bintang');
        $bintang      = ($bintangRaw !== null && $bintangRaw !== '') ? (int) $bintangRaw : null;
        $belumDibalas = $this->request->getGet('belum_dibalas') === '1';
        $model        = new UlasanPesananModel();

        return view('shared/ulasan_manage', $this->getStaffViewData([
            'title'        => 'Rating & Ulasan Pelanggan',
            'activeMenu'   => 'ulasan',
            'bintang'      => $bintang,
            'belumDibalas' => $belumDibalas,
            'ratingToko'   => $model->getSummary(),
            'reviews'      => $model->getListWithDetails(80, $bintang, $belumDibalas),
        ]));
    }

    public function balasUlasan(int $id)
    {
        $res = (new UlasanPesananModel())->simpanBalasanDanNotif(
            $id,
            (int) session()->get('staff_id'),
            $this->staffPrefix(),
            (string) $this->request->getPost('balasan_admin')
        );

        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
