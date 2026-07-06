# Product Requirements Document (PRD) — FINAL v2.0
## Mini Online Shop dengan Integrasi Payment Gateway (Midtrans)

**Mata Kuliah:** Integrasi dan Migrasi Sistem
**Jenis Tugas:** UAS Kelompok (terdaftar 3 orang, eksekusi teknis solo — lihat Bagian 9)
**Deadline Pengumpulan:** 18 Juli 2026
**Tanggal Dokumen:** 4 Juli 2026
**Status:** FINAL — baseline terkunci. Perubahan hanya jika ada blocker teknis nyata, bukan preferensi yang berubah-ubah.

---

## 1. Ringkasan & Latar Belakang

Aplikasi Mini Online Shop berbasis web: registrasi/login, katalog produk digital, keranjang, checkout terintegrasi **Midtrans Snap API (sandbox)**, dan riwayat transaksi. Admin mengelola produk secara penuh (CRUD).

**Kategori produk:** Produk digital (voucher top-up game/pulsa data, e-book, template digital pendek) — tanpa logistik fisik, sesuai keputusan yang sudah dikunci.

## 2. Tujuan

1. Memenuhi seluruh fitur wajib (Autentikasi, Produk, Keranjang, Checkout, Riwayat).
2. Integrasi Midtrans Snap end-to-end: buat transaksi → pembayaran → notifikasi webhook → update status otomatis.
3. Aplikasi bisa didemokan secara live/online dan dokumentasinya langsung terpakai untuk Bab II & III laporan.

## 3. Ruang Lingkup

**In-scope:** Autentikasi, CRUD produk (admin), katalog & detail produk, keranjang persisten per user, checkout + Midtrans Snap, riwayat & detail transaksi, halaman status pembayaran.

**Out-of-scope (tegas, jangan ditambah tanpa alasan kuat):** pengiriman fisik/ongkir, refund otomatis, multi-currency, mode produksi Midtrans, deployment ke hosting eksternal, fitur non-wajib (wishlist, rating, kupon diskon, notifikasi email) kecuali seluruh fitur wajib sudah selesai dan diuji DAN masih tersisa waktu di buffer (Hari 13-14).

## 4. Peran Pengguna

| Peran | Hak Akses |
|---|---|
| Guest | Lihat katalog & detail produk, wajib login untuk checkout |
| Customer | Registrasi, login, kelola keranjang, checkout, lihat riwayat transaksi |
| Admin | Semua hak customer + CRUD produk |

## 5. Kebutuhan Fungsional

### A. Autentikasi
- A1. Registrasi (nama, email, password) — Laravel Breeze.
- A2. Login email & password.
- A3. Logout, invalidasi sesi.
- A4. Validasi email unik, password minimal 8 karakter.

### B. Produk
- B1. Daftar produk (nama, harga, stok, gambar) untuk customer.
- B2. Detail satu produk.
- B3. CRUD penuh oleh admin.
- B4. Validasi stok: stok 0 tidak bisa ditambahkan ke keranjang.

### C. Keranjang
- C1. Tambah produk ke keranjang (persisten di database, per user — lihat tabel `cart_items`).
- C2. Ubah qty.
- C3. Hapus item.
- C4. Subtotal per item + total keseluruhan real-time.

### D. Checkout & Pembayaran (Midtrans)
- D1. Buat `Order` (status awal `pending`) + `order_details` dari isi keranjang.
- D2. Backend memanggil Snap API (`Snap::getSnapToken`) dengan `transaction_details` dan `item_details`.
- D3. Frontend tampilkan Snap pop-up menggunakan `snap_token`.
- D4. Endpoint Notification URL menerima webhook Midtrans (`settlement`, `pending`, `deny`, `cancel`, `expire`).
- D5. Status `Order` diperbarui otomatis dari notifikasi (verifikasi signature key wajib).
- D6. Redirect ke halaman status pembayaran setelah transaksi selesai.

### E. Riwayat Transaksi
- E1. Daftar seluruh transaksi customer (tanggal, total, status).
- E2. Detail satu transaksi (item, qty, harga, status, tipe pembayaran).

