# SnapStore Project Guidelines & Midtrans Integration Notes

This document serves as the project memory for the agent, capturing guidelines and Midtrans integration details for the SnapStore project.

## Project Context
- **Project Name**: SnapStore
- **Tech Stack**: Laravel 10 (PHP 8.1), Blade Templating, Tailwind CSS, MySQL
- **Database Name**: `db_snapstore`
- **Scope**: Digital products only, no shipping/logistics. Laravel Breeze for authentication. ngrok for local tunneling.

## Midtrans Integration Guide Memory

### 1. Backend: Acquiring Snap Token
- Use `midtrans/midtrans-php` SDK.
- Config Setup:
  ```php
  \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
  \Midtrans\Config::$isProduction = false;
  \Midtrans\Config::$isSanitized = true;
  \Midtrans\Config::$is3ds = true;
  ```
- Map the order `total` to `gross_amount`.
- Send detailed payload (`item_details` and `customer_details`) to enrich transaction logs. The sum of `price * quantity` in `item_details` must exactly match `gross_amount`.

### 2. Frontend: Displaying Snap Pop-up
- Load sandbox script: `https://app.sandbox.midtrans.com/snap/snap.js` with `data-client-key`.
- Execute Pop Up Mode:
  ```javascript
  window.snap.pay(snapToken, {
    onSuccess: function(result) {
      window.location.href = '/payment/success?order_id=' + result.order_id;
    },
    onPending: function(result) {
      window.location.href = '/payment/pending?order_id=' + result.order_id;
    },
    onError: function(result) {
      window.location.href = '/payment/failed?order_id=' + result.order_id;
    },
    onClose: function() {
      alert('You closed the payment popup.');
    }
  });
  ```

### 3. Webhook / Notification Handler
- Midtrans sends POST notification to our ngrok URL: `https://<ngrok-url>/midtrans/notification`.
- Verify the signature key to validate the payload is from Midtrans.
- Update the order status in the `orders` table according to `transaction_status` (`settlement`, `pending`, `deny`, `cancel`, `expire`).
- Log webhook events in `storage/logs/laravel.log`.

## Completed Features & UI Upgrades (Fitur Selesai & Peningkatan UI)

### 1. Pembagian Fitur Aktivasi (Chat Admin) & Komplain (Sisi User)
*   **Chat Aktivasi (Chat Admin)**:
    *   Terikat pada halaman **"Pesanan Saya"**. Untuk pesanan yang berstatus sukses (`settlement` / `capture`), aksi tombol diganti dari "Ajukan Komplain" menjadi **"Chat Admin untuk Aktivasi"** / **"Chat Admin"**.
    *   Jika diklik, ia akan otomatis membuat record obrolan baru di database (menggunakan tabel `complaints` dengan `reason = 'Aktivasi Produk'`) dan mengarahkan langsung ke halaman chat.
    *   **Auto-Redirect Pasca Bayar**: Setelah pembayaran sukses di Midtrans, user diarahkan ke halaman sukses yang memiliki **countdown 15 detik** secara otomatis menuju Chat Admin, lengkap dengan tombol navigasi manual ("Buka Chat Admin" & "Kembali ke Beranda").
*   **Halaman Komplain Terpisah**:
    *   Ditambahkan baris menu baru **"Komplain"** di sidebar profil pengguna (`/user/complaints`).
    *   Menampilkan daftar keluhan (selain alasan `'Aktivasi Produk'`) menggunakan desain berbasis kartu (*card layout*) yang konsisten dengan halaman pesanan.
    *   Form pengajuan komplain dipindahkan ke halaman ini dalam bentuk modal. Membatasi pengajuan hanya untuk pesanan sukses yang belum pernah dikomplain.
*   **Tampilan Dinamis Sesuai Alasan**:
    *   File `resources/views/user/complaint_chat.blade.php` mendeteksi alasan chat secara dinamis: jika `'Aktivasi Produk'`, judul dan info otomatis disesuaikan menjadi **"Chat Admin"** / **"Info Aktivasi"**, jika selain itu menjadi **"Chat Komplain"** / **"Info Komplain"**.

### 2. Widget Referensi Produk (Shopee-Style) di Halaman Chat
*   Di bagian atas obrolan chat admin maupun chat komplain, ditambahkan widget referensi produk mirip aplikasi Shopee.
*   Widget ini memuat: **Gambar Produk**, **Nama Produk**, **Nama Varian**, **ID Produk**, **Kuantitas (Qty)**, dan **Total Harga**.
*   Dibingkai menggunakan warna mint transparan (`bg-emerald-50/30` dan border `border-emerald-100/70`) yang tampak sangat premium.

### 3. Tokopedia-Style Banner Carousel, Highlight, & Pagination
*   **Banner Carousel**: Di bagian atas halaman katalog utama, ditambahkan slider banner promo berganti otomatis tiap 5 detik dengan gradasi warna premium (emerald, teal, blue) menggunakan ilustrasi produk lokal.
*   **Flash Sale Widget**: Berada di sisi kanan slider, memuat produk unggulan dengan harga coret (diskon 15%), progress bar stok, lencana Flash Sale statis (tanpa animasi kedip merah), serta **Countdown Timer** aktif ke tengah malam.
*   **Pagination 20 Produk**: Membatasi render produk maksimal 20 item per halaman (`paginate(20)->withQueryString()`) agar beban loading ngrok ringan.
*   **Desain Pagination Custom**: Membuat template pagination khusus di `partials/pagination.blade.php` dengan gaya transparan (*glassmorphism*) transparan dan aksen hijau emerald untuk status aktif/hover.

---

## Next Features Plan: Implementasi Panel Admin (Fase Akhir)

Pengembangan panel admin harus dibangun berdasarkan pemisahan fitur yang sudah dilakukan di sisi pengguna hari ini:

### 1. Struktur Menu Chat & Komplain Sisi Admin
*   **Tab Pemisah Obrolan**: Di panel admin, buat menu navigasi chat yang memisahkan:
    *   **Tab Permintaan Aktivasi**: Memfilter chat di mana `reason = 'Aktivasi Produk'`. Admin fokus merespon cepat untuk pengiriman file/key aktivasi produk digital.
    *   **Tab Komplain Pelanggan**: Memfilter chat dengan alasan keluhan lainnya.
*   **Shopee-style Widget**: Tampilkan pula widget info produk terkait yang sama di atas obrolan admin agar admin tidak perlu membuka tab order secara terpisah.

### 2. Fitur Pendukung Respon Admin
*   **Pesan Cepat (Quick Replies)**: Sediakan tombol pintas untuk mempermudah admin membalas pesan berulang (seperti template pengiriman lisensi, tata cara instalasi, dll.).
*   **Sidebar Info Pesanan**: Di sisi kanan layar chat admin, tampilkan ringkasan detail pesanan (Order ID, Status pembayaran Midtrans, Waktu transaksi, Email pembeli, dll.) beserta tombol aksi cepat:
    *   **Tombol "Selesaikan (Resolve)"**: Mengubah status komplain/chat menjadi `resolved`.
    *   **Tombol "Tolak (Reject)"**: Mengubah status menjadi `rejected`.

### 3. Manajemen Katalog & Rekap Transaksi
*   Manajemen katalog untuk menambah/mengedit produk digital beserta varian harganya.
*   Grafik/rekapitulasi transaksi masuk untuk memantau performa penjualan produk digital.
