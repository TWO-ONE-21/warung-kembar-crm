# Warung Kembar — Aplikasi Web CRM & Buku Bon UMKM (CodeIgniter 4 + MySQL)

Aplikasi **Customer Relationship Management (CRM)**, **E-Commerce**, **Kasir POS**, dan **Manajemen Buku Hutang (Bon) & Arus Kas** untuk UMKM **Warung Kembar** (Mahasiswa: **Juan Andrean Laoli** — NIM `24220427`).

Dibangun dengan **CodeIgniter 4**, **MySQL/MariaDB**, **Tailwind CSS + Alpine.js + Bootstrap Icons** (tema **Forest Dark Green `#051C12` + Neon Lime `#B4F105`** dengan **Dark/Light Mode** penuh), serta **Chart.js**.

---

## 1. Fitur Utama (3 Pilar CRM + Standar Framework CI4 + Khas Warung Kembar)

### A. CRM Operasional
- **Storefront E-Commerce Tanpa Wajib Login di Awal**: Pengunjung bebas melihat katalog, detail produk, promo, ulasan, dan dokumentasi UMKM terlebih dahulu sebelum login/daftar saat checkout.
- **Filter Kategori Khas Warung Kembar**: `Sembako`, `Jajanan Pasar & Kue Basah`, `Jajanan Anak & Renceng`, `Snack Kiloan & Kemasan`, `Minuman`, dan `Frozen Food & Siap Santap`.
- **Keranjang AJAX Persisten**: Tersimpan otomatis di tabel `keranjang_aktif` dan dipulihkan saat member login kembali.
- **Checkout & Pembayaran Lengkap**:
  - Pemenuhan: **Ambil di Warung (Pickup)** & **Antar Kurir Lokal**.
  - Pembayaran: **Transfer Bank** (pilih rekening bank, salin no. rekening & nominal, unggah bukti bayar), **QRIS Statis** (tampil QRIS warung + unggah bukti bayar), **COD**, dan **Bon / Paylater Member** (pengecekan sisa limit bon otomatis).
- **Alur Verifikasi & Tracking Real-Time**: Klik nama pelanggan di tabel transaksi Admin/Owner untuk membuka **Lightbox Bukti Pembayaran**, verifikasi Lunas, update status (`Menunggu` -> `Diproses` -> `Siap Diambil` / `Dikirim`) -> tombol **"Pesanan Diterima"** oleh pelanggan otomatis menambah poin dan memperbarui segmen RFM.
- **Kasir Penjualan Langsung (POS)** (`+`/`-`) untuk Member & Non-Member, mendukung Tunai, Transfer, QRIS, maupun **Bon / Hutang** (otomatis masuk Buku Hutang dengan tanggal jatuh tempo) + cetak struk (`WKB-YYYYMMDD-XXX`).
- **CRUD Produk + Upload Foto Web + Kontrol Stok & Tanggal Kedaluwarsa (*Expired Date*)**: Peringatan otomatis di Dashboard Admin & Owner untuk stok menipis (`stok <= min_stok`) dan produk segera/sudah kedaluwarsa.

### B. CRM Analitikal (RFM + Gamifikasi PBL)
- **Segmentasi RFM Otomatis** (`Champions`, `Loyal Customers`, `Potential Loyalist`, `At Risk`, `Lost / Hibernating`) yang dihitung dinamis dari transaksi berstatus `Selesai` + konfigurasi ambang RFM yang dapat diubah Owner.
- **Gamifikasi PBL (Points, Badges, Leaderboard)**:
  - **Points**: otomatis bertambah saat pesanan selesai (`1 poin / Rp 10.000`).
  - **Badges / Tier**: `Bronze` -> `Silver` -> `Gold` -> `Platinum`.
  - **Leaderboard Pelanggan Loyal** di Dashboard Owner & halaman Analitik RFM.
- **Dashboard Analitik Owner (12 KPI + 3 Grafik Chart.js)**: Tren Omzet Aktual vs Target 6 Bulan, Distribusi Segmen RFM, Penjualan per Kategori, total piutang bon tertahan, dan estimasi laba bersih kas.
- **Backup Database `.sql`** sekali klik di menu **Profil Warung & DB**.

### C. CRM Kolaboratif
- **Voucher / Kupon Tersegmentasi RFM & Non-Member** (`All`, `Non-Member`, `Champions`, `Loyal`, `Potential`, `At Risk`, `Lost`) dengan validasi AJAX real-time.
- **Monitoring Keranjang Aktif (*Abandoned Cart*)** secara live lengkap dengan tombol **Follow-Up WhatsApp**.
- **Rating Bintang 1–5 & Ulasan Pelanggan** (halaman publik `/ulasan`) + **Balasan Admin/Owner** dengan notifikasi otomatis ke pelanggan.
- **Notifikasi Real-Time Polling** di navbar untuk semua role (pesanan baru, bukti bayar masuk, update status pesanan, member baru mendaftar, balasan ulasan, pengingat bon jatuh tempo).
- **Halaman Dokumentasi UMKM** (`/dokumentasi`) yang menampilkan profil warung, lokasi, jam buka, sejarah, visi-misi, dan galeri dokumentasi.

