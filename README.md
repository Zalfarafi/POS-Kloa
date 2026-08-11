Penjelasan 3 Skenario Test Otomatis (C3)

Pada project ini, saya menyertakan 3 skenario *automated feature test* (dapat dilihat pada file `tests/Feature/PosTest.php`). Saya memilih ketiga skenario ini karena merepresentasikan bagian paling krusial dan rawan *bug* secara logika bisnis pada aplikasi kasir bengkel:

1. Test Rendering Halaman Kasir (`test_pos_page_renders_successfully`)
   Alasan : Halaman utama POS adalah titik awal interaksi kasir yang harus merangkap dan meload data dari 3 tabel master berbeda secara simultan (Mechanics, Services, dan SpareParts). Test ini memastikan halaman dapat dirender dengan sukses (HTTP status 200) tanpa mengalami crash relasi database.

2. Test Status Pembayaran Parsial / DP (`test_checkout_partial_payment_status`)
   Alasan : Logika pencatatan uang muka (DP) sangat rawan salah hitung atau salah status jika dilakukan manual. Skenario ini menguji sistem secara otomatis: jika total uang yang dibayarkan kurang dari tagihan akhir (`totalBayar < grandTotal`), maka sistem wajib mengunci status transaksi menjadi `partial`, bukan `paid` atau `unpaid`.

3. Test Kalkulasi Diskon & Status Lunas (`test_checkout_paid_payment_status_with_discount`)
   Alasan : Diskon di level transaksi sering menjadi celah kesalahan validasi pembayaran. Skenario ini memastikan bahwa validasi status `paid` dihitung berdasarkan `grand_total` setelah dipotong diskon, bukan dari nilai `subtotal` awal, sehingga integritas data keuangan tetap terjaga.

# Kloa POS - Technical Test

Aplikasi kasir untuk Bengkel Jaya Motor, dibuat dengan Laravel dan SQLite sesuai dengan spesifikasi teknis Kloa POS.

Cara Menjalankan Project dari Nol

1. Buka terminal dan arahkan ke dalam folder project ini.
2. Pastikan memiliki PHP dan Composer terinstal, jalankan perintah:
   `composer install`
3. Salin file environment:
   `cp .env.example .env`
4. Buka file `.env`, pastikan koneksi database diubah menjadi SQLite:
   `DB_CONNECTION=sqlite`
5. Generate application key:
   `php artisan key:generate`
6. Buat struktur tabel dan masukkan data awal (Seed) secara otomatis:
   `php artisan migrate --seed`
7. Jalankan server lokal:
   `php artisan serve`
8. Buka di browser: `http://127.0.0.1:8000`