## 6. Struktur Data (ERD)

```
users
- id (PK)
- name
- email (unique)
- password (hashed)
- role (enum: customer, admin)
- timestamps

products
- id (PK)
- name
- description
- price (integer, rupiah)
- stock (integer)
- image (path/url)
- timestamps

orders
- id (PK)
- user_id (FK -> users.id)
- total (integer)
- status (enum: pending, settlement, deny, cancel, expire)
- payment_type (string, nullable)
- midtrans_order_id (string, unique)
- paid_at (timestamp, nullable)
- created_at, updated_at

order_details
- id (PK)
- order_id (FK -> orders.id)
- product_id (FK -> products.id)
- qty (integer)
- price (integer — harga saat transaksi)

cart_items
- id (PK)
- user_id (FK -> users.id)
- product_id (FK -> products.id)
- qty (integer)
- timestamps
```

**Alasan penyesuaian dari skema contoh brief (tulis di Bab II):**
1. `role` di `users` — dibutuhkan untuk pembeda admin/customer, tidak ada di contoh.
2. `midtrans_order_id` + `paid_at` di `orders` — dibutuhkan mencocokkan webhook ke record yang benar dan mencatat waktu settlement.
3. Tabel `cart_items` (baru) — brief tidak menyebutkannya, tapi fitur Keranjang wajib persisten per user, bukan session-only.

## 7. Arsitektur & Tech Stack (terkunci)

| Komponen | Pilihan |
|---|---|
| Backend | Laravel 10, PHP 8.1 (sudah terpasang) |
| Templating | Blade |
| Auth | Laravel Breeze |
| Database | MySQL |
| Payment Gateway | Midtrans Snap API — **sandbox only** |
| SDK | `midtrans/midtrans-php` (resmi) |
| Dev & demo tunnel | ngrok — dipakai untuk development DAN sesi demo, tidak ada deployment ke hosting eksternal |

## 8. Alur Integrasi Midtrans

1. Checkout → buat `Order` + `order_details`, status `pending`.
2. Backend panggil Snap API → dapat `snap_token` + `redirect_url`.
3. Frontend load `snap.js` (sandbox), panggil `snap.pay(token)`.
4. Customer selesaikan pembayaran (kartu uji sandbox).
5. Midtrans kirim POST notifikasi ke Notification URL (URL ngrok, bukan localhost).
6. Backend verifikasi signature key, update `status` order.
7. Redirect ke halaman status pembayaran, tampilkan status dari database.

**Konfigurasi wajib:** `APP_URL` di `.env` harus URL ngrok aktif (bukan `localhost`), karena Laravel membentuk redirect URL absolut dari nilai ini. Update Notification URL di dashboard Midtrans setiap ngrok direstart, dilakukan sesaat sebelum sesi demo.

## 9. Batasan Proyek (Project Constraints)

Ini pagar keras. Kalau ada dorongan menambah sesuatu di luar daftar ini, itu tanda scope creep, bukan inisiatif baik:

1. **Eksekusi teknis solo.** Proyek terdaftar sebagai kelompok 3 orang, tapi mayoritas coding dikerjakan sendiri oleh Rama. Dua anggota lain berkontribusi pada bagian yang tidak memblokir jalur kritis: dokumentasi laporan, skenario pengujian manual, screenshot demo. Ini keputusan yang sudah diambil sadar — bukan alasan untuk menambah waktu di rencana, karena jumlah jam kerja tetap dipegang satu orang.
2. **Deadline keras: 18 Juli 2026.** Tidak ada perpanjangan yang diasumsikan.
3. **Stack terkunci:** Laravel 10 + PHP 8.1 + Blade + MySQL. Tidak ganti framework di tengah jalan apa pun alasannya.
4. **Payment gateway: Midtrans Snap API, sandbox only.** Tidak perlu akun bisnis nyata, tidak perlu verifikasi produksi.
5. **Kategori produk: produk digital saja.** Tidak ada fitur pengiriman fisik, ongkir, atau tracking.
6. **Hosting/demo: ngrok saja.** Tidak ada waktu dialokasikan untuk belajar/deploy ke PaaS eksternal (Railway, Render, dsb).
7. **Tidak ada fitur tambahan** (wishlist, rating, kupon, notifikasi email, dsb.) sebelum seluruh Fitur Wajib A-E selesai DAN teruji. Fitur tambahan hanya boleh dikerjakan di buffer (Hari 13-14) jika waktu benar-benar tersisa.
8. **Prioritas alokasi waktu saat mepet:** integrasi Midtrans (checkout + webhook) > kebenaran fungsional CRUD > riwayat transaksi > styling/tampilan. Kalau harus mengorbankan sesuatu di minggu kedua, korbankan urutan dari bawah ke atas, bukan sebaliknya.