### D. Fitur Khas Khusus Warung Kembar
1. **Buku Hutang / Bon Pelanggan (*Paylater Warung*)**: Pencatatan bon manual maupun otomatis dari Kasir POS / Checkout, dukungan **pembayaran cicilan & pelunasan penuh**, filter **Lewat Jatuh Tempo (Overdue)** & **Jatuh Tempo <= 3 Hari**, tombol **Ingatkan via WhatsApp**, serta halaman **Buku Bon Saya** (`/member/hutang`) di Portal Member.
2. **Belanja Stok (*Kulakan*) & Arus Kas Harian**: Pencatatan kulakan yang otomatis menambah stok & tanggal expired baru sekaligus tercatat sebagai pengeluaran kas; buku kas harian yang menggabungkan penjualan, cicilan/pelunasan bon, kulakan, dan biaya operasional.
3. **Laporan Penjualan & Rekap Keuangan Bulanan (Cetak)**: Menampilkan omzet penjualan, kas masuk, pengeluaran kulakan/operasional, uang tertahan di bon, dan estimasi laba bersih kas.

---

## 2. Akun Demo & Voucher Siap Pakai

### Login Staff (Owner & Admin) — `/login`
| Peran | Username | Password |
| :--- | :--- | :--- |
| **Owner** | `owner` | `owner123` |
| **Admin / Penjaga Warung** | `admin` | `admin123` |

### Login Member — `/member/login`
Semua akun member demo menggunakan password **`member123`**:
| Nama | Username | Segmen RFM Awal | Keterangan Demo |
| :--- | :--- | :--- | :--- |
| Budi Santoso | `budi` | Champions | Punya 1 pesanan `Dikirim` siap klik **Pesanan Diterima** + 1 bon dicicil |
| Rina Kartika | `rina` | Loyal Customers | Punya 1 pesanan berbukti transfer siap verifikasi di Admin |
| Doni Pratama | `doni` | Potential Loyalist | Punya keranjang aktif tampil di Monitoring *Abandoned Cart* |
| Siti Rahma | `siti` | At Risk | Punya 1 bon berstatus **Lewat Jatuh Tempo (Overdue)** |
| Agus Wijaya | `agus` | Lost / Hibernating | Segmen *Lost* |

### Voucher Demo
| Kode Voucher | Target Segmen | Min. Belanja |
| :--- | :--- | :--- |
| `KEMBAR10` | Semua Pelanggan | Rp 30.000 |
| `NONMEMBER2K` | Khusus Non-Member (Kasir POS) | Rp 15.000 |
| `CHAMP15` | Khusus Champions | Rp 50.000 |
| `LOYAL12` | Khusus Loyal Customers | Rp 40.000 |
| `POTEN5K` | Khusus Potential Loyalist | Rp 25.000 |
| `WINBACK10K` | Khusus At Risk | Rp 30.000 |

---

## 3. Cara Mengedit Placeholder `"xyz"` oleh Client (Tanpa Sentuh Kode)

Seluruh data profil Warung Kembar yang belum diisi client diberi nilai awal **`"xyz"`** (`nama_pemilik`, `no_wa`, `jam_buka`, `alamat`, `maps_url`, `nmid`, `sejarah_singkat`, `visi_misi`, serta nomor & atas nama rekening bank) beserta gambar placeholder QRIS & 3 foto dokumentasi. Untuk melengkapinya:
1. Login sebagai **Owner** (`/login` -> `owner` / `owner123`).
2. Buka menu **Profil Warung & DB** (`/owner/profil`).
3. Isi data asli pemilik, alamat, link Google Maps, jam buka, WhatsApp, rekening bank, unggah gambar **QRIS Statis** asli, dan unggah **Foto Outlet / Owner / Suasana Warung**, lalu klik **Simpan Profil & Aset Warung**.
4. Perubahan langsung tampil di halaman publik `/dokumentasi` dan `/checkout`.

---

## 4. Cara Instalasi Lokal (Laragon / XAMPP)

### Prasyarat
- PHP **>= 8.2** dengan ekstensi `intl`, `mbstring`, `mysqli`, `json`, `fileinfo`.
- MySQL / MariaDB.

### Langkah-Langkah
1. Letakkan folder `silimade-juan` ke `C:\laragon\www\silimade-juan` atau `C:\xampp\htdocs\silimade-juan`.
2. Buat database MySQL baru bernama **`db_warung_kembar_crm`**.
3. Pilih salah satu cara mengisi database:
   - **Cara A (Impor SQL via phpMyAdmin/HeidiSQL):** Impor file `database/warung_kembar_crm.sql` ke `db_warung_kembar_crm`.
   - **Cara B (CLI Spark Migration + Seeder):**
     ```bash
     cd silimade-juan
     php spark migrate --all
     php spark app:seed-awal
     ```
4. Pastikan file `.env` sudah sesuai:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = db_warung_kembar_crm
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
5. Jalankan `php spark serve --port=8080` lalu buka `http://localhost:8080/` (atau akses via Virtual Host Laragon / XAMPP Apache).

