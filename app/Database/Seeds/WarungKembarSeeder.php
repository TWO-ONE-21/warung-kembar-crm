<?php

namespace App\Database\Seeds;

use App\Models\ProfilTokoModel;
use CodeIgniter\Database\Seeder;

class WarungKembarSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $today = date('Y-m-d');

        // Bersihkan tabel agar seeder aman dijalankan ulang kapan saja
        $this->db->disableForeignKeyChecks();
        foreach ([
            'activity_logs', 'email_logs', 'omnichannel_messages', 'complaint_replies',
            'complaints', 'customer_interactions', 'notifikasi', 'ulasan_pesanan',
            'keranjang_aktif', 'arus_kas', 'kulakan_stok', 'hutang_pembayaran',
            'hutang_pelanggan', 'pesanan_item', 'pesanan', 'target_penjualan',
            'kupon', 'produk', 'members', 'profil_toko', 'users',
        ] as $tbl) {
            if ($this->db->tableExists($tbl)) {
                $this->db->table($tbl)->truncate();
            }
        }
        $this->db->enableForeignKeyChecks();

        // 1. Staff Users (Owner, Admin / Penjaga Warung, & CS / Sales)
        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'xyz',
                'username'   => 'owner',
                'email'      => 'owner@warungkembar.local',
                'no_hp'      => 'xyz',
                'role'       => 'owner',
                'password'   => password_hash('owner123', PASSWORD_DEFAULT),
                'aktif'      => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Penjaga Warung Kembar',
                'username'   => 'admin',
                'email'      => 'admin@warungkembar.local',
                'no_hp'      => 'xyz',
                'role'       => 'admin',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'aktif'      => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Sari Customer Care',
                'username'   => 'cs',
                'email'      => 'cs@warungkembar.local',
                'no_hp'      => '081299001122',
                'role'       => 'cs',
                'password'   => password_hash('cs123', PASSWORD_DEFAULT),
                'aktif'      => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Rani Sales Warung',
                'username'   => 'cs_rani',
                'email'      => 'rani.cs@warungkembar.local',
                'no_hp'      => '081299001133',
                'role'       => 'cs',
                'password'   => password_hash('cs123', PASSWORD_DEFAULT),
                'aktif'      => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        $adminId = (int) $this->db->table('users')->where('username', 'admin')->get()->getRow('id');
        $ownerId = (int) $this->db->table('users')->where('username', 'owner')->get()->getRow('id');
        $csId    = (int) $this->db->table('users')->where('username', 'cs')->get()->getRow('id');

        // 2. Profil Toko (Semua placeholder yang belum diberikan client = 'xyz' & 100% editable oleh Owner)
        $this->db->table('profil_toko')->insert([
            'nama_toko'              => 'Warung Kembar',
            'nama_pemilik'           => 'xyz',
            'nmid'                   => 'xyz',
            'alamat'                 => 'xyz',
            'maps_url'               => 'xyz',
            'jam_buka'               => 'xyz',
            'no_wa'                  => 'xyz',
            'contact_email'          => 'halo@warungkembar.id',
            'contact_instagram'      => '@warungkembar.id',
            'rekening_json'          => json_encode(ProfilTokoModel::defaultRekening(), JSON_UNESCAPED_UNICODE),
            'qris_image'             => 'uploads/toko/qris.svg',
            'foto_outlet'            => 'uploads/toko/doc-outlet.svg',
            'foto_owner'             => 'uploads/toko/doc-owner.svg',
            'foto_suasana'           => 'uploads/toko/doc-suasana.svg',
            'sejarah_singkat'        => 'xyz',
            'visi_misi'              => 'xyz',
            'rfm_config_json'        => json_encode(ProfilTokoModel::defaultRfmConfig()),
            'automation_config_json' => json_encode(ProfilTokoModel::defaultAutomationConfig()),
            'updated_at'             => $now,
        ]);

        // 3. Members Demo (5 Segmen RFM + Kategori Baru/Loyal/VIP + Sales Pipeline)
        $passMember = password_hash('member123', PASSWORD_DEFAULT);
        $this->db->table('members')->insertBatch([
            [
                'nama'               => 'Budi Santoso',
                'username'           => 'budi',
                'email'              => 'budi@member.local',
                'no_hp'              => '081234560001',
                'tanggal_lahir'      => '1992-05-14',
                'alamat'             => 'Gang Melati No. 12, Sekitar Warung Kembar',
                'password'           => $passMember,
                'poin'               => 240,
                'limit_bon'          => 250000,
                'kategori_pelanggan' => 'VIP',
                'pipeline_stage'     => 'loyal',
                'pipeline_notes'     => 'Langganan beras & telur rutin tiap minggu.',
                'created_at'         => date('Y-m-d H:i:s', strtotime('-150 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Rina Kartika',
                'username'           => 'rina',
                'email'              => 'rina@member.local',
                'no_hp'              => '081234560002',
                'tanggal_lahir'      => '1995-08-21',
                'alamat'             => 'Jl. Kenanga Blok B4',
                'password'           => $passMember,
                'poin'               => 115,
                'limit_bon'          => 200000,
                'kategori_pelanggan' => 'Loyal',
                'pipeline_stage'     => 'loyal',
                'pipeline_notes'     => 'Aktif pesan via web & Instagram.',
                'created_at'         => date('Y-m-d H:i:s', strtotime('-120 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Doni Pratama',
                'username'           => 'doni',
                'email'              => 'doni@member.local',
                'no_hp'              => '081234560003',
                'tanggal_lahir'      => '1998-' . date('m-d'),
                'alamat'             => 'Perumahan Asri No. 8',
                'password'           => $passMember,
                'poin'               => 45,
                'limit_bon'          => 150000,
                'kategori_pelanggan' => 'Loyal',
                'pipeline_stage'     => 'deal',
                'pipeline_notes'     => 'Sedang negosiasi paket jajanan acara keluarga.',
                'created_at'         => date('Y-m-d H:i:s', strtotime('-4 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Siti Rahma',
                'username'           => 'siti',
                'email'              => 'siti@member.local',
                'no_hp'              => '081234560004',
                'tanggal_lahir'      => '1990-11-02',
                'alamat'             => 'Dusun II RT 03',
                'password'           => $passMember,
                'poin'               => 22,
                'limit_bon'          => 100000,
                'kategori_pelanggan' => 'Baru',
                'pipeline_stage'     => 'negosiasi',
                'pipeline_notes'     => 'Sudah >30 hari belum belanja, target promo kangen.',
                'created_at'         => date('Y-m-d H:i:s', strtotime('-110 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Agus Wijaya',
                'username'           => 'agus',
                'email'              => 'agus@member.local',
                'no_hp'              => '081234560005',
                'tanggal_lahir'      => '1988-03-19',
                'alamat'             => 'Jl. Baru No. 21',
                'password'           => $passMember,
                'poin'               => 8,
                'limit_bon'          => 100000,
                'kategori_pelanggan' => 'Baru',
                'pipeline_stage'     => 'prospek',
                'pipeline_notes'     => 'Baru tanya harga minyak goreng grosir.',
                'created_at'         => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'         => $now,
            ],
        ]);

        $memberIds = [];
        foreach ($this->db->table('members')->get()->getResultArray() as $m) {
            $memberIds[$m['username']] = (int) $m['id'];
        }

        // 4. Produk Khas Warung Kembar (12 produk lintas 6 kategori + contoh stok menipis & expired)
        $produkData = [
            [
                'kdproduk'        => 'WKB-001',
                'nmproduk'        => 'Beras Pulen Premium 5 Kg',
                'kategori'        => 'Sembako',
                'satuan'          => 'pack',
                'harga_beli'      => 68000,
                'harga'           => 75000,
                'stok'            => 18,
                'min_stok'        => 5,
                'tanggal_expired' => date('Y-m-d', strtotime('+180 days')),
                'deskripsi'       => 'Beras pulen bersih cocok untuk kebutuhan harian keluarga.',
                'gambar'          => 'wk-beras.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-002',
                'nmproduk'        => 'Minyak Goreng Kemasan 1 Liter',
                'kategori'        => 'Sembako',
                'satuan'          => 'pack',
                'harga_beli'      => 15500,
                'harga'           => 18000,
                'stok'            => 4, // Low stock demo!
                'min_stok'        => 8,
                'tanggal_expired' => date('Y-m-d', strtotime('+150 days')),
                'deskripsi'       => 'Minyak goreng jernih kemasan pouch 1 liter.',
                'gambar'          => 'wk-minyak.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-003',
                'nmproduk'        => 'Gula Pasir Kristal 1 Kg',
                'kategori'        => 'Sembako',
                'satuan'          => 'kg',
                'harga_beli'      => 15000,
                'harga'           => 17500,
                'stok'            => 24,
                'min_stok'        => 6,
                'tanggal_expired' => date('Y-m-d', strtotime('+240 days')),
                'deskripsi'       => 'Gula pasir manis higienis kemasan 1 kg.',
                'gambar'          => 'wk-gula.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-004',
                'nmproduk'        => 'Telur Ayam Negeri 1 Kg',
                'kategori'        => 'Sembako',
                'satuan'          => 'kg',
                'harga_beli'      => 26000,
                'harga'           => 29000,
                'stok'            => 3, // Low stock demo!
                'min_stok'        => 6,
                'tanggal_expired' => date('Y-m-d', strtotime('+10 days')), // Expiring soon demo!
                'deskripsi'       => 'Telur ayam segar pilihan langsung dari peternak lokal.',
                'gambar'          => 'wk-telur.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-005',
                'nmproduk'        => 'Risol Mayo & Sayur (Isi 5)',
                'kategori'        => 'Jajanan Pasar & Kue Basah',
                'satuan'          => 'mika',
                'harga_beli'      => 9000,
                'harga'           => 12000,
                'stok'            => 15,
                'min_stok'        => 5,
                'tanggal_expired' => date('Y-m-d', strtotime('+2 days')), // Expiring soon demo!
                'deskripsi'       => 'Jajanan pasar favorit, gurih dan renyah isi 5 pcs per mika.',
                'gambar'          => 'wk-risol.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-006',
                'nmproduk'        => 'Lemper Ayam & Kue Lapis (Isi 6)',
                'kategori'        => 'Jajanan Pasar & Kue Basah',
                'satuan'          => 'mika',
                'harga_beli'      => 11000,
                'harga'           => 15000,
                'stok'            => 10,
                'min_stok'        => 4,
                'tanggal_expired' => date('Y-m-d', strtotime('-1 days')), // Already expired demo!
                'deskripsi'       => 'Kue basah tradisional buatan pagi hari, cocok untuk sarapan & arisan.',
                'gambar'          => 'wk-lemper.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-007',
                'nmproduk'        => 'Snack Renceng Anak Mix (10 Sachet)',
                'kategori'        => 'Jajanan Anak & Renceng',
                'satuan'          => 'renceng',
                'harga_beli'      => 7500,
                'harga'           => 10000,
                'stok'            => 30,
                'min_stok'        => 8,
                'tanggal_expired' => date('Y-m-d', strtotime('+90 days')),
                'deskripsi'       => 'Jajanan anak renceng isi 10 sachet rasa keju & jagung bakar.',
                'gambar'          => 'wk-chiki.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-008',
                'nmproduk'        => 'Wafer Cokelat Renceng (10 Pcs)',
                'kategori'        => 'Jajanan Anak & Renceng',
                'satuan'          => 'renceng',
                'harga_beli'      => 8000,
                'harga'           => 10500,
                'stok'            => 26,
                'min_stok'        => 6,
                'tanggal_expired' => date('Y-m-d', strtotime('+12 days')), // Expiring soon demo!
                'deskripsi'       => 'Wafer krim cokelat favorit anak-anak dalam kemasan renceng hemat.',
                'gambar'          => 'wk-wafer.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-009',
                'nmproduk'        => 'Keripik Singkong Balado 500 gr',
                'kategori'        => 'Snack Kiloan & Kemasan',
                'satuan'          => 'bungkus',
                'harga_beli'      => 14000,
                'harga'           => 18000,
                'stok'            => 22,
                'min_stok'        => 5,
                'tanggal_expired' => date('Y-m-d', strtotime('+60 days')),
                'deskripsi'       => 'Snack kiloan kemasan standing pouch 500 gr, pedas manis renyah.',
                'gambar'          => 'wk-keripik.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-010',
                'nmproduk'        => 'Kacang Bawang Gurih 250 gr',
                'kategori'        => 'Snack Kiloan & Kemasan',
                'satuan'          => 'bungkus',
                'harga_beli'      => 11500,
                'harga'           => 15000,
                'stok'            => 19,
                'min_stok'        => 5,
                'tanggal_expired' => date('Y-m-d', strtotime('+75 days')),
                'deskripsi'       => 'Kacang bawang renyah wangi daun jeruk untuk camilan santai.',
                'gambar'          => 'wk-kacang.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-011',
                'nmproduk'        => 'Paket Teh Botol & Kopi Sachet (6 Pcs)',
                'kategori'        => 'Minuman',
                'satuan'          => 'pack',
                'harga_beli'      => 18000,
                'harga'           => 22000,
                'stok'            => 25,
                'min_stok'        => 6,
                'tanggal_expired' => date('Y-m-d', strtotime('+120 days')),
                'deskripsi'       => 'Minuman dingin siap minum dan paket kopi sachet hemat.',
                'gambar'          => 'wk-teh.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'kdproduk'        => 'WKB-012',
                'nmproduk'        => 'Nugget Ayam & Sosis Frozen 500 gr',
                'kategori'        => 'Frozen Food & Siap Santap',
                'satuan'          => 'pack',
                'harga_beli'      => 27000,
                'harga'           => 32000,
                'stok'            => 14,
                'min_stok'        => 4,
                'tanggal_expired' => date('Y-m-d', strtotime('+95 days')),
                'deskripsi'       => 'Makanan beku praktis siap goreng untuk lauk harian & bekal sekolah.',
                'gambar'          => 'wk-nugget.svg',
                'aktif'           => 'Y',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];
        $this->db->table('produk')->insertBatch($produkData);

        $produkMap = [];
        foreach ($this->db->table('produk')->get()->getResultArray() as $p) {
            $produkMap[$p['kdproduk']] = $p;
        }

        // 5. Voucher / Kupon Tersegmentasi RFM + Non-Member
        $this->db->table('kupon')->insertBatch([
            [
                'kode'           => 'KEMBAR10',
                'judul'          => 'Promo Belanja Hemat Warung Kembar 10%',
                'deskripsi'      => 'Berlaku untuk semua pelanggan dengan minimal belanja Rp 30.000.',
                'jenis'          => 'persen',
                'nilai'          => 10,
                'maks_diskon'    => 15000,
                'min_belanja'    => 30000,
                'kuota'          => 200,
                'terpakai'       => 5,
                'target_segment' => 'all',
                'mulai_tanggal'  => date('Y-m-01', strtotime('-1 month')),
                'sampai_tanggal' => date('Y-m-t', strtotime('+3 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'NONMEMBER2K',
                'judul'          => 'Potongan Pembeli Langsung Rp 2.000',
                'deskripsi'      => 'Khusus pembeli non-member di Kasir Warung Kembar.',
                'jenis'          => 'nominal',
                'nilai'          => 2000,
                'maks_diskon'    => 2000,
                'min_belanja'    => 15000,
                'kuota'          => 150,
                'terpakai'       => 3,
                'target_segment' => 'non_member',
                'mulai_tanggal'  => date('Y-m-01'),
                'sampai_tanggal' => date('Y-m-t', strtotime('+3 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'CHAMP15',
                'judul'          => 'Diskon Eksklusif Champions 15%',
                'deskripsi'      => 'Khusus member segmen Champions sebagai apresiasi pelanggan paling loyal.',
                'jenis'          => 'persen',
                'nilai'          => 15,
                'maks_diskon'    => 30000,
                'min_belanja'    => 50000,
                'kuota'          => 100,
                'terpakai'       => 2,
                'target_segment' => 'champions',
                'mulai_tanggal'  => date('Y-m-01'),
                'sampai_tanggal' => date('Y-m-t', strtotime('+3 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'LOYAL12',
                'judul'          => 'Bonus Loyal Customers 12%',
                'deskripsi'      => 'Potongan 12% khusus member segmen Loyal Customers.',
                'jenis'          => 'persen',
                'nilai'          => 12,
                'maks_diskon'    => 20000,
                'min_belanja'    => 40000,
                'kuota'          => 100,
                'terpakai'       => 1,
                'target_segment' => 'loyal',
                'mulai_tanggal'  => date('Y-m-01'),
                'sampai_tanggal' => date('Y-m-t', strtotime('+3 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'POTEN5K',
                'judul'          => 'Voucher Semangat Belanja Rp 5.000',
                'deskripsi'      => 'Khusus member Potential Loyalist agar makin rutin berbelanja.',
                'jenis'          => 'nominal',
                'nilai'          => 5000,
                'maks_diskon'    => 5000,
                'min_belanja'    => 25000,
                'kuota'          => 100,
                'terpakai'       => 0,
                'target_segment' => 'potential',
                'mulai_tanggal'  => date('Y-m-01'),
                'sampai_tanggal' => date('Y-m-t', strtotime('+3 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'WINBACK10K',
                'judul'          => 'Promo Kangen Warung Kembar Rp 10.000',
                'deskripsi'      => 'Khusus member At Risk untuk belanja kembali di Warung Kembar.',
                'jenis'          => 'nominal',
                'nilai'          => 10000,
                'maks_diskon'    => 10000,
                'min_belanja'    => 30000,
                'kuota'          => 50,
                'terpakai'       => 0,
                'target_segment' => 'at_risk',
                'mulai_tanggal'  => date('Y-m-01'),
                'sampai_tanggal' => date('Y-m-t', strtotime('+2 months')),
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        // 6. Target Penjualan 6 Bulan Terakhir
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime(date('Y-m-01') . " -{$i} months");
            $this->db->table('target_penjualan')->insert([
                'tahun'          => (int) date('Y', $ts),
                'bulan'          => (int) date('n', $ts),
                'target_nominal' => 500000 + ($i === 0 ? 500000 : (5 - $i) * 50000),
                'updated_by'     => $ownerId,
                'updated_at'     => $now,
            ]);
        }

        // 7. Helper seed pesanan selesai historis (memastikan 5 segmen RFM + tren 6 bulan akurat)
        $invSeq = 1;
        $seedOrder = function (
            string $memberKey,
            int $daysAgo,
            array $itemSpecs,
            string $channel = 'online',
            string $pembayaran = 'transfer',
            string $status = 'Selesai',
            string $statusBayar = 'paid',
            ?string $bukti = null
        ) use (&$invSeq, $memberIds, $produkMap, $adminId): int {
            $mid   = $memberIds[$memberKey];
            $mRow  = $this->db->table('members')->where('id', $mid)->get()->getRowArray();
            $tgl   = date('Y-m-d H:i:s', strtotime("-{$daysAgo} days"));
            $kode  = 'WKB-' . date('Ymd', strtotime($tgl)) . '-' . str_pad((string) $invSeq++, 3, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $items    = [];
            foreach ($itemSpecs as [$kd, $qty]) {
                $p    = $produkMap[$kd];
                $sub  = (int) $p['harga'] * $qty;
                $subtotal += $sub;
                $items[] = [
                    'produk_id'     => (int) $p['id'],
                    'nmproduk'      => $p['nmproduk'],
                    'harga'         => (int) $p['harga'],
                    'qty'           => $qty,
                    'subtotal_item' => $sub,
                ];
            }

            $ongkir = $channel === 'online' ? 3000 : 0;
            $total  = $subtotal + $ongkir;
            $poin   = (int) floor($total / 10000);

            $this->db->table('pesanan')->insert([
                'kode_invoice'     => $kode,
                'member_id'        => $mid,
                'nama_pelanggan'   => $mRow['nama'],
                'no_hp_pelanggan'  => $mRow['no_hp'],
                'channel'          => $channel,
                'metode_pemenuhan' => $channel === 'online' ? 'antar' : 'pickup',
                'kurir'            => $channel === 'online' ? 'Antar Sekitar Warung (15–30 mnt)' : null,
                'ongkir'           => $ongkir,
                'alamat'           => $mRow['alamat'],
                'pembayaran'       => $pembayaran,
                'bank_tujuan'      => $pembayaran === 'transfer' ? 'bri' : null,
                'bukti_bayar'      => $bukti,
                'status_bayar'     => $statusBayar,
                'subtotal'         => $subtotal,
                'diskon'           => 0,
                'poin_dipakai'     => 0,
                'total'            => $total,
                'poin_didapat'     => $poin,
                'status'           => $status,
                'catatan_tracking' => $status === 'Selesai' ? 'Pesanan telah diterima pelanggan.' : ($status === 'Dikirim' ? 'Sedang diantar kurir warung.' : 'Menunggu pengecekan admin.'),
                'paid_at'          => $statusBayar === 'paid' ? $tgl : null,
                'received_at'      => $status === 'Selesai' ? $tgl : null,
                'created_at'       => $tgl,
                'updated_at'       => $tgl,
            ]);
            $oid = (int) $this->db->insertID();

            foreach ($items as &$it) {
                $it['pesanan_id'] = $oid;
            }
            unset($it);
            $this->db->table('pesanan_item')->insertBatch($items);

            if ($statusBayar === 'paid') {
                $this->db->table('arus_kas')->insert([
                    'tanggal'        => date('Y-m-d', strtotime($tgl)),
                    'jenis'          => 'masuk',
                    'kategori'       => 'penjualan',
                    'referensi_kode' => $kode,
                    'keterangan'     => 'Penjualan ' . $kode . ' - ' . $mRow['nama'],
                    'nominal'        => $total,
                    'dicatat_oleh'   => $adminId,
                    'created_at'     => $tgl,
                ]);
            }

            return $oid;
        };

        // Budi -> Champions (8 selesai, recency 2 hr, monetary > 600k => R5 + F5 + M5 = 15)
        $budiOrder1 = $seedOrder('budi', 2, [['WKB-001', 1], ['WKB-002', 1], ['WKB-009', 1]], 'online', 'qris');
        $seedOrder('budi', 9, [['WKB-001', 1], ['WKB-004', 1]], 'kasir', 'tunai');
        $seedOrder('budi', 21, [['WKB-012', 2], ['WKB-003', 1]], 'online', 'transfer');
        $seedOrder('budi', 38, [['WKB-001', 1], ['WKB-005', 2]], 'kasir', 'tunai');
        $seedOrder('budi', 58, [['WKB-011', 2], ['WKB-009', 2]], 'online', 'transfer');
        $seedOrder('budi', 82, [['WKB-001', 1], ['WKB-007', 2]], 'kasir', 'tunai');
        $seedOrder('budi', 112, [['WKB-004', 2], ['WKB-010', 2]], 'online', 'qris');
        $seedOrder('budi', 142, [['WKB-001', 1], ['WKB-003', 2]], 'kasir', 'tunai');
        // Pesanan aktif Budi berstatus 'Dikirim' siap uji tombol "Pesanan Diterima"!
        $budiActiveOrder = $seedOrder('budi', 0, [['WKB-005', 2], ['WKB-009', 1], ['WKB-011', 1]], 'online', 'transfer', 'Dikirim', 'paid', 'uploads/bukti/demo-bukti-transfer.svg');

        // Rina -> Loyal Customers (5 selesai, recency 10 hr, monetary ~300k => R4 + F4 + M4 = 12)
        $rinaOrder1 = $seedOrder('rina', 10, [['WKB-001', 1], ['WKB-005', 1]], 'online', 'transfer');
        $seedOrder('rina', 26, [['WKB-012', 1], ['WKB-003', 1]], 'kasir', 'tunai');
        $seedOrder('rina', 48, [['WKB-004', 1], ['WKB-009', 2]], 'online', 'qris');
        $seedOrder('rina', 75, [['WKB-002', 2], ['WKB-010', 1]], 'kasir', 'tunai');
        $seedOrder('rina', 108, [['WKB-011', 2], ['WKB-007', 1]], 'online', 'transfer');
        // Pesanan Rina menunggu verifikasi bukti bayar (untuk uji Lightbox klik nama pelanggan!)
        $rinaPendingOrder = $seedOrder('rina', 0, [['WKB-012', 1], ['WKB-004', 1]], 'online', 'transfer', 'Menunggu Konfirmasi', 'unpaid', 'uploads/bukti/demo-bukti-transfer.svg');

        // Doni -> Potential Loyalist (3 selesai, recency 18 hr, monetary ~125k => R3 + F3 + M3 = 9)
        $doniOrder1 = $seedOrder('doni', 18, [['WKB-009', 2], ['WKB-007', 1]], 'online', 'cod');
        $seedOrder('doni', 42, [['WKB-011', 1], ['WKB-005', 2]], 'kasir', 'tunai');
        $seedOrder('doni', 68, [['WKB-003', 1], ['WKB-010', 1]], 'online', 'transfer');

        // Siti -> At Risk (2 selesai, recency 45 hr, monetary ~72k => R2 + F2 + M2 = 6)
        $seedOrder('siti', 45, [['WKB-002', 1], ['WKB-003', 1]], 'kasir', 'tunai');
        $seedOrder('siti', 92, [['WKB-004', 1], ['WKB-008', 1]], 'online', 'cod');

        // Agus -> Lost / Hibernating (1 selesai, recency 95 hr, monetary 25k => R1 + F1 + M1 = 3)
        $seedOrder('agus', 95, [['WKB-011', 1]], 'online', 'cod');

        // 8. Ulasan & Balasan Staff
        $this->db->table('ulasan_pesanan')->insertBatch([
            [
                'pesanan_id'    => $budiOrder1,
                'member_id'     => $memberIds['budi'],
                'rating'        => 5,
                'ulasan'        => 'Berasnya pulen, keripik balado renyah, dan pengantaran cepat sekali!',
                'balasan_admin' => 'Terima kasih banyak Pak Budi! Ditunggu pesanan berikutnya di Warung Kembar.',
                'dibalas_oleh'  => $adminId,
                'role_pembalas' => 'admin',
                'replied_at'    => date('Y-m-d H:i:s', strtotime('-1 day')),
                'created_at'    => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            [
                'pesanan_id'    => $rinaOrder1,
                'member_id'     => $memberIds['rina'],
                'rating'        => 5,
                'ulasan'        => 'Sangat praktis bisa pesan sembako & jajanan pasar lewat web tanpa antre.',
                'balasan_admin' => 'Terima kasih Ibu Rina atas kepercayaannya kepada Warung Kembar!',
                'dibalas_oleh'  => $ownerId,
                'role_pembalas' => 'owner',
                'replied_at'    => date('Y-m-d H:i:s', strtotime('-8 days')),
                'created_at'    => date('Y-m-d H:i:s', strtotime('-9 days')),
            ],
            [
                'pesanan_id'    => $doniOrder1,
                'member_id'     => $memberIds['doni'],
                'rating'        => 4,
                'ulasan'        => 'Snack kiloannya lengkap dan harganya ramah di kantong.',
                'balasan_admin' => null,
                'dibalas_oleh'  => null,
                'role_pembalas' => null,
                'replied_at'    => null,
                'created_at'    => date('Y-m-d H:i:s', strtotime('-17 days')),
            ],
        ]);

        // 9. Keranjang Aktif (Abandoned Cart untuk Monitoring Admin & Owner)
        $cartItem1 = $produkMap['WKB-001'];
        $cartItem2 = $produkMap['WKB-009'];
        $this->db->table('keranjang_aktif')->insert([
            'member_id'   => $memberIds['doni'],
            'cart_json'   => json_encode([
                [
                    'id'       => (int) $cartItem1['id'],
                    'kdproduk' => $cartItem1['kdproduk'],
                    'nmproduk' => $cartItem1['nmproduk'],
                    'harga'    => (int) $cartItem1['harga'],
                    'qty'      => 1,
                    'gambar'   => 'uploads/produk/' . $cartItem1['gambar'],
                ],
                [
                    'id'       => (int) $cartItem2['id'],
                    'kdproduk' => $cartItem2['kdproduk'],
                    'nmproduk' => $cartItem2['nmproduk'],
                    'harga'    => (int) $cartItem2['harga'],
                    'qty'      => 2,
                    'gambar'   => 'uploads/produk/' . $cartItem2['gambar'],
                ],
            ], JSON_UNESCAPED_UNICODE),
            'jumlah_item' => 3,
            'subtotal'    => (int) $cartItem1['harga'] + ((int) $cartItem2['harga'] * 2),
            'updated_at'  => date('Y-m-d H:i:s', strtotime('-3 hours')),
        ]);

        // 10. KHAS WARUNG KEMBAR: Buku Hutang / Bon Pelanggan (Overdue, Dicicil/Jatuh Tempo, Lunas)
        $this->db->table('hutang_pelanggan')->insert([
            'kode_bon'       => 'BON-' . date('Ymd', strtotime('-12 days')) . '-001',
            'member_id'      => $memberIds['siti'],
            'pesanan_id'     => null,
            'nama_pelanggan' => 'Siti Rahma',
            'no_hp'          => '081234560004',
            'rincian_barang' => 'Minyak Goreng 1L (1), Gula Pasir 1Kg (1), Snack Renceng Anak (1)',
            'total_hutang'   => 45500,
            'total_dibayar'  => 0,
            'sisa_hutang'    => 45500,
            'tanggal_hutang' => date('Y-m-d', strtotime('-12 days')),
            'jatuh_tempo'    => date('Y-m-d', strtotime('-3 days')), // OVERDUE demo!
            'status'         => 'belum_lunas',
            'catatan'        => 'Bon kebutuhan dapur mingguan.',
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-12 days')),
            'updated_at'     => date('Y-m-d H:i:s', strtotime('-12 days')),
        ]);

        $this->db->table('hutang_pelanggan')->insert([
            'kode_bon'       => 'BON-' . date('Ymd', strtotime('-5 days')) . '-002',
            'member_id'      => $memberIds['budi'],
            'pesanan_id'     => null,
            'nama_pelanggan' => 'Budi Santoso',
            'no_hp'          => '081234560001',
            'rincian_barang' => 'Beras Pulen Premium 5Kg (1)',
            'total_hutang'   => 75000,
            'total_dibayar'  => 35000,
            'sisa_hutang'    => 40000,
            'tanggal_hutang' => date('Y-m-d', strtotime('-5 days')),
            'jatuh_tempo'    => date('Y-m-d', strtotime('+2 days')), // Jatuh tempo <= 3 hari demo!
            'status'         => 'dicicil',
            'catatan'        => 'Sudah dicicil sebagian, sisa dibayar akhir pekan.',
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-5 days')),
            'updated_at'     => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);
        $bonBudiId = (int) $this->db->insertID();

        $this->db->table('hutang_pembayaran')->insert([
            'hutang_id'     => $bonBudiId,
            'nominal'       => 35000,
            'metode'        => 'tunai',
            'tanggal_bayar' => date('Y-m-d', strtotime('-2 days')),
            'catatan'       => 'Cicilan pertama di warung',
            'dicatat_oleh'  => $adminId,
            'created_at'    => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);
        $this->db->table('arus_kas')->insert([
            'tanggal'        => date('Y-m-d', strtotime('-2 days')),
            'jenis'          => 'masuk',
            'kategori'       => 'pelunasan_bon',
            'referensi_kode' => 'BON-' . date('Ymd', strtotime('-5 days')) . '-002',
            'keterangan'     => 'Cicilan bon Budi Santoso (TUNAI)',
            'nominal'        => 35000,
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-2 days')),
        ]);

        $this->db->table('hutang_pelanggan')->insert([
            'kode_bon'       => 'BON-' . date('Ymd', strtotime('-18 days')) . '-003',
            'member_id'      => $memberIds['rina'],
            'pesanan_id'     => null,
            'nama_pelanggan' => 'Rina Kartika',
            'no_hp'          => '081234560002',
            'rincian_barang' => 'Nugget & Sosis Frozen (1), Paket Teh & Kopi (1)',
            'total_hutang'   => 54000,
            'total_dibayar'  => 54000,
            'sisa_hutang'    => 0,
            'tanggal_hutang' => date('Y-m-d', strtotime('-18 days')),
            'jatuh_tempo'    => date('Y-m-d', strtotime('-11 days')),
            'status'         => 'lunas',
            'catatan'        => 'Dilunasi tepat waktu.',
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-18 days')),
            'updated_at'     => date('Y-m-d H:i:s', strtotime('-12 days')),
        ]);
        $bonRinaId = (int) $this->db->insertID();

        $this->db->table('hutang_pembayaran')->insert([
            'hutang_id'     => $bonRinaId,
            'nominal'       => 54000,
            'metode'        => 'transfer',
            'tanggal_bayar' => date('Y-m-d', strtotime('-12 days')),
            'catatan'       => 'Pelunasan penuh via transfer',
            'dicatat_oleh'  => $adminId,
            'created_at'    => date('Y-m-d H:i:s', strtotime('-12 days')),
        ]);
        $this->db->table('arus_kas')->insert([
            'tanggal'        => date('Y-m-d', strtotime('-12 days')),
            'jenis'          => 'masuk',
            'kategori'       => 'pelunasan_bon',
            'referensi_kode' => 'BON-' . date('Ymd', strtotime('-18 days')) . '-003',
            'keterangan'     => 'Pelunasan bon Rina Kartika (TRANSFER)',
            'nominal'        => 54000,
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-12 days')),
        ]);

        // 11. KHAS WARUNG KEMBAR: Belanja Stok (Kulakan) + Catat Arus Kas Keluar
        $kulakanList = [
            [
                'kode_kulakan'         => 'KLK-' . date('Ymd', strtotime('-6 days')) . '-001',
                'produk_id'            => (int) $produkMap['WKB-001']['id'],
                'nama_barang'          => 'Beras Pulen Premium 5 Kg',
                'supplier'             => 'xyz',
                'qty'                  => 5,
                'satuan'               => 'pack',
                'harga_satuan'         => 68000,
                'total_biaya'          => 340000,
                'tanggal_kulakan'      => date('Y-m-d', strtotime('-6 days')),
                'tanggal_expired_baru' => date('Y-m-d', strtotime('+180 days')),
                'catatan'              => 'Restok beras mingguan',
                'dicatat_oleh'         => $ownerId,
                'created_at'           => date('Y-m-d H:i:s', strtotime('-6 days')),
            ],
            [
                'kode_kulakan'         => 'KLK-' . date('Ymd', strtotime('-3 days')) . '-002',
                'produk_id'            => (int) $produkMap['WKB-009']['id'],
                'nama_barang'          => 'Keripik Singkong Balado 500 gr',
                'supplier'             => 'xyz',
                'qty'                  => 10,
                'satuan'               => 'bungkus',
                'harga_satuan'         => 14000,
                'total_biaya'          => 140000,
                'tanggal_kulakan'      => date('Y-m-d', strtotime('-3 days')),
                'tanggal_expired_baru' => date('Y-m-d', strtotime('+60 days')),
                'catatan'              => 'Belanja stok snack kiloan',
                'dicatat_oleh'         => $adminId,
                'created_at'           => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
        ];
        $this->db->table('kulakan_stok')->insertBatch($kulakanList);

        foreach ($kulakanList as $klk) {
            $this->db->table('arus_kas')->insert([
                'tanggal'        => $klk['tanggal_kulakan'],
                'jenis'          => 'keluar',
                'kategori'       => 'kulakan',
                'referensi_kode' => $klk['kode_kulakan'],
                'keterangan'     => 'Kulakan ' . $klk['nama_barang'] . ' (' . $klk['qty'] . ' ' . $klk['satuan'] . ')',
                'nominal'        => $klk['total_biaya'],
                'dicatat_oleh'   => $klk['dicatat_oleh'],
                'created_at'     => $klk['created_at'],
            ]);
        }

        // Pengeluaran operasional contoh
        $this->db->table('arus_kas')->insert([
            'tanggal'        => date('Y-m-d', strtotime('-1 days')),
            'jenis'          => 'keluar',
            'kategori'       => 'operasional',
            'referensi_kode' => 'OPS-001',
            'keterangan'     => 'Beli plastik kemasan & token listrik warung',
            'nominal'        => 45000,
            'dicatat_oleh'   => $adminId,
            'created_at'     => date('Y-m-d H:i:s', strtotime('-1 days')),
        ]);

        // 12. Notifikasi Awal (Admin, Owner & Member)
        $this->db->table('notifikasi')->insertBatch([
            [
                'recipient_role' => 'admin',
                'recipient_id'   => null,
                'judul'          => 'Pesanan Menunggu Verifikasi Bukti',
                'pesan'          => 'Rina Kartika telah mengunggah bukti transfer. Silakan periksa dan verifikasi pembayaran.',
                'link_url'       => site_url('admin/transaksi/' . $rinaPendingOrder),
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'admin',
                'recipient_id'   => null,
                'judul'          => 'Pengingat Bon Lewat Jatuh Tempo',
                'pesan'          => 'Bon atas nama Siti Rahma sebesar Rp 45.500 sudah melewati jatuh tempo.',
                'link_url'       => site_url('admin/hutang?status=overdue'),
                'tipe'           => 'danger',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'owner',
                'recipient_id'   => null,
                'judul'          => 'Peringatan Stok & Kedaluwarsa Produk',
                'pesan'          => 'Terdapat produk stok menipis dan jajanan mendekati/lewat tanggal expired.',
                'link_url'       => site_url('owner/produk?filter=expired'),
                'tipe'           => 'danger',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'member',
                'recipient_id'   => $memberIds['budi'],
                'judul'          => 'Pesanan Sedang Diantar',
                'pesan'          => 'Pesanan Anda sedang menuju alamat. Klik "Pesanan Diterima" jika sudah sampai.',
                'link_url'       => site_url('pesanan/' . $budiActiveOrder),
                'tipe'           => 'info',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'member',
                'recipient_id'   => $memberIds['budi'],
                'judul'          => 'Pengingat Jatuh Tempo Bon',
                'pesan'          => 'Sisa bon Rp 40.000 jatuh tempo dalam 2 hari. Cek rincian di menu Buku Bon Saya.',
                'link_url'       => site_url('member/hutang'),
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'cs',
                'recipient_id'   => null,
                'judul'          => 'Tiket Komplain Baru Perlu Ditangani',
                'pesan'          => 'Rina Kartika menghubungi via Instagram & WhatsApp terkait pengantaran telur.',
                'link_url'       => site_url('cs/komplain'),
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
        ]);

        // 13. Interaksi & Komunikasi Pelanggan
        $this->db->table('customer_interactions')->insertBatch([
            [
                'member_id'            => $memberIds['budi'],
                'staff_id'             => $csId,
                'channel'              => 'whatsapp',
                'interaction_type'     => 'janji',
                'ringkasan'            => 'Pak Budi pesan beras pulen 5 kg (2 pack) untuk diantar besok pagi jam 08.00 WIB.',
                'hasil_komitmen'       => 'Disisihkan stok beras di rak depan untuk pengiriman pagi.',
                'follow_up_at'         => date('Y-m-d 08:00:00', strtotime('+1 day')),
                'status_tindak_lanjut' => 'dalam_proses',
                'created_at'           => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at'           => $now,
            ],
            [
                'member_id'            => $memberIds['doni'],
                'staff_id'             => $csId,
                'channel'              => 'warung',
                'interaction_type'     => 'penawaran',
                'ringkasan'            => 'Doni menanyakan harga paket snack & kue basah untuk acara pengajian 30 kotak.',
                'hasil_komitmen'       => 'Kirim rincian harga grosir via WhatsApp sore ini.',
                'follow_up_at'         => date('Y-m-d 16:00:00'),
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
                'created_at'           => date('Y-m-d H:i:s', strtotime('-4 hours')),
                'updated_at'           => $now,
            ],
            [
                'member_id'            => $memberIds['siti'],
                'staff_id'             => $adminId,
                'channel'              => 'whatsapp',
                'interaction_type'     => 'pembayaran',
                'ringkasan'            => 'Ibu Siti mengonfirmasi akan mencicil sisa buku bon minggu ini.',
                'hasil_komitmen'       => 'Catat pembayaran saat ibu Siti datang ke warung.',
                'follow_up_at'         => date('Y-m-d 10:00:00', strtotime('+2 days')),
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
                'created_at'           => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'           => $now,
            ],
        ]);

        // 14. Tiket Komplain Lintas Saluran + Thread Balasan
        $this->db->table('complaints')->insertBatch([
            [
                'nomor_tiket'      => 'KMP-' . date('Ymd') . '-001',
                'member_id'        => $memberIds['rina'],
                'pesanan_id'       => $rinaPendingOrder,
                'assigned_to'      => $csId,
                'channel'          => 'instagram',
                'pelapor_nama'     => 'Rina Kartika',
                'pelapor_email'    => 'rina@member.local',
                'pelapor_hp'       => '081234560002',
                'pelapor_sosmed'   => '@rina.kartika',
                'kategori_masalah' => 'Pengiriman',
                'judul'            => 'Konfirmasi waktu antar pesanan sembako',
                'deskripsi'        => 'Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?',
                'prioritas'        => 'tinggi',
                'status'           => 'diproses',
                'resolved_at'      => null,
                'created_at'       => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'nomor_tiket'      => 'KMP-' . date('Ymd') . '-002',
                'member_id'        => $memberIds['rina'],
                'pesanan_id'       => $rinaPendingOrder,
                'assigned_to'      => $csId,
                'channel'          => 'whatsapp',
                'pelapor_nama'     => 'Rina Kartika',
                'pelapor_email'    => 'rina@member.local',
                'pelapor_hp'       => '081234560002',
                'pelapor_sosmed'   => null,
                'kategori_masalah' => 'Barang Kurang / Salah',
                'judul'            => 'Tambahan catatan kemasan minyak goreng',
                'deskripsi'        => 'Saya lanjut WA juga ya kak, tolong minyak gorengnya dibungkus plastik terpisah agar aman.',
                'prioritas'        => 'normal',
                'status'           => 'terbuka',
                'resolved_at'      => null,
                'created_at'       => date('Y-m-d H:i:s', strtotime('-50 minutes')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-50 minutes')),
            ],
            [
                'nomor_tiket'      => 'KMP-' . date('Ymd') . '-003',
                'member_id'        => $memberIds['budi'],
                'pesanan_id'       => $budiActiveOrder,
                'assigned_to'      => $csId,
                'channel'          => 'portal',
                'pelapor_nama'     => 'Budi Santoso',
                'pelapor_email'    => 'budi@member.local',
                'pelapor_hp'       => '081234560001',
                'pelapor_sosmed'   => null,
                'kategori_masalah' => 'Kualitas Produk',
                'judul'            => 'Kemasan snack agak penyok saat pengiriman sebelumnya',
                'deskripsi'        => 'Pesanan kemarin kerupuk plastiknya sedikit sobek di sudut, mohon ke depan dibungkus lebih rapi.',
                'prioritas'        => 'normal',
                'status'           => 'selesai',
                'resolved_at'      => date('Y-m-d H:i:s', strtotime('-1 day')),
                'created_at'       => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
        ]);

        $c1 = (int) $this->db->table('complaints')->where('nomor_tiket', 'KMP-' . date('Ymd') . '-001')->get()->getRow('id');
        $c2 = (int) $this->db->table('complaints')->where('nomor_tiket', 'KMP-' . date('Ymd') . '-002')->get()->getRow('id');
        $c3 = (int) $this->db->table('complaints')->where('nomor_tiket', 'KMP-' . date('Ymd') . '-003')->get()->getRow('id');

        $this->db->table('complaint_replies')->insertBatch([
            [
                'complaint_id' => $c1,
                'sender_type'  => 'member',
                'sender_id'    => $memberIds['rina'],
                'sender_name'  => 'Rina Kartika',
                'pesan'        => 'Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-3 hours')),
            ],
            [
                'complaint_id' => $c1,
                'sender_type'  => 'staff',
                'sender_id'    => $csId,
                'sender_name'  => 'Sari Customer Care',
                'pesan'        => 'Baik Kak Rina, bukti bayar sudah masuk antrean pengecekan Penjaga Warung dan siap diantar kurir maksimal 1 jam ke depan.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'complaint_id' => $c2,
                'sender_type'  => 'member',
                'sender_id'    => $memberIds['rina'],
                'sender_name'  => 'Rina Kartika',
                'pesan'        => 'Saya lanjut WA juga ya kak, tolong minyak gorengnya dibungkus plastik terpisah agar aman.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-50 minutes')),
            ],
            [
                'complaint_id' => $c3,
                'sender_type'  => 'member',
                'sender_id'    => $memberIds['budi'],
                'sender_name'  => 'Budi Santoso',
                'pesan'        => 'Pesanan kemarin kerupuk plastiknya sedikit sobek di sudut, mohon ke depan dibungkus lebih rapi.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            [
                'complaint_id' => $c3,
                'sender_type'  => 'staff',
                'sender_id'    => $csId,
                'sender_name'  => 'Sari Customer Care',
                'pesan'        => 'Mohon maaf atas ketidaknyamanannya Pak Budi. Sudah kami sampaikan ke tim pengemasan dan kami tambahkan plastik ganda untuk pesanan Bapak berikutnya.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-1 day')),
            ],
        ]);

        // 15. Kotak Masuk Digital (Omnichannel Messages)
        $this->db->table('omnichannel_messages')->insertBatch([
            [
                'member_id'              => $memberIds['agus'],
                'channel'                => 'contact_form',
                'sender_name'            => 'Agus Wijaya',
                'sender_email'           => 'agus@member.local',
                'sender_phone'           => '081234560005',
                'sender_handle'          => null,
                'subject'                => 'Tanya harga grosir minyak goreng',
                'message'                => 'Apakah pembelian minyak goreng 1 dus mendapat harga khusus di Warung Kembar?',
                'status'                 => 'baru',
                'reply_text'             => null,
                'replied_by'             => null,
                'replied_at'             => null,
                'converted_complaint_id' => null,
                'created_at'             => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'updated_at'             => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            [
                'member_id'              => $memberIds['budi'],
                'channel'                => 'live_chat',
                'sender_name'            => 'Budi Santoso',
                'sender_email'           => 'budi@member.local',
                'sender_phone'           => '081234560001',
                'sender_handle'          => null,
                'subject'                => 'Live Chat Website',
                'message'                => 'Siang kak, stok kue basah hari ini masih ada?',
                'status'                 => 'dibalas',
                'reply_text'             => 'Masih ready lengkap Pak Budi, silakan langsung checkout sebelum jam 15.00 ya.',
                'replied_by'             => $csId,
                'replied_at'             => date('Y-m-d H:i:s', strtotime('-45 minutes')),
                'converted_complaint_id' => null,
                'created_at'             => date('Y-m-d H:i:s', strtotime('-55 minutes')),
                'updated_at'             => date('Y-m-d H:i:s', strtotime('-45 minutes')),
            ],
            [
                'member_id'              => $memberIds['rina'],
                'channel'                => 'instagram',
                'sender_name'            => 'Rina Kartika',
                'sender_email'           => 'rina@member.local',
                'sender_phone'           => '081234560002',
                'sender_handle'          => '@rina.kartika',
                'subject'                => 'Konfirmasi waktu antar pesanan sembako',
                'message'                => 'Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?',
                'status'                 => 'tiket_komplain',
                'reply_text'             => null,
                'replied_by'             => null,
                'replied_at'             => null,
                'converted_complaint_id' => $c1,
                'created_at'             => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'updated_at'             => date('Y-m-d H:i:s', strtotime('-3 hours')),
            ],
        ]);

        // 16. Log Aktivitas Awal
        $this->db->table('activity_logs')->insertBatch([
            [
                'actor_type'   => 'staff',
                'actor_id'     => $ownerId,
                'actor_name'   => 'Owner Warung',
                'actor_role'   => 'owner',
                'action'       => 'setup_staff',
                'module'       => 'staff',
                'description'  => 'Menyiapkan akun Admin Warung dan Tim CS / Sales (@cs & @cs_rani).',
                'ip_address'   => '127.0.0.1',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-5 hours')),
            ],
            [
                'actor_type'   => 'staff',
                'actor_id'     => $csId,
                'actor_name'   => 'Sari Customer Care',
                'actor_role'   => 'cs',
                'action'       => 'reply_complaint',
                'module'       => 'komplain',
                'description'  => 'Menanggapi tiket komplain KMP-' . date('Ymd') . '-001 milik Rina Kartika.',
                'ip_address'   => '127.0.0.1',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
        ]);
    }
}
