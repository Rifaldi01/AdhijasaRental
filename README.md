# AdhijasaRental

Aplikasi manajemen rental dan inventaris berbasis Laravel 13.

## Teknologi

- PHP 8.3+
- Laravel 13
- Laravel UI (Blade authentication)
- Spatie Laravel Permission
- Vite, Sass, Bootstrap 5

## Role aplikasi

- `superAdmin`
- `manager`
- `admin` (Admin/Kasir)
- `gudang`

Route role dipisahkan di `routes/superadmin.php`, `routes/manager.php`, `routes/admin.php`, dan `routes/gudang.php`. Dashboard utama tersedia di `/dashboard`.

## Domain data rental

Migration inti menambahkan tabel baru dengan prefix `rental_` agar tidak bentrok dengan tabel lama atau tabel bawaan aplikasi:

| Tabel | Fungsi |
| --- | --- |
| `rental_categories` | Kategori accessories dan item |
| `rental_divisions` | Master divisi/lokasi |
| `rental_accessories` | Katalog perlengkapan dengan stok kuantitas |
| `rental_accessory_stocks` | Jumlah dan reservasi accessories per divisi |
| `rental_items` | Aset satuan dengan nomor seri unik |
| `rental_stock_movements` | Audit perubahan stok accessories |
| `rental_transfers` | Header proses transfer antar divisi |
| `rental_transfer_details` | Detail accessories atau item berserial dalam transfer |

### Aturan identitas dan stok

- Accessories menggunakan stok kuantitas. Stok per divisi disimpan terpisah dari katalog.
- Item menggunakan identitas nomor seri unik. Satu nomor seri mewakili satu unit aset.
- Perubahan stok harus dicatat di tabel movement; jangan mengubah angka stok tanpa jejak audit.
- Transfer mengikuti tahapan `pending`, `approved`, `shipped`, `received`, atau `rejected`.
- Stok sumber dikurangi saat pengiriman dikonfirmasi dan stok tujuan ditambah saat penerimaan dikonfirmasi. Reservasi digunakan untuk mencegah permintaan ganda.

## Integrasi PenjualanApp

Tabel integrasi awal disiapkan untuk komunikasi API dua arah tanpa menggabungkan database kedua aplikasi:

- `integration_partners`: sistem eksternal yang terhubung.
- `integration_mappings`: pemetaan ID lokal dan ID eksternal.
- `integration_requests` dan `integration_request_details`: permintaan sinkronisasi/transfer.
- `integration_outbox`: antrian event untuk retry dan pengiriman idempoten.
- `integration_logs`: catatan request, response, dan error.

Identitas lintas sistem tidak boleh mengandalkan primary key lokal. Gunakan kode item, nomor seri, UUID, dan mapping partner.

## Menjalankan project

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu periksa status migration:

```bash
php artisan migrate:status
php artisan db:show
```

Jalankan migration setelah backup database:

```bash
php artisan migrate
```

Install frontend:

```bash
npm install
npm run build
```

Jalankan aplikasi lokal:

```bash
php artisan serve
```

## Perlindungan data

- Migration domain baru hanya membuat tabel baru dan tidak mengubah tabel lama.
- Semua pembuatan tabel memakai pemeriksaan `Schema::hasTable()` untuk menghindari pembuatan ulang tabel yang sudah ada.
- Migration inti sengaja tidak menghapus tabel ketika rollback (`down()` tidak melakukan drop) agar data operasional tidak terhapus secara tidak sengaja.
- Jangan menjalankan `php artisan migrate:fresh`, `migrate:reset`, atau `db:wipe` pada database yang berisi data.
- Tetap lakukan backup sebelum menjalankan migration di server atau database produksi.

## Status implementasi

Modul Customer, Rental, Accessories, Item berserial, Kategori, Divisi, Transfer antar divisi, Pembayaran/utang rental, Kendala, Maintenance item/accessories, Service, Bank, riwayat pergerakan stok, notifikasi, serta penandaan rental terlambat telah ditambahkan pada branch pengembangan. Integrasi API dua arah dengan PenjualanApp menggunakan bearer token dan retryable outbox juga telah disiapkan. Pengujian runtime Laravel dan validasi migrasi terhadap database lokal masih wajib dilakukan sebelum branch digabungkan ke main.


## Integrasi dua arah dengan PenjualanApp

Tambahkan konfigurasi berikut pada `.env` AdhijasaRental:

```dotenv
ADHIJASA_INTEGRATION_TOKEN=<token-rahasia-yang-sama-di-kedua-aplikasi>
PENJUALAN_APP_API_URL=https://alamat-penjualan-app
```

Gunakan URL root aplikasi, tanpa suffix `/api`. Kode divisi tujuan harus sesuai dengan kode divisi di aplikasi penerima.

API:
- `GET /api/integration/v1/catalog`
- `POST /api/integration/v1/transfers`
- `GET /api/integration/v1/transfers/{uuid}`
- `PATCH /api/integration/v1/transfers/{uuid}/status`

Semua endpoint integrasi memakai header `Authorization: Bearer <token>`. Event keluar disimpan di `integration_outbox` dan dikirim ulang otomatis jika partner belum dapat dihubungi.

Jalankan scheduler Laravel agar outbox dan penandaan rental terlambat berjalan:

```bash
php artisan schedule:work
```

Pada server, daftarkan Laravel Scheduler melalui cron sesuai dokumentasi Laravel.


## Validasi otomatis

GitHub Actions menjalankan instalasi dependency, pemeriksaan route Laravel, migrasi database MySQL, pemeriksaan route Laravel, kompilasi Blade, build asset frontend, dan PHP syntax lint pada setiap push ke branch.


Fitur tambahan pada branch ini mencakup cicilan service, laporan operasional dengan ekspor CSV, serta penyesuaian agregat stok untuk transfer lokal dan lintas sistem, serta perbaikan pemeriksaan import pada CI, notifikasi otomatis untuk rental terlambat, dan callback integrasi idempoten.


Fitur tambahan: peminjaman internal antar divisi kini memiliki alur permintaan, persetujuan, pengiriman, dan pengembalian; item berserial serta stok accessories berpindah dengan audit movement tanpa menggandakan stok total.


Dashboard juga menampilkan permintaan peminjaman divisi yang masih menunggu persetujuan.

Surat jalan peminjaman divisi dapat dicetak dari halaman detail, dan pemohon menerima notifikasi ketika permintaan disetujui, dikirim, ditolak, atau dikembalikan.

CI juga memasang ekstensi PDO SQLite untuk test suite dan PDO MySQL untuk migrasi database.
