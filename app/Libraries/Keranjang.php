<?php

namespace App\Libraries;

use App\Models\KeranjangAktifModel;
use App\Models\ProdukModel;

class Keranjang
{
    private const SESSION_KEY = 'warkem_cart';

    public function getItems(): array
    {
        $cart = session()->get(self::SESSION_KEY);
        return is_array($cart) ? $cart : [];
    }

    public function getItemList(): array
    {
        return array_values($this->getItems());
    }

    public function getTotalQty(): int
    {
        $total = 0;
        foreach ($this->getItems() as $item) {
            $total += (int) ($item['qty'] ?? 0);
        }
        return $total;
    }

    public function getSubtotal(): int
    {
        $subtotal = 0;
        foreach ($this->getItems() as $item) {
            $subtotal += (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0);
        }
        return $subtotal;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function add(int $produkId, int $qty = 1): array
    {
        $produk = (new ProdukModel())->find($produkId);
        if (! $produk || ($produk['aktif'] ?? 'N') !== 'Y') {
            return ['ok' => false, 'message' => 'Produk tidak ditemukan atau sedang nonaktif.'];
        }

        $stok = (int) ($produk['stok'] ?? 0);
        if ($stok <= 0) {
            return ['ok' => false, 'message' => 'Stok produk sedang habis.'];
        }

        $cart       = $this->getItems();
        $currentQty = isset($cart[$produkId]) ? (int) $cart[$produkId]['qty'] : 0;
        $newQty     = min($stok, $currentQty + max(1, $qty));

        $cart[$produkId] = [
            'id'       => (int) $produk['id'],
            'kdproduk' => (string) ($produk['kdproduk'] ?? ''),
            'nmproduk' => (string) $produk['nmproduk'],
            'kategori' => (string) ($produk['kategori'] ?? ''),
            'satuan'   => (string) ($produk['satuan'] ?? 'pcs'),
            'harga'    => (int) $produk['harga'],
            'stok'     => $stok,
            'gambar'   => produk_img_url($produk['gambar'] ?? ''),
            'qty'      => $newQty,
        ];

        $this->save($cart);
        return ['ok' => true, 'message' => $produk['nmproduk'] . ' ditambahkan ke keranjang.'];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function updateQty(int $produkId, int $qty): array
    {
        $cart = $this->getItems();
        if (! isset($cart[$produkId])) {
            return ['ok' => false, 'message' => 'Produk tidak ada di keranjang.'];
        }

        if ($qty <= 0) {
            unset($cart[$produkId]);
            $this->save($cart);
            return ['ok' => true, 'message' => 'Produk dihapus dari keranjang.'];
        }

        $produk  = (new ProdukModel())->find($produkId);
        $maxStok = $produk ? (int) $produk['stok'] : (int) ($cart[$produkId]['stok'] ?? 99);
        if ($maxStok <= 0) {
            unset($cart[$produkId]);
            $this->save($cart);
            return ['ok' => false, 'message' => 'Stok produk habis, item dihapus dari keranjang.'];
        }

        $cart[$produkId]['stok'] = $maxStok;
        $cart[$produkId]['qty']  = min($maxStok, $qty);
        $this->save($cart);

        return ['ok' => true, 'message' => 'Jumlah keranjang diperbarui.'];
    }

    public function remove(int $produkId): void
    {
        $cart = $this->getItems();
        unset($cart[$produkId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->remove(self::SESSION_KEY);
        session()->remove('warkem_applied_coupon');
        $memberId = (int) session()->get('member_id');
        if ($memberId > 0) {
            (new KeranjangAktifModel())->syncForMember($memberId, []);
        }
    }

    /**
     * Dipanggil saat member login untuk menggabungkan keranjang tamu & keranjang tersimpan di DB.
     */
    public function restoreAndMergeForMember(int $memberId): void
    {
        if ($memberId <= 0) {
            return;
        }

        $model = new KeranjangAktifModel();
        $saved = $model->where('member_id', $memberId)->first();
        $cart  = $this->getItems();

        if ($saved && ! empty($saved['cart_json'])) {
            $dbItems = json_decode((string) $saved['cart_json'], true);
            if (is_array($dbItems)) {
                $produkModel = new ProdukModel();
                foreach ($dbItems as $item) {
                    $pid = (int) ($item['id'] ?? 0);
                    if ($pid <= 0 || isset($cart[$pid])) {
                        continue;
                    }
                    $prod = $produkModel->find($pid);
                    if (! $prod || ($prod['aktif'] ?? 'N') !== 'Y' || (int) $prod['stok'] <= 0) {
                        continue;
                    }
                    $cart[$pid] = [
                        'id'       => $pid,
                        'kdproduk' => (string) ($prod['kdproduk'] ?? ''),
                        'nmproduk' => (string) $prod['nmproduk'],
                        'kategori' => (string) ($prod['kategori'] ?? ''),
                        'satuan'   => (string) ($prod['satuan'] ?? 'pcs'),
                        'harga'    => (int) $prod['harga'],
                        'stok'     => (int) $prod['stok'],
                        'gambar'   => produk_img_url($prod['gambar'] ?? ''),
                        'qty'      => min((int) $prod['stok'], max(1, (int) ($item['qty'] ?? 1))),
                    ];
                }
            }
        }

        $this->save($cart, $memberId);
    }

    private function save(array $cart, ?int $overrideMemberId = null): void
    {
        session()->set(self::SESSION_KEY, $cart);
        $memberId = $overrideMemberId ?? (int) session()->get('member_id');
        if ($memberId > 0) {
            (new KeranjangAktifModel())->syncForMember($memberId, $cart);
        }
    }
}
