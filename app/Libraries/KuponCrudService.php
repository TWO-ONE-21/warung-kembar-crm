<?php

namespace App\Libraries;

use App\Models\KuponModel;
use CodeIgniter\HTTP\IncomingRequest;

class KuponCrudService
{
    /**
     * @return array{ok: bool, message: string}
     */
    public function save(IncomingRequest $request, ?int $id = null): array
    {
        $model = new KuponModel();
        if ($id !== null && ! $model->find($id)) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }

        $kode   = strtoupper(preg_replace('/\s+/', '', (string) $request->getPost('kode')));
        $judul  = trim((string) $request->getPost('judul'));
        $desk   = trim((string) $request->getPost('deskripsi'));
        $jenis  = $request->getPost('jenis') === 'nominal' ? 'nominal' : 'persen';
        $nilai  = max(1, (int) $request->getPost('nilai'));
        $maks   = max(0, (int) $request->getPost('maks_diskon'));
        $minBel = max(0, (int) $request->getPost('min_belanja'));
        $kuota  = max(0, (int) $request->getPost('kuota'));
        $target = (string) ($request->getPost('target_segment') ?: 'all');
        $mulai  = trim((string) ($request->getPost('mulai_tanggal') ?? ''));
        $sampai = trim((string) ($request->getPost('sampai_tanggal') ?? ''));
        $aktif  = $request->getPost('aktif') === 'N' ? 'N' : 'Y';

        if ($kode === '' || $judul === '') {
            return ['ok' => false, 'message' => 'Kode voucher dan judul promo wajib diisi.'];
        }
        if ($jenis === 'persen' && $nilai > 100) {
            return ['ok' => false, 'message' => 'Persentase diskon maksimal 100%.'];
        }
        if (! array_key_exists($target, KuponModel::SEGMENT_LABELS)) {
            $target = 'all';
        }

        $dup = $model->where('kode', $kode);
        if ($id !== null) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            return ['ok' => false, 'message' => 'Kode voucher ' . $kode . ' sudah terdaftar.'];
        }

        $payload = [
            'kode'           => $kode,
            'judul'          => $judul,
            'deskripsi'      => $desk !== '' ? $desk : null,
            'jenis'          => $jenis,
            'nilai'          => $nilai,
            'maks_diskon'    => $maks,
            'min_belanja'    => $minBel,
            'kuota'          => $kuota,
            'target_segment' => $target,
            'mulai_tanggal'  => $mulai !== '' ? $mulai : null,
            'sampai_tanggal' => $sampai !== '' ? $sampai : null,
            'aktif'          => $aktif,
        ];

        if ($id !== null) {
            $model->update($id, $payload);
            return ['ok' => true, 'message' => 'Voucher ' . $kode . ' berhasil diperbarui.'];
        }

        $model->insert($payload);
        return ['ok' => true, 'message' => 'Voucher ' . $kode . ' berhasil dibuat.'];
    }

    public function toggle(int $id): array
    {
        $model = new KuponModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }
        $next = ($row['aktif'] ?? 'Y') === 'Y' ? 'N' : 'Y';
        $model->update($id, ['aktif' => $next]);
        return ['ok' => true, 'message' => 'Status voucher ' . $row['kode'] . ' diubah menjadi ' . ($next === 'Y' ? 'Aktif' : 'Nonaktif') . '.'];
    }

    public function delete(int $id): array
    {
        $model = new KuponModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Voucher tidak ditemukan.'];
        }
        $model->delete($id);
        return ['ok' => true, 'message' => 'Voucher ' . $row['kode'] . ' berhasil dihapus.'];
    }
}
