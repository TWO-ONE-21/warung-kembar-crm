<?php

namespace App\Controllers;

use App\Libraries\Keranjang as CartLib;
use App\Models\HutangPelangganModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\RfmAnalyticsModel;

class Keranjang extends BaseController
{
    public function checkout(): string
    {
        $cart     = new CartLib();
        $items    = $cart->getItemList();
        $subtotal = $cart->getSubtotal();
        $memberId = session()->get('member_logged_in') ? (int) session()->get('member_id') : null;

        $rfm       = $memberId ? (new RfmAnalyticsModel())->getCustomerProfile($memberId) : null;
        $segKey    = $rfm['segment_key'] ?? 'non_member';
        $isMember  = $memberId !== null;
        $eligible  = (new KuponModel())->getEligibleUntukSegmen($segKey, $isMember);

        $kodeKupon  = (string) (session()->get('warkem_applied_coupon') ?? '');
        $diskon     = 0;
        $kuponAktif = null;
        $errorKupon = null;

        if ($kodeKupon !== '' && $subtotal > 0) {
            $cek = (new KuponModel())->validateForCheckout($kodeKupon, $subtotal, $isMember ? $segKey : null, $isMember);
            if ($cek['ok']) {
                $diskon     = (int) $cek['diskon'];
                $kuponAktif = $cek['kupon'];
            } else {
                $errorKupon = $cek['message'];
                session()->remove('warkem_applied_coupon');
            }
        }

        $member       = $memberId ? (new MemberModel())->find($memberId) : null;
        $sisaAktifBon = $memberId ? (new HutangPelangganModel())->getMemberActiveDebt($memberId) : 0;
        $limitBon     = $member ? (int) ($member['limit_bon'] ?? 150000) : 0;
        $sisaLimitBon = max(0, $limitBon - $sisaAktifBon);

        return view('publik/checkout', $this->getPublicViewData([
            'title'         => 'Keranjang & Checkout — ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'activeMenu'    => 'checkout',
            'items'         => $items,
            'subtotal'      => $subtotal,
            'diskon'        => $diskon,
            'kuponAktif'    => $kuponAktif,
            'errorKupon'    => $errorKupon,
            'eligiblePromo' => $eligible,
            'rfm'           => $rfm,
            'bankOptions'   => bank_toko_list(),
            'kurirOptions'  => kurir_lokal_list(),
            'sisaLimitBon'  => $sisaLimitBon,
            'limitBon'      => $limitBon,
            'sisaAktifBon'  => $sisaAktifBon,
        ]));
    }

    public function tambah(int $id)
    {
        $cart = new CartLib();
        $qty  = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $res  = $cart->add($id, $qty);

        return $this->respondMutasi($res['ok'], $res['message'], $res['ok'] ? 200 : 422, 'checkout');
    }

    public function ubah(int $id)
    {
        $cart = new CartLib();
        $qty  = (int) $this->request->getPost('qty');
        $res  = $cart->updateQty($id, $qty);

        return $this->respondMutasi($res['ok'], $res['message'], $res['ok'] ? 200 : 422, 'checkout');
    }

    public function hapus(int $id)
    {
        (new CartLib())->remove($id);
        return $this->respondMutasi(true, 'Produk dihapus dari keranjang.', 200, 'checkout');
    }

    public function kosongkan()
    {
        (new CartLib())->clear();
        return $this->respondMutasi(true, 'Keranjang belanja berhasil dikosongkan.', 200, '/');
    }

    public function kupon()
    {
        $kode     = strtoupper(trim((string) ($this->request->getPost('kupon') ?? $this->request->getPost('kode_kupon') ?? $this->request->getPost('promo_code'))));
        $cart     = new CartLib();
        $subtotal = $cart->getSubtotal();
        $memberId = session()->get('member_logged_in') ? (int) session()->get('member_id') : null;
        $isMember = $memberId !== null;

        if ($kode === '') {
            session()->remove('warkem_applied_coupon');
            if ($this->wantsJson()) {
                return $this->response->setJSON([
                    'valid'     => false,
                    'diskon'    => 0,
                    'kode'      => '',
                    'message'   => 'Voucher dilepas.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->to(site_url('checkout'))->with('success', 'Voucher dilepas.');
        }

        $segKey = null;
        if ($isMember) {
            $rfm    = (new RfmAnalyticsModel())->getCustomerProfile($memberId);
            $segKey = $rfm['segment_key'] ?? 'lost';
        }

        $cek = (new KuponModel())->validateForCheckout($kode, $subtotal, $segKey, $isMember);
        if (! $cek['ok']) {
            session()->remove('warkem_applied_coupon');
            if ($this->wantsJson()) {
                return $this->response->setJSON([
                    'valid'     => false,
                    'diskon'    => 0,
                    'kode'      => '',
                    'message'   => $cek['message'],
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->to(site_url('checkout'))->with('error', $cek['message']);
        }

        $kupon = $cek['kupon'];
        session()->set('warkem_applied_coupon', $kupon['kode']);

        if ($this->wantsJson()) {
            return $this->response->setJSON([
                'valid'     => true,
                'diskon'    => (int) $cek['diskon'],
                'kode'      => $kupon['kode'],
                'judul'     => $kupon['judul'] ?: $kupon['kode'],
                'message'   => $cek['message'],
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to(site_url('checkout'))->with('success', $cek['message']);
    }

    private function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json');
    }

    private function respondMutasi(bool $ok, string $message, int $status = 200, string $redirectPath = 'checkout')
    {
        if ($this->wantsJson()) {
            $cart = new CartLib();
            return $this->response->setStatusCode($status)->setJSON([
                'ok'        => $ok,
                'message'   => $message,
                'total_qty' => $cart->getTotalQty(),
                'subtotal'  => $cart->getSubtotal(),
                'items'     => $cart->getItemList(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to(site_url($redirectPath))->with($ok ? 'success' : 'error', $message);
    }
}
