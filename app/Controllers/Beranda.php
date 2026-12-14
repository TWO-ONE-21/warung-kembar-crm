<?php

namespace App\Controllers;

use App\Libraries\ComplaintService;
use App\Libraries\QrSvgGenerator;
use App\Models\ComplaintModel;
use App\Models\ComplaintReplyModel;
use App\Models\HutangPelangganModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Beranda extends BaseController
{
    public function index(): string
    {
        $keyword  = trim((string) ($this->request->getGet('q') ?? ''));
        $kategori = trim((string) ($this->request->getGet('kategori') ?? 'semua'));

        $produkModel = new ProdukModel();
        $ulasanModel = new UlasanPesananModel();
        $kuponModel  = new KuponModel();

        return view('publik/home', $this->getPublicViewData([
            'title'         => (toko_profil()['nama_toko'] ?? 'Warung Kembar') . ' — Sembako & Jajanan Harian',
            'activeMenu'    => 'home',
            'keyword'       => $keyword,
            'kategoriAktif' => $kategori,
            'kategoriList'  => kategori_warung_list(),
            'produkList'    => $produkModel->getProdukPublik($keyword !== '' ? $keyword : null, $kategori),
            'ratingSummary' => $ulasanModel->getSummary(),
            'promoCount'    => count($kuponModel->getAktifPublik()),
        ]));
    }

    public function detail(int $id): string
    {
        $produkModel = new ProdukModel();
        $produk      = $produkModel->find($id);

        if (! $produk || ($produk['aktif'] ?? 'N') !== 'Y') {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('publik/detail', $this->getPublicViewData([
            'title'         => $produk['nmproduk'] . ' — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu'    => 'home',
            'produk'        => $produk,
            'produkTerkait' => $produkModel->getProdukTerkait($id, (string) ($produk['kategori'] ?? ''), 4),
        ]));
    }

    public function promo(): string
    {
        $kuponModel = new KuponModel();
        $rfmProfile = null;
        $memberId   = (int) session()->get('member_id');
        if (session()->get('member_logged_in') && $memberId > 0) {
            $rfmProfile = (new RfmAnalyticsModel())->getCustomerProfile($memberId);
        }

        return view('publik/promo', $this->getPublicViewData([
            'title'      => 'Promo & Voucher — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'promo',
            'kuponList'  => $kuponModel->getAktifPublik(),
            'rfmProfile' => $rfmProfile,
        ]));
    }

    public function ulasan(): string
    {
        $ulasanModel = new UlasanPesananModel();

        return view('publik/ulasan', $this->getPublicViewData([
            'title'         => 'Ulasan Pelanggan — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu'    => 'ulasan',
            'ratingSummary' => $ulasanModel->getSummary(),
            'ulasanList'    => $ulasanModel->getListWithDetails(60),
        ]));
    }

    public function dokumentasi(): string
    {
        return view('publik/dokumentasi', $this->getPublicViewData([
            'title'      => 'Tentang Warung — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'dokumentasi',
        ]));
    }

    /**
     * Menghasilkan kartu QRIS Statis SVG bawaan (jika Owner belum mengunggah gambar QRIS miliknya sendiri).
     */
    public function qrisSvg()
    {
        $profil = toko_profil();
        $nama   = (string) ($profil['nama_toko'] ?? 'Warung Kembar');
        $nmid   = (string) ($profil['nmid'] ?? 'xyz');
        $payload = 'QRIS-STATIS|' . $nama . '|NMID:' . $nmid;

        $innerQr = QrSvgGenerator::renderSvg($payload, 220);
        // Ambil path dari SVG QR lalu sematkan ke kartu QRIS statis Forest Green + Lime
        preg_match('/viewBox="([^"]+)"/', $innerQr, $vbMatch);
        preg_match('/<path d="([^"]+)"/', $innerQr, $pathMatch);
        $vb   = $vbMatch[1] ?? '0 0 33 33';
        $path = $pathMatch[1] ?? '';

        $nmidBlock = is_toko_field_filled($nmid)
            ? '<text x="170" y="352" text-anchor="middle" font-family="sans-serif" font-size="12" font-weight="700" fill="#051C12">NMID: ' . htmlspecialchars($nmid, ENT_QUOTES, 'UTF-8') . '</text>'
            : '';

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 420" width="340" height="420">'
            . '<rect width="340" height="420" rx="20" fill="#FFFFFF" stroke="#051C12" stroke-width="3"/>'
            . '<rect x="0" y="0" width="340" height="72" rx="18" fill="#051C12"/>'
            . '<text x="170" y="34" text-anchor="middle" font-family="sans-serif" font-size="20" font-weight="800" fill="#B4F105">QRIS STATIS</text>'
            . '<text x="170" y="56" text-anchor="middle" font-family="sans-serif" font-size="13" font-weight="600" fill="#E2E8F0">' . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . '</text>'
            . '<svg x="55" y="92" width="230" height="230" viewBox="' . htmlspecialchars($vb, ENT_QUOTES, 'UTF-8') . '">'
            . '<rect width="100%" height="100%" fill="#FFFFFF"/>'
            . '<path d="' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '" fill="#051C12"/>'
            . '</svg>'
            . $nmidBlock
            . '<text x="170" y="376" text-anchor="middle" font-family="sans-serif" font-size="11" fill="#64748B">Scan &amp; masukkan nominal manual lalu unggah bukti bayar</text>'
            . '<text x="170" y="396" text-anchor="middle" font-family="sans-serif" font-size="10" fill="#94A3B8">' . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . ' &middot; Pembayaran Non-Tunai</text>'
            . '</svg>';

        return $this->response
            ->setHeader('Content-Type', 'image/svg+xml')
            ->setHeader('Cache-Control', 'no-cache')
            ->setBody($svg);
    }

    public function profil(): string
    {
        $memberId   = (int) session()->get('member_id');
        $rfmProfile = (new RfmAnalyticsModel())->getCustomerProfile($memberId);

        return view('publik/profil', $this->getPublicViewData([
            'title'      => 'Profil & Loyalitas — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'profil',
            'rfmProfile' => $rfmProfile,
        ]));
    }

    public function simpanProfil()
    {
        $memberId = (int) session()->get('member_id');
        $model    = new MemberModel();
        $member   = $model->find($memberId);
        if (! $member) {
            return redirect()->to('/member/login');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $noHp     = trim((string) $this->request->getPost('no_hp'));
        $tglLahir = trim((string) $this->request->getPost('tanggal_lahir'));
        $alamat   = trim((string) $this->request->getPost('alamat'));
        $passBaru = (string) $this->request->getPost('password_baru');
        $passKonf = (string) $this->request->getPost('password_konfirmasi');

        if ($nama === '' || mb_strlen($nama) < 3) {
            return redirect()->back()->withInput()->with('error', 'Nama minimal 3 karakter.');
        }

        $update = [
            'nama'   => $nama,
            'no_hp'  => $noHp !== '' ? $noHp : null,
            'alamat' => $alamat !== '' ? $alamat : null,
        ];
        if ($tglLahir !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglLahir)) {
            $update['tanggal_lahir'] = $tglLahir;
        } elseif ($this->request->getPost('tanggal_lahir') !== null && $tglLahir === '') {
            $update['tanggal_lahir'] = null;
        }

        if ($passBaru !== '') {
            if (mb_strlen($passBaru) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
            }
            if ($passBaru !== $passKonf) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
            }
            $update['password'] = password_hash($passBaru, PASSWORD_DEFAULT);
        }

        $model->update($memberId, $update);
        session()->set('member_nama', $nama);

        return redirect()->to('/member/profil')->with('success', 'Profil member berhasil diperbarui.');
    }

    public function hutang(): string
    {
        $memberId = (int) session()->get('member_id');
        $bonModel = new HutangPelangganModel();
        $bonList  = $bonModel->getFilteredList(['member_id' => $memberId], 100);

        foreach ($bonList as &$bon) {
            $detail = $bonModel->getDetailWithPayments((int) $bon['id']);
            $bon['pembayaran'] = $detail['pembayaran'] ?? [];
        }
        unset($bon);

        return view('publik/hutang', $this->getPublicViewData([
            'title'      => 'Buku Bon Saya — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'hutang',
            'bonList'    => $bonList,
        ]));
    }

    // ===== Portal Self-Service Komplain Member =====

    public function komplain(): string
    {
        $memberId = (int) session()->get('member_id');

        return view('publik/komplain', $this->getPublicViewData([
            'title'      => 'Layanan & Komplain — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'komplain',
            'tickets'    => (new ComplaintModel())->getForMember($memberId, 50),
            'orders'     => (new PesananModel())->getDaftarUntukMember($memberId),
        ]));
    }

    public function kirimKomplain()
    {
        $memberId  = (int) session()->get('member_id');
        $member    = (new MemberModel())->find($memberId);
        $pesananId = (int) $this->request->getPost('pesanan_id');

        // Validasi IDOR: pesanan yang dilampirkan wajib milik member login
        if ($pesananId > 0) {
            $order = (new PesananModel())->find($pesananId);
            if (! $order || (int) ($order['member_id'] ?? 0) !== $memberId) {
                $pesananId = 0;
            }
        }

        $res = (new ComplaintService())->createTicket([
            'member_id'        => $memberId,
            'pesanan_id'       => $pesananId > 0 ? $pesananId : null,
            'channel'          => 'portal',
            'pelapor_nama'     => $member['nama'] ?? (string) session()->get('member_nama'),
            'pelapor_email'    => $member['email'] ?? (string) session()->get('member_email'),
            'pelapor_hp'       => $member['no_hp'] ?? null,
            'kategori_masalah' => (string) $this->request->getPost('kategori_masalah'),
            'prioritas'        => (string) ($this->request->getPost('prioritas') ?: 'normal'),
            'judul'            => (string) $this->request->getPost('judul'),
            'deskripsi'        => (string) $this->request->getPost('deskripsi'),
        ], null);

        return redirect()->to('/komplain')->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function detailKomplain(int $id)
    {
        $memberId = (int) session()->get('member_id');
        $ticket   = (new ComplaintModel())->getWithDetail($id);
        if (! $ticket || (int) ($ticket['member_id'] ?? 0) !== $memberId) {
            return redirect()->to('/komplain')->with('error', 'Tiket komplain tidak ditemukan.');
        }

        return view('publik/komplain_detail', $this->getPublicViewData([
            'title'      => 'Tiket ' . $ticket['nomor_tiket'] . ' — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu' => 'komplain',
            'ticket'     => $ticket,
            'replies'    => (new ComplaintReplyModel())->getForTicket($id),
        ]));
    }

    public function balasKomplain(int $id)
    {
        $memberId = (int) session()->get('member_id');
        $ticket   = (new ComplaintModel())->find($id);
        if (! $ticket || (int) ($ticket['member_id'] ?? 0) !== $memberId) {
            return redirect()->to('/komplain')->with('error', 'Anda tidak memiliki akses ke tiket tersebut.');
        }

        $pesan = (string) $this->request->getPost('pesan');
        $res   = (new ComplaintService())->replyTicket(
            $id,
            'member',
            $memberId,
            (string) session()->get('member_nama'),
            $pesan,
            null
        );

        return redirect()->to('/komplain/' . $id)->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
