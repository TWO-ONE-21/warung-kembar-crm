<?php

namespace App\Libraries;

use App\Models\ArusKasModel;
use App\Models\HutangPelangganModel;
use App\Models\HutangPembayaranModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\PesananModel;

class HutangService
{
    /**
     * Membuat catatan bon / hutang pelanggan baru (baik manual maupun dari Kasir POS / Checkout).
     *
     * @return array{ok: bool, message: string, id?: int, kode_bon?: string}
     */
    public function buatBon(array $data): array
    {
        $totalHutang = max(0, (int) ($data['total_hutang'] ?? 0));
        if ($totalHutang <= 0) {
            return ['ok' => false, 'message' => 'Nominal hutang harus lebih dari Rp 0.'];
        }

        $memberId      = ! empty($data['member_id']) ? (int) $data['member_id'] : null;
        $namaPelanggan = trim((string) ($data['nama_pelanggan'] ?? ''));
        $noHp          = trim((string) ($data['no_hp'] ?? ''));

        if ($memberId) {
            $member = (new MemberModel())->find($memberId);
            if ($member) {
                if ($namaPelanggan === '') {
                    $namaPelanggan = (string) $member['nama'];
                }
                if ($noHp === '') {
                    $noHp = (string) ($member['no_hp'] ?? '');
                }
            }
        }

        if ($namaPelanggan === '') {
            return ['ok' => false, 'message' => 'Nama pelanggan yang berutang wajib diisi.'];
        }

        $rincian = trim((string) ($data['rincian_barang'] ?? ''));
        if ($rincian === '') {
            $rincian = 'Belanja kebutuhan warung (bon)';
        }

        $tanggalHutang = ! empty($data['tanggal_hutang']) ? (string) $data['tanggal_hutang'] : date('Y-m-d');
        $jatuhTempo    = ! empty($data['jatuh_tempo']) ? (string) $data['jatuh_tempo'] : date('Y-m-d', strtotime($tanggalHutang . ' +7 days'));

        $bonModel = new HutangPelangganModel();
        $kodeBon  = $bonModel->generateKodeBon();

        $bonId = (int) $bonModel->insert([
            'kode_bon'       => $kodeBon,
            'member_id'      => $memberId,
            'pesanan_id'     => ! empty($data['pesanan_id']) ? (int) $data['pesanan_id'] : null,
            'nama_pelanggan' => $namaPelanggan,
            'no_hp'          => $noHp !== '' ? $noHp : null,
            'rincian_barang' => $rincian,
            'total_hutang'   => $totalHutang,
            'total_dibayar'  => 0,
            'sisa_hutang'    => $totalHutang,
            'tanggal_hutang' => $tanggalHutang,
            'jatuh_tempo'    => $jatuhTempo,
            'status'         => 'belum_lunas',
            'catatan'        => trim((string) ($data['catatan'] ?? '')) ?: null,
            'dicatat_oleh'   => ! empty($data['dicatat_oleh']) ? (int) $data['dicatat_oleh'] : null,
        ], true);

        $notif = new NotifikasiModel();
        $notif->notifyRole(
            'owner',
            'Catatan Bon Baru: ' . $kodeBon,
            $namaPelanggan . ' mencatat bon ' . rupiah($totalHutang) . ' (jatuh tempo ' . indo_date($jatuhTempo) . ').',
            site_url('owner/hutang/' . $bonId),
            'warning'
        );

        if ($memberId) {
            $notif->notifyMember(
                $memberId,
                'Catatan Bon ' . $kodeBon,
                'Bon sebesar ' . rupiah($totalHutang) . ' tercatat. Jatuh tempo: ' . indo_date($jatuhTempo) . '.',
                site_url('member/hutang'),
                'warning'
            );
        }

        return [
            'ok'       => true,
            'message'  => 'Catatan bon ' . $kodeBon . ' berhasil disimpan.',
            'id'       => $bonId,
            'kode_bon' => $kodeBon,
        ];
    }

