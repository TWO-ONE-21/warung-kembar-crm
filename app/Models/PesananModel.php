<?php

namespace App\Models;

use App\Libraries\HutangService;
use App\Libraries\Keranjang;
use App\Libraries\CustomerCrmService;
use CodeIgniter\Model;

class PesananModel extends Model
{
    public const NILAI_POIN = 100;   // 1 poin = Rp 100
    public const PER_POIN   = 10000; // dapat 1 poin per Rp 10.000

    public const ALLOWED_STATUSES = [
        'Menunggu Konfirmasi',
        'Menunggu Pembayaran',
        'Diproses',
        'Siap Diambil',
        'Dikirim',
        'Selesai',
        'Dibatalkan',
    ];

    public const ALUR = [
        'Menunggu Konfirmasi' => ['Diproses', 'Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'],
        'Menunggu Pembayaran' => ['Diproses', 'Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'],
        'Diproses'            => ['Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'],
        'Siap Diambil'        => ['Selesai', 'Dibatalkan'],
        'Dikirim'             => ['Selesai', 'Dibatalkan'],
        'Selesai'             => [],
        'Dibatalkan'          => [],
    ];

    protected $table         = 'pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_invoice',
        'member_id',
        'nama_pelanggan',
        'no_hp_pelanggan',
        'kupon_id',
        'channel',
        'metode_pemenuhan',
        'kurir',
        'ongkir',
        'alamat',
        'catatan',
        'pembayaran',
        'bank_tujuan',
        'bukti_bayar',
        'status_bayar',
        'kode_kupon',
        'subtotal',
        'diskon',
        'poin_dipakai',
        'total',
        'poin_didapat',
        'status',
        'catatan_tracking',
        'paid_at',
        'received_at',
    ];

    public function generateInvoiceCode(): string
    {
        $prefix = 'WKB-' . date('Ymd') . '-';
        $count  = $this->like('kode_invoice', $prefix, 'after')->countAllResults();
        do {
            $count++;
            $kode = $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
        } while ($this->where('kode_invoice', $kode)->countAllResults() > 0);

        return $kode;
    }

    public function items(int $pesananId): array
    {
        return $this->db->table('pesanan_item')
            ->where('pesanan_id', $pesananId)
            ->get()
            ->getResultArray();
    }

    public function getDetailWithItems(int $id): ?array
    {
        $order = $this->db->table('pesanan p')
            ->select('p.*, m.nama AS member_nama, m.username AS member_username, m.email AS member_email, m.no_hp AS member_hp')
            ->join('members m', 'm.id = p.member_id', 'left')
            ->where('p.id', $id)
            ->get()
            ->getRowArray();

        if (! $order) {
            return null;
        }

        $order['items']  = $this->items($id);
        $order['member'] = ! empty($order['member_id'])
            ? (new MemberModel())->find((int) $order['member_id'])
            : null;
        $order['ulasan'] = (new UlasanPesananModel())->where('pesanan_id', $id)->first() ?: null;

        return $order;
    }

    public function getDaftarUntukMember(int $memberId): array
    {
        $rows = $this->where('member_id', $memberId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        if (empty($rows)) {
            return [];
        }

        $ids          = array_column($rows, 'id');
        $itemsByOrder = [];
        foreach ((new PesananItemModel())->whereIn('pesanan_id', $ids)->findAll() as $it) {
            $itemsByOrder[(int) $it['pesanan_id']][] = $it;
        }

        $ulasanByOrder = [];
        foreach ((new UlasanPesananModel())->whereIn('pesanan_id', $ids)->findAll() as $ul) {
            $ulasanByOrder[(int) $ul['pesanan_id']] = $ul;
        }

        foreach ($rows as &$r) {
            $oid        = (int) $r['id'];
            $r['items'] = $itemsByOrder[$oid] ?? [];
            $r['ulasan'] = $ulasanByOrder[$oid] ?? null;
        }
        unset($r);

        return $rows;
    }

    public function getOrdersWithItems(array $filters = [], int $limit = 100): array
    {
        $builder = $this->select('pesanan.*, members.username AS member_username, members.no_hp AS member_no_hp, members.email AS member_email')
            ->join('members', 'members.id = pesanan.member_id', 'left');

        if (! empty($filters['status']) && $filters['status'] !== 'semua' && $filters['status'] !== 'all') {
            $builder->where('pesanan.status', $filters['status']);
        }
        if (! empty($filters['channel']) && $filters['channel'] !== 'semua' && $filters['channel'] !== 'all') {
            $builder->where('pesanan.channel', $filters['channel']);
        }
        if (! empty($filters['status_bayar']) && $filters['status_bayar'] !== 'semua') {
            if ($filters['status_bayar'] === 'proof_uploaded') {
                $builder->whereIn('pesanan.pembayaran', ['transfer', 'qris'])
                    ->where('pesanan.status_bayar', 'unpaid')
                    ->where('pesanan.status !=', 'Dibatalkan')
                    ->where('pesanan.bukti_bayar IS NOT NULL', null, false)
                    ->where('pesanan.bukti_bayar !=', '');
            } else {
                $builder->where('pesanan.status_bayar', $filters['status_bayar']);
            }
        }
        if (! empty($filters['member_id'])) {
            $builder->where('pesanan.member_id', (int) $filters['member_id']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('pesanan.kode_invoice', $q)
                ->orLike('pesanan.nama_pelanggan', $q)
                ->orLike('members.nama', $q)
                ->groupEnd();
        }

        $rows = $builder->orderBy('pesanan.id', 'DESC')->findAll($limit);
        if (empty($rows)) {
            return [];
        }

        $ids          = array_column($rows, 'id');
        $itemsByOrder = [];
        foreach ((new PesananItemModel())->whereIn('pesanan_id', $ids)->findAll() as $it) {
            $itemsByOrder[(int) $it['pesanan_id']][] = $it;
        }

        $ulasanByOrder = [];
        foreach ((new UlasanPesananModel())->whereIn('pesanan_id', $ids)->findAll() as $ul) {
            $ulasanByOrder[(int) $ul['pesanan_id']] = $ul;
        }

        foreach ($rows as &$row) {
            $oid           = (int) $row['id'];
            $row['items']  = $itemsByOrder[$oid] ?? [];
            $row['ulasan'] = $ulasanByOrder[$oid] ?? null;
        }
        unset($row);

        return $rows;
    }

    public function countPerluVerifikasiBukti(): int
    {
        return (int) $this->db->table('pesanan')
            ->whereIn('pembayaran', ['transfer', 'qris'])
            ->where('status_bayar', 'unpaid')
            ->where('status !=', 'Dibatalkan')
            ->where('bukti_bayar IS NOT NULL', null, false)
            ->where('bukti_bayar !=', '')
            ->countAllResults();
    }

    /**
     * Buat pesanan online secara atomik (Transfer, QRIS Statis, COD, maupun Bon Member).
     *
     * @return array{ok: bool, id?: int, kode_invoice?: string, error?: string}
     */
    public function buatOnline(int $memberId, array $items, array $form, ?string $kodeKupon, bool $pakaiPoin): array
    {
        $this->db->transBegin();

        // Kunci baris member untuk mencegah race condition poin & limit bon
        $this->db->query('UPDATE ' . $this->db->prefixTable('members') . ' SET poin = poin WHERE id = ?', [$memberId]);
        $member = $this->db->table('members')->where('id', $memberId)->get()->getRowArray();
        if (! $member) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Akun member tidak ditemukan.'];
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0);
        }

        $diskon   = 0;
        $kuponRow = null;
        if ($kodeKupon !== null && trim($kodeKupon) !== '') {
            $rfm     = (new RfmAnalyticsModel())->getCustomerProfile($memberId);
            $segKey  = $rfm['segment_key'] ?? 'lost';
            $cek     = (new KuponModel())->validateForCheckout($kodeKupon, $subtotal, $segKey, true);
            if (! $cek['ok']) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => $cek['message']];
            }
            $diskon   = (int) $cek['diskon'];
            $kuponRow = $cek['kupon'];
        }

        $ongkir      = max(0, (int) ($form['ongkir'] ?? 0));
        $setelahDisk = max(0, $subtotal - $diskon);
        $poinDipakai = $pakaiPoin ? min((int) $member['poin'], intdiv($setelahDisk, self::NILAI_POIN)) : 0;
        $total       = max(0, $setelahDisk - ($poinDipakai * self::NILAI_POIN)) + $ongkir;
        $poinDidapat = intdiv($total, self::PER_POIN);

        $pembayaran = (string) ($form['pembayaran'] ?? 'cod');
        if (! in_array($pembayaran, ['cod', 'transfer', 'qris', 'bon'], true)) {
            $pembayaran = 'cod';
        }

        // Cek limit bon jika memilih metode Bon / Paylater Member
        if ($pembayaran === 'bon') {
            $limitBon  = (int) ($member['limit_bon'] ?? 150000);
            $sisaAktif = (new HutangPelangganModel())->getMemberActiveDebt($memberId);
            $sisaLimit = max(0, $limitBon - $sisaAktif);
            if ($total > $sisaLimit) {
                $this->db->transRollback();
                return [
                    'ok'    => false,
                    'error' => 'Total pesanan (' . rupiah($total) . ') melebihi sisa limit bon Anda (' . rupiah($sisaLimit) . '). Pilih metode pembayaran lain atau lunasi bon sebelumnya.',
                ];
            }
        }

        $produkTerpotong = [];
        foreach ($items as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $pid = (int) ($item['id'] ?? 0);
            $this->db->table('produk')
                ->set('stok', 'stok - ' . $qty, false)
                ->where('id', $pid)
                ->where('stok >=', $qty)
                ->update();

            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Stok ' . ($item['nmproduk'] ?? 'produk') . ' tidak mencukupi.'];
            }
            $produkTerpotong[] = $pid;
        }

        if ($poinDipakai > 0) {
            $this->db->table('members')
                ->set('poin', 'poin - ' . $poinDipakai, false)
                ->where('id', $memberId)
                ->update();
        }

        if ($kuponRow) {
            $this->db->table('kupon')
                ->where('id', (int) $kuponRow['id'])
                ->set('terpakai', 'terpakai + 1', false)
                ->update();
        }

        $kodeInvoice = $this->generateInvoiceCode();
        $buktiBayar  = $form['bukti_bayar'] ?? null;
        $bankInfo    = $pembayaran === 'transfer' ? bank_toko_info($form['bank_tujuan'] ?? null) : null;

        $statusAwal = match ($pembayaran) {
            'transfer', 'qris' => $buktiBayar ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran',
            default            => 'Menunggu Konfirmasi',
        };
        $statusBayar = $pembayaran === 'bon' ? 'bon' : 'unpaid';

        $trackingNote = match ($pembayaran) {
            'transfer' => $buktiBayar
                ? 'Bukti transfer ke ' . ($bankInfo['bank'] ?? 'Bank Tujuan') . ' sudah diunggah, menunggu verifikasi admin.'
                : 'Menunggu transfer ke rekening ' . ($bankInfo['bank'] ?? 'Bank Tujuan') . ' dan unggah bukti bayar.',
            'qris' => $buktiBayar
                ? 'Bukti pembayaran QRIS Statis sudah diunggah, menunggu verifikasi admin.'
                : 'Menunggu pembayaran melalui QRIS Statis warung dan unggah bukti bayar.',
            'bon' => 'Pesanan dicatat ke Buku Bon / Paylater Member, menunggu konfirmasi penjaga warung.',
            default => 'Pesanan COD baru masuk, menunggu konfirmasi penjaga warung.',
        };

        $now = date('Y-m-d H:i:s');
        $this->insert([
            'kode_invoice'     => $kodeInvoice,
            'member_id'        => $memberId,
            'nama_pelanggan'   => $member['nama'],
            'no_hp_pelanggan'  => $member['no_hp'] ?? null,
            'kupon_id'         => $kuponRow ? (int) $kuponRow['id'] : null,
            'kode_kupon'       => ($diskon > 0 && $kuponRow) ? $kuponRow['kode'] : null,
            'channel'          => 'online',
            'metode_pemenuhan' => ($form['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'antar' : 'pickup',
            'kurir'            => $form['kurir'] ?? null,
            'ongkir'           => $ongkir,
            'alamat'           => $form['alamat'] ?? '',
            'catatan'          => $form['catatan'] ?? null,
            'pembayaran'       => $pembayaran,
            'bank_tujuan'      => $pembayaran === 'transfer' ? ($form['bank_tujuan'] ?? null) : null,
            'bukti_bayar'      => $buktiBayar,
            'status_bayar'     => $statusBayar,
            'subtotal'         => $subtotal,
            'diskon'           => $diskon,
            'poin_dipakai'     => $poinDipakai,
            'total'            => $total,
            'poin_didapat'     => $poinDidapat,
            'status'           => $statusAwal,
            'catatan_tracking' => $trackingNote,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $pesananId = (int) $this->getInsertID();

        $rincianParts = [];
        foreach ($items as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $hrg = (int) ($item['harga'] ?? 0);
            $this->db->table('pesanan_item')->insert([
                'pesanan_id'    => $pesananId,
                'produk_id'     => (int) ($item['id'] ?? 0),
                'nmproduk'      => $item['nmproduk'],
                'harga'         => $hrg,
                'qty'           => $qty,
                'subtotal_item' => $hrg * $qty,
                'catatan_item'  => $item['kategori'] ?? null,
            ]);
            $rincianParts[] = $item['nmproduk'] . ' (' . $qty . 'x)';
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Gagal menyimpan pesanan.'];
        }
        $this->db->transCommit();

        // Jika metode bon, otomatis buat catatan di Buku Hutang Pelanggan (jatuh tempo +7 hari)
        if ($pembayaran === 'bon') {
            (new HutangService())->buatBon([
                'member_id'      => $memberId,
                'pesanan_id'     => $pesananId,
                'nama_pelanggan' => $member['nama'],
                'no_hp'          => $member['no_hp'] ?? '',
                'rincian_barang' => implode(', ', $rincianParts),
                'total_hutang'   => $total,
                'tanggal_hutang' => date('Y-m-d'),
                'jatuh_tempo'    => date('Y-m-d', strtotime('+7 days')),
                'catatan'        => 'Bon otomatis dari pesanan online ' . $kodeInvoice,
            ]);
        }

        // Bersihkan keranjang aktif member & session
        (new Keranjang())->clear();

        // Kirim notifikasi pesanan baru & cek stok menipis
        $notif = new NotifikasiModel();
        $judul = $buktiBayar ? 'Pesanan + Bukti Bayar Baru' : 'Pesanan Online Baru ' . $kodeInvoice;
        $pesan = $member['nama'] . ' membuat pesanan ' . $kodeInvoice . ' (' . rupiah($total) . ' • ' . metode_bayar_label($pembayaran) . ').';
        $notif->notifyStaff(
            $judul,
            $pesan,
            site_url('admin/transaksi/' . $pesananId),
            site_url('owner/transaksi/' . $pesananId),
            $buktiBayar ? 'warning' : 'info'
        );
        $notif->notifyMember(
            $memberId,
            'Pesanan ' . $kodeInvoice . ' Dibuat',
            $trackingNote,
            site_url('pesanan/' . $pesananId),
            'success'
        );

        $produkModel = new ProdukModel();
        foreach ($produkTerpotong as $pid) {
            $pr = $produkModel->find($pid);
            if ($pr) {
                $notif->pushStokMenipis($pr);
            }
        }

        CustomerCrmService::syncAfterOrderEvent($memberId, false);

        return ['ok' => true, 'id' => $pesananId, 'kode_invoice' => $kodeInvoice];
    }

    /**
     * Ubah status pesanan dengan konsistensi stok, poin member, status bayar, arus kas, dan notifikasi.
     */
    public function ubahStatus(array $pesanan, string $statusBaru, ?string $catatanTracking = null, bool $olehPelanggan = false): bool
    {
        if (! in_array($statusBaru, self::ALUR[$pesanan['status']] ?? [], true)) {
            return false;
        }

        $now        = date('Y-m-d H:i:s');
        $namaToko   = toko_profil()['nama_toko'] ?? 'Warung Kembar';
        $defaultNote = match ($statusBaru) {
            'Diproses'     => 'Pembayaran terverifikasi, pesanan sedang disiapkan oleh penjaga warung.',
            'Siap Diambil' => 'Pesanan sudah rapi dan siap diambil di ' . $namaToko . '.',
            'Dikirim'      => 'Pesanan sedang diantar oleh kurir warung ke alamat tujuan.',
            'Selesai'      => $olehPelanggan
                ? 'Pesanan telah dikonfirmasi diterima oleh pelanggan.'
                : (($pesanan['metode_pemenuhan'] ?? 'pickup') === 'pickup' ? 'Pesanan telah diambil pelanggan di warung.' : 'Pesanan selesai diterima pelanggan.'),
            'Dibatalkan'   => $olehPelanggan ? 'Pesanan dibatalkan oleh pelanggan.' : 'Pesanan dibatalkan oleh admin.',
            default        => $pesanan['catatan_tracking'] ?? '',
        };

        $update = [
            'status'           => $statusBaru,
            'catatan_tracking' => ($catatanTracking !== null && trim($catatanTracking) !== '') ? trim($catatanTracking) : $defaultNote,
            'updated_at'       => $now,
        ];

        $metode     = (string) ($pesanan['pembayaran'] ?? 'cod');
        $shouldPaid = false;
        if (($pesanan['status_bayar'] ?? 'unpaid') === 'unpaid'
            && ($statusBaru === 'Selesai' || (in_array($metode, ['transfer', 'qris'], true) && $statusBaru === 'Diproses'))
        ) {
            $update['status_bayar'] = 'paid';
            $update['paid_at']      = $now;
            $shouldPaid             = true;
        }
        if ($statusBaru === 'Selesai') {
            $update['received_at'] = $now;
        }

        $this->db->transBegin();
        $this->db->table('pesanan')
            ->where(['id' => (int) $pesanan['id'], 'status' => $pesanan['status']])
            ->update($update);

        if ($this->db->affectedRows() !== 1) {
            $this->db->transRollback();
            return false;
        }

        $deltaPoin = 0;
        if ($statusBaru === 'Selesai') {
            $deltaPoin = (int) ($pesanan['poin_didapat'] ?? 0);
        } elseif ($statusBaru === 'Dibatalkan') {
            $deltaPoin = (int) ($pesanan['poin_dipakai'] ?? 0);
            foreach ($this->items((int) $pesanan['id']) as $item) {
                $this->db->table('produk')
                    ->set('stok', 'stok + ' . (int) $item['qty'], false)
                    ->where('id', (int) $item['produk_id'])
                    ->update();
            }
        }

        if ($deltaPoin > 0 && ! empty($pesanan['member_id'])) {
            $this->db->table('members')
                ->set('poin', 'poin + ' . $deltaPoin, false)
                ->where('id', (int) $pesanan['member_id'])
                ->update();
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }
        $this->db->transCommit();

        // Catat ke arus kas jika baru menjadi Lunas (bukan metode bon, karena bon masuk kas saat dicicil/lunas)
        if ($shouldPaid) {
            $this->catatArusKasPenjualanIfAbsent($pesanan);
        }

        // Jika dibatalkan dan merupakan bon, hapus atau tandai lunas? Biarkan sinkron: hapus catatan bon yg belum dibayar jika order batal
        if ($statusBaru === 'Dibatalkan' && $metode === 'bon') {
            $this->db->table('hutang_pelanggan')
                ->where('pesanan_id', (int) $pesanan['id'])
                ->where('total_dibayar', 0)
                ->delete();
        }

        $notif = new NotifikasiModel();
        $inv   = $pesanan['kode_invoice'] ?: ('#' . $pesanan['id']);
        if ($olehPelanggan) {
            $nama = $pesanan['nama_pelanggan'] ?: 'Pelanggan';
            if ($statusBaru === 'Selesai') {
                $notif->notifyStaff(
                    'Pesanan Selesai Diterima',
                    $nama . ' mengonfirmasi pesanan ' . $inv . ' telah diterima.',
                    site_url('admin/transaksi/' . $pesanan['id']),
                    site_url('owner/transaksi/' . $pesanan['id']),
                    'success'
                );
            } elseif ($statusBaru === 'Dibatalkan') {
                $notif->notifyStaff(
                    'Pesanan Dibatalkan Pelanggan',
                    $nama . ' membatalkan pesanan ' . $inv . '.',
                    site_url('admin/transaksi/' . $pesanan['id']),
                    site_url('owner/transaksi/' . $pesanan['id']),
                    'warning'
                );
            }
        } elseif (! empty($pesanan['member_id'])) {
            $notif->notifyMember(
                (int) $pesanan['member_id'],
                'Update Pesanan ' . $inv,
                'Status pesanan Anda: ' . $statusBaru . '. ' . $update['catatan_tracking'],
                site_url('pesanan/' . $pesanan['id']),
                $statusBaru === 'Dibatalkan' ? 'warning' : 'success'
            );
        }

        if (! empty($pesanan['member_id'])) {
            CustomerCrmService::syncAfterOrderEvent((int) $pesanan['member_id'], $statusBaru === 'Selesai');
        }

        return true;
    }

    /**
     * Verifikasi pembayaran Transfer / QRIS menjadi Lunas oleh Admin.
     */
    public function verifikasiLunas(int $pesananId): bool
    {
        $pesanan = $this->find($pesananId);
        if (! $pesanan || $pesanan['status'] === 'Dibatalkan') {
            return false;
        }
        $now    = date('Y-m-d H:i:s');
        $update = [
            'status_bayar' => 'paid',
            'paid_at'      => $pesanan['paid_at'] ?: $now,
            'updated_at'   => $now,
        ];
        if (in_array($pesanan['status'], ['Menunggu Konfirmasi', 'Menunggu Pembayaran'], true)) {
            $update['status']           = 'Diproses';
            $update['catatan_tracking'] = 'Pembayaran telah diverifikasi lunas oleh penjaga warung. Pesanan sedang disiapkan.';
        }

        $this->update($pesananId, $update);
        $this->catatArusKasPenjualanIfAbsent($pesanan);

        if (! empty($pesanan['member_id'])) {
            $inv = $pesanan['kode_invoice'] ?: ('#' . $pesananId);
            (new NotifikasiModel())->notifyMember(
                (int) $pesanan['member_id'],
                'Pembayaran Lunas (' . $inv . ')',
                'Pembayaran Anda telah diverifikasi lunas dan pesanan sedang disiapkan.',
                site_url('pesanan/' . $pesananId),
                'success'
            );
        }

        return true;
    }

    /**
     * Transaksi Kasir Langsung (POS) — mendukung Member maupun Non-Member, serta pembayaran Tunai/Transfer/QRIS/Bon.
     *
     * @param list<array{produk: array<string, mixed>, qty: int, catatan: string}> $selected
     * @return array{ok: bool, id?: int, kode_invoice?: string, error?: string}
     */
    public function buatKasirPos(
        array $selected,
        ?int $memberId,
        string $namaPembeli,
        string $noHpPembeli,
        ?string $kodeKupon,
        string $pembayaran,
        ?string $jatuhTempoBon = null,
        ?int $petugasId = null
    ): array {
        if (empty($selected)) {
            return ['ok' => false, 'error' => 'Pilih minimal 1 produk untuk diproses di kasir.'];
        }

        $subtotal = 0;
        foreach ($selected as $row) {
            $subtotal += (int) $row['produk']['harga'] * (int) $row['qty'];
        }

        $segment = 'non_member';
        $isMember = false;
        if ($memberId && $memberId > 0) {
            $member = (new MemberModel())->find($memberId);
            if ($member) {
                $isMember    = true;
                $namaPembeli = (string) $member['nama'];
                if ($noHpPembeli === '') {
                    $noHpPembeli = (string) ($member['no_hp'] ?? '');
                }
                $rfm     = (new RfmAnalyticsModel())->getCustomerProfile($memberId);
                $segment = $rfm['segment_key'] ?? 'lost';
            } else {
                $memberId = null;
            }
        }

        $diskon   = 0;
        $kuponRow = null;
        if ($kodeKupon !== null && trim($kodeKupon) !== '') {
            $cek = (new KuponModel())->validateForCheckout($kodeKupon, $subtotal, $segment, $isMember);
            if (! $cek['ok']) {
                return ['ok' => false, 'error' => $cek['message']];
            }
            $diskon   = (int) $cek['diskon'];
            $kuponRow = $cek['kupon'];
        }

        $pembayaran  = in_array($pembayaran, ['tunai', 'transfer', 'qris', 'bon'], true) ? $pembayaran : 'tunai';
        $namaFinal   = trim($namaPembeli) !== '' ? trim($namaPembeli) : 'Pembeli Langsung';
        if ($pembayaran === 'bon' && $namaFinal === 'Pembeli Langsung') {
            return ['ok' => false, 'error' => 'Untuk pembayaran Bon / Hutang, pilih Member atau isi Nama Pelanggan.'];
        }

        $total       = max(0, $subtotal - $diskon);
        $poinDidapat = $memberId ? intdiv($total, self::PER_POIN) : 0;
        $now         = date('Y-m-d H:i:s');
        $kodeInvoice = $this->generateInvoiceCode();

        $this->db->transBegin();

        $terpotong = [];
        foreach ($selected as $row) {
            $pid = (int) $row['produk']['id'];
            $qty = (int) $row['qty'];
            $this->db->table('produk')
                ->set('stok', 'stok - ' . $qty, false)
                ->where('id', $pid)
                ->where('stok >=', $qty)
                ->update();
            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Stok ' . $row['produk']['nmproduk'] . ' tidak mencukupi.'];
            }
            $terpotong[] = $pid;
        }

        if ($kuponRow) {
            $this->db->table('kupon')
                ->where('id', (int) $kuponRow['id'])
                ->set('terpakai', 'terpakai + 1', false)
                ->update();
        }

        $isBon = ($pembayaran === 'bon');
        $this->insert([
            'kode_invoice'     => $kodeInvoice,
            'member_id'        => $memberId,
            'nama_pelanggan'   => $namaFinal,
            'no_hp_pelanggan'  => $noHpPembeli !== '' ? $noHpPembeli : null,
            'kupon_id'         => $kuponRow ? (int) $kuponRow['id'] : null,
            'kode_kupon'       => $kuponRow ? $kuponRow['kode'] : null,
            'channel'          => 'kasir',
            'metode_pemenuhan' => 'pickup',
            'kurir'            => null,
            'ongkir'           => 0,
            'alamat'           => 'Kasir ' . (toko_profil()['nama_toko'] ?? 'Warung Kembar'),
            'catatan'          => $isBon ? 'Transaksi Kasir POS (Masuk Buku Bon)' : 'Transaksi Kasir POS',
            'pembayaran'       => $pembayaran,
            'bank_tujuan'      => null,
            'bukti_bayar'      => null,
            'status_bayar'     => $isBon ? 'bon' : 'paid',
            'subtotal'         => $subtotal,
            'diskon'           => $diskon,
            'poin_dipakai'     => 0,
            'total'            => $total,
            'poin_didapat'     => $poinDidapat,
            'status'           => 'Selesai',
            'catatan_tracking' => $isBon ? 'Transaksi kasir dicatat ke Buku Hutang (Bon).' : 'Transaksi kasir langsung selesai dan lunas.',
            'paid_at'          => $isBon ? null : $now,
            'received_at'      => $now,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $pesananId = (int) $this->getInsertID();

        $rincianParts = [];
        foreach ($selected as $row) {
            $p   = $row['produk'];
            $qty = (int) $row['qty'];
            $this->db->table('pesanan_item')->insert([
                'pesanan_id'    => $pesananId,
                'produk_id'     => (int) $p['id'],
                'nmproduk'      => $p['nmproduk'],
                'harga'         => (int) $p['harga'],
                'qty'           => $qty,
                'subtotal_item' => (int) $p['harga'] * $qty,
                'catatan_item'  => $row['catatan'] !== '' ? $row['catatan'] : 'Kasir POS',
            ]);
            $rincianParts[] = $p['nmproduk'] . ' (' . $qty . 'x)';
        }

        if ($memberId && $poinDidapat > 0) {
            $this->db->table('members')
                ->set('poin', 'poin + ' . $poinDidapat, false)
                ->where('id', $memberId)
                ->update();
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Transaksi kasir gagal disimpan.'];
        }
        $this->db->transCommit();

        // Catat ke Buku Bon atau Arus Kas Masuk
        if ($isBon) {
            (new HutangService())->buatBon([
                'member_id'      => $memberId,
                'pesanan_id'     => $pesananId,
                'nama_pelanggan' => $namaFinal,
                'no_hp'          => $noHpPembeli,
                'rincian_barang' => implode(', ', $rincianParts),
                'total_hutang'   => $total,
                'tanggal_hutang' => date('Y-m-d'),
                'jatuh_tempo'    => $jatuhTempoBon ?: date('Y-m-d', strtotime('+7 days')),
                'catatan'        => 'Bon dari Kasir POS (' . $kodeInvoice . ')',
                'dicatat_oleh'   => $petugasId,
            ]);
        } else {
            (new ArusKasModel())->catat(
                'masuk',
                'penjualan',
                $total,
                'Penjualan Kasir ' . $kodeInvoice . ' - ' . $namaFinal . ' (' . strtoupper($pembayaran) . ')',
                $kodeInvoice,
                $petugasId,
                date('Y-m-d')
            );
        }

        $notif       = new NotifikasiModel();
        $produkModel = new ProdukModel();
        foreach ($terpotong as $pid) {
            $pr = $produkModel->find($pid);
            if ($pr) {
                $notif->pushStokMenipis($pr);
            }
        }
        if ($memberId) {
            $notif->notifyMember(
                $memberId,
                'Transaksi Warung ' . $kodeInvoice,
                'Terima kasih berbelanja di warung! Anda mendapat +' . $poinDidapat . ' poin loyalitas.',
                site_url('pesanan/' . $pesananId),
                'success'
            );
            CustomerCrmService::syncAfterOrderEvent($memberId, true);
        }

        return ['ok' => true, 'id' => $pesananId, 'kode_invoice' => $kodeInvoice];
    }

    private function catatArusKasPenjualanIfAbsent(array $pesanan): void
    {
        $kode = (string) ($pesanan['kode_invoice'] ?? '');
        if ($kode === '' || ($pesanan['pembayaran'] ?? '') === 'bon') {
            return;
        }
        $exists = $this->db->table('arus_kas')
            ->where('referensi_kode', $kode)
            ->where('kategori', 'penjualan')
            ->countAllResults();
        if ($exists > 0) {
            return;
        }
        (new ArusKasModel())->catat(
            'masuk',
            'penjualan',
            (int) ($pesanan['total'] ?? 0),
            'Penjualan ' . $kode . ' - ' . ($pesanan['nama_pelanggan'] ?? 'Pelanggan') . ' (' . strtoupper((string) ($pesanan['pembayaran'] ?? 'COD')) . ')',
            $kode,
            session()->get('staff_id') ? (int) session()->get('staff_id') : null,
            date('Y-m-d')
        );
    }

    /**
     * Seri omzet vs target 6 bulan terakhir (hanya transaksi Selesai).
     *
     * @return array{labels: list<string>, actual: list<int>, target: list<int>}
     */
    public function getMonthlyRevenueSeries(int $months = 6): array
    {
        $labels = [];
        $actual = [];
        $target = [];

        $targetModel = new TargetPenjualanModel();
        $bulanNama   = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = $months - 1; $i >= 0; $i--) {
            $ts    = strtotime(date('Y-m-01') . " -{$i} months");
            $tahun = (int) date('Y', $ts);
            $bulan = (int) date('n', $ts);
            $start = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
            $end   = date('Y-m-t 23:59:59', $ts);

            $sumRow = $this->db->table('pesanan')
                ->selectSum('total', 'omzet')
                ->where('status', 'Selesai')
                ->where('created_at >=', $start)
                ->where('created_at <=', $end)
                ->get()
                ->getRowArray();

            $labels[] = $bulanNama[$bulan] . ' ' . substr((string) $tahun, -2);
            $actual[] = (int) ($sumRow['omzet'] ?? 0);
            $target[] = $targetModel->getTargetFor($tahun, $bulan);
        }

        return compact('labels', 'actual', 'target');
    }

    /**
     * Penjualan per kategori Warung Kembar (dari pesanan Selesai).
     *
     * @return array{labels: list<string>, totals: list<int>}
     */
    public function getSalesByCategory(): array
    {
        $rows = $this->db->table('pesanan_item pi')
            ->select('COALESCE(p.kategori, "Lainnya") AS kategori, SUM(pi.subtotal_item) AS omzet')
            ->join('pesanan o', 'o.id = pi.pesanan_id', 'inner')
            ->join('produk p', 'p.id = pi.produk_id', 'left')
            ->where('o.status', 'Selesai')
            ->groupBy('kategori')
            ->orderBy('omzet', 'DESC')
            ->get()
            ->getResultArray();

        $labels = [];
        $totals = [];
        foreach ($rows as $row) {
            $labels[] = (string) $row['kategori'];
            $totals[] = (int) $row['omzet'];
        }

        return compact('labels', 'totals');
    }
}
