<?php

namespace App\Libraries;

use App\Models\ProdukModel;
use CodeIgniter\HTTP\IncomingRequest;

class ProdukCrudService
{
    /**
     * @return array{ok: bool, message: string, id?: int}
     */
    public function save(IncomingRequest $request, ?int $id = null): array
    {
        $model    = new ProdukModel();
        $existing = $id ? $model->find($id) : null;
        if ($id !== null && ! $existing) {
            return ['ok' => false, 'message' => 'Produk tidak ditemukan.'];
        }

        $kdproduk  = strtoupper(trim((string) $request->getPost('kdproduk')));
        $nmproduk  = trim((string) $request->getPost('nmproduk'));
        $kategori  = trim((string) $request->getPost('kategori'));
        $satuan    = trim((string) ($request->getPost('satuan') ?: 'pcs'));
        $hargaBeli = max(0, (int) $request->getPost('harga_beli'));
        $harga     = max(0, (int) $request->getPost('harga'));
        $stok      = max(0, (int) $request->getPost('stok'));
        $minStok   = max(0, (int) ($request->getPost('min_stok') ?? 5));
        $expDate   = trim((string) ($request->getPost('tanggal_expired') ?? ''));
        $deskripsi = trim((string) ($request->getPost('deskripsi') ?? ''));
        $aktif     = $request->getPost('aktif') === 'N' ? 'N' : 'Y';

        if ($nmproduk === '' || $kategori === '' || $harga <= 0) {
            return ['ok' => false, 'message' => 'Nama produk, kategori, dan harga jual wajib diisi dengan benar.'];
        }

        if ($kdproduk === '') {
            $kdproduk = 'WKB-' . str_pad((string) ($model->countAllResults() + 1), 3, '0', STR_PAD_LEFT);
        }

        $dupQuery = $model->where('kdproduk', $kdproduk);
        if ($id !== null) {
            $dupQuery->where('id !=', $id);
        }
        if ($dupQuery->first()) {
            return ['ok' => false, 'message' => 'Kode produk ' . $kdproduk . ' sudah digunakan.'];
        }

        $gambar = $existing['gambar'] ?? 'noimage.jpg';
        $file   = $request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $mime = (string) $file->getMimeType();
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
            if (! in_array($mime, $allowedMimes, true)) {
                return ['ok' => false, 'message' => 'Format foto harus JPG, PNG, WEBP, GIF, atau SVG.'];
            }
            if ($file->getSizeByUnit('mb') > 3) {
                return ['ok' => false, 'message' => 'Ukuran foto maksimal 3 MB.'];
            }
            $uploadDir = FCPATH . 'uploads/produk';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $gambar = $newName;
        }

        $payload = [
            'kdproduk'        => $kdproduk,
            'nmproduk'        => $nmproduk,
            'kategori'        => $kategori,
            'satuan'          => $satuan,
            'harga_beli'      => $hargaBeli,
            'harga'           => $harga,
            'stok'            => $stok,
            'min_stok'        => $minStok,
            'tanggal_expired' => $expDate !== '' ? $expDate : null,
            'deskripsi'       => $deskripsi !== '' ? $deskripsi : null,
            'gambar'          => $gambar,
            'aktif'           => $aktif,
        ];

        if ($id !== null) {
            $model->update($id, $payload);
            return ['ok' => true, 'message' => 'Produk ' . $nmproduk . ' berhasil diperbarui.', 'id' => $id];
        }

        $newId = (int) $model->insert($payload, true);
        return ['ok' => true, 'message' => 'Produk ' . $nmproduk . ' berhasil ditambahkan.', 'id' => $newId];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function delete(int $id): array
    {
        $model = new ProdukModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Produk tidak ditemukan.'];
        }
        $model->delete($id);
        return ['ok' => true, 'message' => 'Produk ' . $row['nmproduk'] . ' berhasil dihapus.'];
    }
}