    /**
     * Mencatat pembayaran cicilan atau pelunasan bon secara atomik + otomatis masuk Arus Kas.
     *
     * @return array{ok: bool, message: string, status?: string, sisa?: int}
     */
    public function bayarCicilan(int $hutangId, int $nominal, string $metode = 'tunai', string $catatan = '', ?int $petugasId = null): array
    {
        $bonModel = new HutangPelangganModel();
        $bon      = $bonModel->find($hutangId);

        if (! $bon) {
            return ['ok' => false, 'message' => 'Data buku hutang tidak ditemukan.'];
        }

        $sisaSaatIni = (int) $bon['sisa_hutang'];
        if ($sisaSaatIni <= 0 || ($bon['status'] ?? '') === 'lunas') {
            return ['ok' => false, 'message' => 'Bon ini sudah lunas.'];
        }

        if ($nominal <= 0) {
            return ['ok' => false, 'message' => 'Nominal pembayaran harus lebih dari Rp 0.'];
        }

        $bayarEfektif = min($nominal, $sisaSaatIni);
        $totalDibayar = (int) $bon['total_dibayar'] + $bayarEfektif;
        $sisaBaru     = max(0, (int) $bon['total_hutang'] - $totalDibayar);
        $statusBaru   = $sisaBaru === 0 ? 'lunas' : 'dicicil';
        $metodeValid  = in_array($metode, ['tunai', 'transfer', 'qris'], true) ? $metode : 'tunai';
        $today        = date('Y-m-d');

        $db = db_connect();
        $db->transStart();

        (new HutangPembayaranModel())->insert([
            'hutang_id'     => $hutangId,
            'nominal'       => $bayarEfektif,
            'metode'        => $metodeValid,
            'tanggal_bayar' => $today,
            'catatan'       => trim($catatan) ?: null,
            'dicatat_oleh'  => $petugasId,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $bonModel->update($hutangId, [
            'total_dibayar' => $totalDibayar,
            'sisa_hutang'   => $sisaBaru,
            'status'        => $statusBaru,
        ]);

        // Jika bon terkait pesanan & sudah lunas, tandai pesanan juga Lunas
        if ($statusBaru === 'lunas' && ! empty($bon['pesanan_id'])) {
            (new PesananModel())->update((int) $bon['pesanan_id'], [
                'status_bayar' => 'paid',
                'paid_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        // Otomatis catat ke Buku Arus Kas Harian
        (new ArusKasModel())->catat(
            'masuk',
            'pelunasan_bon',
            $bayarEfektif,
            ($statusBaru === 'lunas' ? 'Pelunasan' : 'Cicilan') . ' bon ' . $bon['kode_bon'] . ' - ' . $bon['nama_pelanggan'] . ' (' . strtoupper($metodeValid) . ')',
            $bon['kode_bon'],
            $petugasId,
            $today
        );

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['ok' => false, 'message' => 'Gagal menyimpan pembayaran bon. Silakan coba lagi.'];
        }

        $notif = new NotifikasiModel();
        if (! empty($bon['member_id'])) {
            $notif->notifyMember(
                (int) $bon['member_id'],
                $statusBaru === 'lunas' ? 'Bon Lunas: ' . $bon['kode_bon'] : 'Cicilan Bon Diterima: ' . $bon['kode_bon'],
                'Pembayaran ' . rupiah($bayarEfektif) . ' diterima. Sisa bon: ' . rupiah($sisaBaru) . '.',
                site_url('member/hutang'),
                'success'
            );
        }

        $notif->notifyRole(
            'owner',
            ($statusBaru === 'lunas' ? 'Bon Lunas: ' : 'Cicilan Bon: ') . $bon['kode_bon'],
            $bon['nama_pelanggan'] . ' membayar ' . rupiah($bayarEfektif) . ' (sisa ' . rupiah($sisaBaru) . ').',
            site_url('owner/hutang/' . $hutangId),
            'success'
        );

        return [
            'ok'      => true,
            'message' => ($statusBaru === 'lunas'
                ? 'Bon ' . $bon['kode_bon'] . ' telah LUNAS (' . rupiah($bayarEfektif) . ').'
                : 'Cicilan ' . rupiah($bayarEfektif) . ' dicatat. Sisa hutang: ' . rupiah($sisaBaru) . '.'),
            'status'  => $statusBaru,
            'sisa'    => $sisaBaru,
        ];
    }
}