## 10. Rencana Eksekusi (Solo, 14 Hari)

| Hari | Fokus | Output yang harus ada di akhir hari |
|---|---|---|
| 1 | Daftar akun Midtrans sandbox, install & test ngrok | Client key + server key tercatat, ngrok berhasil expose port lokal |
| 2 | Setup Laravel Breeze, migrasi tabel dasar (`users` + `role`) | Register/login/logout jalan |
| 3-4 | Migrasi `products`, `cart_items`, `orders`, `order_details`; CRUD produk admin | Admin bisa tambah/edit/hapus produk |
| 5 | Katalog & detail produk sisi customer | Customer bisa lihat & buka detail produk |
| 6-7 | Keranjang (tambah/ubah qty/hapus) | Keranjang persisten per user berfungsi |
| 8-9 | **Checkout + integrasi Midtrans Snap + webhook** (jalur paling berisiko, jangan ditunda) | Transaksi dummy end-to-end: checkout → bayar → status update otomatis |
| 10 | Riwayat & detail transaksi | Customer bisa lihat riwayat & detail |
| 11-12 | Testing menyeluruh (skenario sukses/gagal/expire), perbaikan bug | Semua fitur wajib A-E teruji |
| 13-14 | Buffer: dokumentasi screenshot, persiapan demo, cek ulang ngrok + APP_URL | Siap demo, tidak ada fitur baru dikerjakan |

## 11. Rencana Pengujian (Bab III)

- Uji fungsional tiap fitur A-E, skenario normal + gagal (stok habis, pembayaran gagal/expire).
- Uji integrasi Midtrans: sukses, pending, gagal (kartu uji sandbox).
- Uji webhook: status order berubah otomatis setelah notifikasi diterima.
- Dokumentasikan tiap skenario dengan screenshot untuk lampiran laporan.

## 12. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Webhook tidak reachable karena localhost | ngrok untuk development dan demo; `APP_URL` di `.env` diset ke URL ngrok aktif; update Notification URL di dashboard Midtrans tiap ngrok restart |
| Beban kerja solo melebihi 14 hari | Prioritas ketat sesuai Bagian 9 poin 8 — integrasi Midtrans dulu, styling belakangan |
| Anggota tim tidak berkontribusi di bagian non-teknis | Bagikan tugas dokumentasi/pengujian secara tertulis dengan deadline; catat kontribusi untuk keperluan penilaian individu jika diperlukan |
| Scope creep (fitur tambahan di luar wajib) | Batasan Proyek (Bagian 9) — tidak ada fitur tambahan sebelum A-E selesai dan teruji |
| Salah pilih Core API yang rumit | Sudah dikunci pakai Snap API |

## 13. Status Siap Eksekusi (per 4 Juli 2026)

| Item | Status |
|---|---|
| Laravel 10 + PHP 8.1 lokal | ✅ Siap |
| Akun Midtrans sandbox | ❌ **Belum — blocker aktif, kerjakan sebelum apa pun lainnya** |
| ngrok terinstal & teruji | Belum dikonfirmasi |
| Data dummy produk digital | Belum disiapkan |

Dokumen ini final sebagai baseline perencanaan. Langkah berikutnya bukan membaca ulang dokumen — langkah berikutnya adalah menghilangkan tanda ❌ di atas.
