<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWarungKembarCrmSchema extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        // 1. users (Staff: Owner & Admin / Penjaga Warung)
        if (! $this->db->tableExists('users')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'username'   => ['type' => 'VARCHAR', 'constraint' => 80],
                'email'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                'no_hp'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'role'       => ['type' => 'ENUM', 'constraint' => ['owner', 'admin'], 'default' => 'admin'],
                'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'aktif'      => ['type' => 'ENUM', 'constraint' => ['Y', 'N'], 'default' => 'Y'],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('username');
            $this->forge->createTable('users', true);
        }

        // 2. members (Pelanggan Terdaftar + Poin PBL + Limit Bon)
        if (! $this->db->tableExists('members')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama'       => ['type' => 'VARCHAR', 'constraint' => 120],
                'username'   => ['type' => 'VARCHAR', 'constraint' => 60],
                'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
                'no_hp'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'alamat'     => ['type' => 'TEXT', 'null' => true],
                'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
                'poin'       => ['type' => 'INT', 'default' => 0],
                'limit_bon'  => ['type' => 'INT', 'unsigned' => true, 'default' => 150000],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('username');
            $this->forge->addUniqueKey('email');
            $this->forge->createTable('members', true);
        }

        // 3. produk (Katalog Sembako & Jajanan + Stok Minimum + Tanggal Expired)
        if (! $this->db->tableExists('produk')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'kdproduk'        => ['type' => 'VARCHAR', 'constraint' => 20],
                'nmproduk'        => ['type' => 'VARCHAR', 'constraint' => 120],
                'kategori'        => ['type' => 'VARCHAR', 'constraint' => 60],
                'satuan'          => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => 'pcs'],
                'harga_beli'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'harga'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'stok'            => ['type' => 'INT', 'default' => 0],
                'min_stok'        => ['type' => 'INT', 'default' => 5],
                'tanggal_expired' => ['type' => 'DATE', 'null' => true],
                'deskripsi'       => ['type' => 'TEXT', 'null' => true],
                'gambar'          => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'noimage.jpg'],
                'aktif'           => ['type' => 'ENUM', 'constraint' => ['Y', 'N'], 'default' => 'Y'],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('kdproduk');
            $this->forge->addKey('kategori');
            $this->forge->addKey('tanggal_expired');
            $this->forge->createTable('produk', true);
        }

        // 4. kupon (Voucher / Promo Tersegmentasi RFM + Non-Member)
        if (! $this->db->tableExists('kupon')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'kode'           => ['type' => 'VARCHAR', 'constraint' => 30],
                'judul'          => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => ''],
                'deskripsi'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'jenis'          => ['type' => 'ENUM', 'constraint' => ['persen', 'nominal'], 'default' => 'persen'],
                'nilai'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'maks_diskon'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'min_belanja'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'kuota'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'terpakai'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'target_segment' => ['type' => 'ENUM', 'constraint' => ['all', 'non_member', 'champions', 'loyal', 'potential', 'at_risk', 'lost'], 'default' => 'all'],
                'mulai_tanggal'  => ['type' => 'DATE', 'null' => true],
                'sampai_tanggal' => ['type' => 'DATE', 'null' => true],
                'aktif'          => ['type' => 'ENUM', 'constraint' => ['Y', 'N'], 'default' => 'Y'],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('kode');
            $this->forge->createTable('kupon', true);
        }

        // 5. pesanan (Online + Kasir POS, Transfer/QRIS Statis/COD/Tunai/Bon)
        if (! $this->db->tableExists('pesanan')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'kode_invoice'     => ['type' => 'VARCHAR', 'constraint' => 35],
                'member_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'nama_pelanggan'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'no_hp_pelanggan'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'kupon_id'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'channel'          => ['type' => 'ENUM', 'constraint' => ['online', 'kasir'], 'default' => 'online'],
                'metode_pemenuhan' => ['type' => 'ENUM', 'constraint' => ['pickup', 'antar'], 'default' => 'pickup'],
                'kurir'            => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'ongkir'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'alamat'           => ['type' => 'TEXT', 'null' => true],
                'catatan'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'pembayaran'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'cod'],
                'bank_tujuan'      => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'bukti_bayar'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'status_bayar'     => ['type' => 'ENUM', 'constraint' => ['unpaid', 'paid', 'bon'], 'default' => 'unpaid'],
                'kode_kupon'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'subtotal'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'diskon'           => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'poin_dipakai'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'total'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'poin_didapat'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'status'           => ['type' => 'VARCHAR', 'constraint' => 35, 'default' => 'Menunggu Konfirmasi'],
                'catatan_tracking' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'paid_at'          => ['type' => 'DATETIME', 'null' => true],
                'received_at'      => ['type' => 'DATETIME', 'null' => true],
                'created_at'       => ['type' => 'DATETIME', 'null' => true],
                'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('kode_invoice');
            $this->forge->addKey('member_id');
            $this->forge->addKey('status');
            $this->forge->addKey('created_at');
            $this->forge->createTable('pesanan', true);
        }

        // 6. pesanan_item
        if (! $this->db->tableExists('pesanan_item')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'pesanan_id'    => ['type' => 'INT', 'unsigned' => true],
                'produk_id'     => ['type' => 'INT', 'unsigned' => true],
                'nmproduk'      => ['type' => 'VARCHAR', 'constraint' => 120],
                'harga'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'qty'           => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'subtotal_item' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'catatan_item'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('pesanan_id');
            $this->forge->addKey('produk_id');
            $this->forge->createTable('pesanan_item', true);
        }

        // 7. keranjang_aktif (Monitoring Abandoned Cart)
        if (! $this->db->tableExists('keranjang_aktif')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'member_id'   => ['type' => 'INT', 'unsigned' => true],
                'cart_json'   => ['type' => 'LONGTEXT'],
                'jumlah_item' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'subtotal'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('member_id');
            $this->forge->createTable('keranjang_aktif', true);
        }

        // 8. ulasan_pesanan (Rating Bintang 1-5 + Balasan Staff)
        if (! $this->db->tableExists('ulasan_pesanan')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'pesanan_id'    => ['type' => 'INT', 'unsigned' => true],
                'member_id'     => ['type' => 'INT', 'unsigned' => true],
                'rating'        => ['type' => 'TINYINT', 'constraint' => 1, 'unsigned' => true],
                'ulasan'        => ['type' => 'TEXT', 'null' => true],
                'balasan_admin' => ['type' => 'TEXT', 'null' => true],
                'dibalas_oleh'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'role_pembalas' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'replied_at'    => ['type' => 'DATETIME', 'null' => true],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('pesanan_id');
            $this->forge->addKey('member_id');
            $this->forge->createTable('ulasan_pesanan', true);
        }

        // 9. notifikasi (Real-time Navbar untuk Owner, Admin & Member)
        if (! $this->db->tableExists('notifikasi')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'recipient_role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'admin'],
                'recipient_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'judul'          => ['type' => 'VARCHAR', 'constraint' => 140],
                'pesan'          => ['type' => 'VARCHAR', 'constraint' => 255],
                'link_url'       => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => ''],
                'tipe'           => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'info'],
                'is_read'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['recipient_role', 'recipient_id', 'is_read']);
            $this->forge->createTable('notifikasi', true);
        }

        // 10. target_penjualan (Target Omzet Bulanan Owner)
        if (! $this->db->tableExists('target_penjualan')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'tahun'          => ['type' => 'SMALLINT', 'constraint' => 4, 'unsigned' => true],
                'bulan'          => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true],
                'target_nominal' => ['type' => 'BIGINT', 'unsigned' => true, 'default' => 0],
                'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['tahun', 'bulan']);
            $this->forge->createTable('target_penjualan', true);
        }

        // 11. profil_toko (Semua placeholder belum diisi = 'xyz' & 100% editable oleh Owner)
        if (! $this->db->tableExists('profil_toko')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'nama_toko'       => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'Warung Kembar'],
                'nama_pemilik'    => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'xyz'],
                'nmid'            => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'xyz'],
                'alamat'          => ['type' => 'TEXT', 'null' => true],
                'maps_url'        => ['type' => 'VARCHAR', 'constraint' => 255, 'default' => 'xyz'],
                'jam_buka'        => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'xyz'],
                'no_wa'           => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'xyz'],
                'rekening_json'   => ['type' => 'LONGTEXT', 'null' => true],
                'qris_image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'foto_outlet'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'foto_owner'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'foto_suasana'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'sejarah_singkat' => ['type' => 'TEXT', 'null' => true],
                'visi_misi'       => ['type' => 'TEXT', 'null' => true],
                'rfm_config_json' => ['type' => 'LONGTEXT', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('profil_toko', true);
        }

        // 12. hutang_pelanggan (KHAS WARUNG KEMBAR: Buku Hutang / Bon Pelanggan)
        if (! $this->db->tableExists('hutang_pelanggan')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'kode_bon'       => ['type' => 'VARCHAR', 'constraint' => 35],
                'member_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'pesanan_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'nama_pelanggan' => ['type' => 'VARCHAR', 'constraint' => 120],
                'no_hp'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'rincian_barang' => ['type' => 'TEXT'],
                'total_hutang'   => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'total_dibayar'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'sisa_hutang'    => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'tanggal_hutang' => ['type' => 'DATE'],
                'jatuh_tempo'    => ['type' => 'DATE'],
                'status'         => ['type' => 'ENUM', 'constraint' => ['belum_lunas', 'dicicil', 'lunas'], 'default' => 'belum_lunas'],
                'catatan'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'dicatat_oleh'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('kode_bon');
            $this->forge->addKey('member_id');
            $this->forge->addKey('status');
            $this->forge->addKey('jatuh_tempo');
            $this->forge->createTable('hutang_pelanggan', true);
        }

        // 13. hutang_pembayaran (Riwayat Cicilan & Pelunasan Bon)
        if (! $this->db->tableExists('hutang_pembayaran')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'hutang_id'     => ['type' => 'INT', 'unsigned' => true],
                'nominal'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'metode'        => ['type' => 'ENUM', 'constraint' => ['tunai', 'transfer', 'qris'], 'default' => 'tunai'],
                'tanggal_bayar' => ['type' => 'DATE'],
                'catatan'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'dicatat_oleh'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('hutang_id');
            $this->forge->createTable('hutang_pembayaran', true);
        }

        // 14. kulakan_stok (KHAS WARUNG KEMBAR: Pencatatan Belanja Stok / Kulakan)
        if (! $this->db->tableExists('kulakan_stok')) {
            $this->forge->addField([
                'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'kode_kulakan'         => ['type' => 'VARCHAR', 'constraint' => 35],
                'produk_id'            => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'nama_barang'          => ['type' => 'VARCHAR', 'constraint' => 150],
                'supplier'             => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'xyz'],
                'qty'                  => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
                'satuan'               => ['type' => 'VARCHAR', 'constraint' => 25, 'default' => 'pcs'],
                'harga_satuan'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'total_biaya'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'tanggal_kulakan'      => ['type' => 'DATE'],
                'tanggal_expired_baru' => ['type' => 'DATE', 'null' => true],
                'catatan'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'dicatat_oleh'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'created_at'           => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('kode_kulakan');
            $this->forge->addKey('produk_id');
            $this->forge->addKey('tanggal_kulakan');
            $this->forge->createTable('kulakan_stok', true);
        }

        // 15. arus_kas (KHAS WARUNG KEMBAR: Buku Arus Kas Harian)
        if (! $this->db->tableExists('arus_kas')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'tanggal'        => ['type' => 'DATE'],
                'jenis'          => ['type' => 'ENUM', 'constraint' => ['masuk', 'keluar'], 'default' => 'masuk'],
                'kategori'       => ['type' => 'ENUM', 'constraint' => ['penjualan', 'pelunasan_bon', 'kulakan', 'operasional', 'lainnya'], 'default' => 'penjualan'],
                'referensi_kode' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'keterangan'     => ['type' => 'VARCHAR', 'constraint' => 255],
                'nominal'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
                'dicatat_oleh'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['tanggal', 'jenis']);
            $this->forge->addKey('kategori');
            $this->forge->createTable('arus_kas', true);
        }
    }

    public function down()
    {
        $this->db->resetDataCache();

        foreach ([
            'arus_kas',
            'kulakan_stok',
            'hutang_pembayaran',
            'hutang_pelanggan',
            'profil_toko',
            'target_penjualan',
            'notifikasi',
            'ulasan_pesanan',
            'keranjang_aktif',
            'pesanan_item',
            'pesanan',
            'kupon',
            'produk',
            'members',
            'users',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