---

## 5. Panduan Deploy ke Hosting Gratis (DOM Cloud / cPanel)

### DOM Cloud (Deploy Otomatis dari GitHub)
1. Login ke [my.domcloud.co](https://my.domcloud.co/) -> klik **Create Website** -> pilih **Deploy from GitHub** / **Deploy Script**.
2. Isi repository: `https://github.com/TWO-ONE-21/warung-kembar-crm` (branch `main`), lalu pakai resep YAML berikut:

```yaml
source: https://github.com/TWO-ONE-21/warung-kembar-crm
features:
  - php latest
  - mysql
nginx:
  root: public_html/public
  fastcgi: 'on'
  locations:
    - match: /
      try_files: '$uri $uri/ /index.php$is_args$args'
    - match: '~ \.[^\/]+(?<!\.php)$'
      try_files: '$uri =404'
commands:
  - . deploy-domcloud.sh
```
*(Script `deploy-domcloud.sh` otomatis mengatur `.env` produksi dari kredensial MySQL DOM Cloud, izin `writable/` & `public/uploads/`, menjalankan `php spark migrate --all`, dan mengisi data awal secara idempoten dengan `php spark app:seed-awal`.)*

### InfinityFree (`infinityfree.com`)
1. Download / export ZIP repo (`https://github.com/TWO-ONE-21/warung-kembar-crm`) atau upload isi folder proyek langsung ke **`htdocs/`** via FileZilla / FTP (pastikan file `.htaccess`, `.env`, `app/`, `public/`, `system/`, `writable/` berada di dalam `htdocs/`).
2. Di InfinityFree Control Panel -> **MySQL Databases**, buat database baru dan catat **MySQL Hostname** (`sqlXXX.infinityfree.com`), **Database Name**, **Username**, dan **Password**.
3. Buka **phpMyAdmin** di database tersebut -> tab **Import** -> pilih `database/warung_kembar_crm.sql` -> **Go**.
4. Buat/edit file **`htdocs/.env`** berisi:
   ```ini
   CI_ENVIRONMENT = production
   app.baseURL = 'https://subdomain-anda.infinityfreeapp.com/'

   database.default.hostname = sqlXXX.infinityfree.com
   database.default.database = if0_xxxxxxx_warkem
   database.default.username = if0_xxxxxxx
   database.default.password = PASSWORD_MYSQL_ANDA
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
5. Buka `https://subdomain-anda.infinityfreeapp.com/`. *(Catatan: `system/Config/DotEnv.php` sudah aman terhadap pembatasan `putenv()` pada InfinityFree).*

---

## 6. Panduan Alur Presentasi (Mata Kuliah CRM & Pemrograman Framework CI4)

1. **Storefront & Kebutuhan Khas Warung Kembar**: Tunjukkan katalog sembako & jajanan dengan tema **Forest Dark Green + Lime** dan **Dark/Light Mode**, filter 6 kategori, serta halaman **Dokumentasi UMKM** (`/dokumentasi`).
2. **CRM Operasional & Framework CI4 (Pak Nasrun)**:
   - Tambah produk ke keranjang AJAX (tanpa reload) -> cek **Monitoring Keranjang Aktif** di Admin.
   - Uji **segment guard** voucher saat checkout -> buat pesanan Transfer Bank / QRIS Statis + unggah bukti.
   - Di panel Admin (`/admin/transaksi`), **klik nama pelanggan** untuk langsung memunculkan **Lightbox Bukti Pembayaran** -> verifikasi Lunas -> ubah status ke `Dikirim`.
   - Di akun Member (`/pesanan`), klik **"Pesanan Diterima"** -> poin bertambah & segmen RFM ter-update otomatis -> beri **Rating Bintang 5** -> Admin balas ulasan (notifikasi masuk ke Member).
3. **Fitur Pembeda Warung Kembar (Kasir POS, Buku Bon, Kulakan, Arus Kas & Expired Alert)**:
   - Di **Kasir POS** (`/admin/kasir`), proses transaksi tunai (`NONMEMBER2K`) maupun transaksi **Bon / Hutang**.
   - Buka **Buku Hutang (Bon)** (`/admin/hutang`) -> tunjukkan filter **Lewat Jatuh Tempo (Overdue)**, tombol pengingat WA, lalu input **cicilan/pelunasan** yang otomatis masuk ke **Arus Kas Harian** (`/admin/arus-kas`) dan tampil di **Buku Bon Saya** milik member (`/member/hutang`).
   - Tunjukkan **Kulakan Stok** (`/admin/kulakan`) & **Alert Produk Expired / Stok Menipis** di Dashboard.
4. **CRM Analitikal (Bu Dewi Maharani)**:
   - Login sebagai **Owner** (`/login` -> `owner` / `owner123`) -> tunjukkan **12 KPI**, **3 Grafik Chart.js**, **Matriks RFM + Leaderboard PBL** (`/owner/rfm`), **Laporan Penjualan & Rekap Keuangan Bulanan + Cetak** (`/owner/laporan`), **Edit Profil `"xyz"`** (`/owner/profil`), dan **Backup Database `.sql`**.
