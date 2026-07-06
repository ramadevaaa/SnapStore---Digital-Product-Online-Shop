<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - SnapStore</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Midtrans Snap.js -->
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    <!-- Header -->
    <header class="bg-white border-b shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-8 h-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.809c0-.816-.31-1.597-.86-2.173l-4.5-4.71a3.03 3.03 0 00-4.38 0l-4.5 4.71A3.03 3.03 0 002.36 9.81v11.19m15.64 0h-15.64" />
                </svg>
                <span class="text-2xl font-bold text-primary tracking-tight">SnapStore</span>
            </div>
            <nav class="flex items-center gap-4">
                <a href="#" class="text-sm font-medium text-gray-500 hover:text-primary transition-colors">Bantuan</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Selesaikan Pembayaran</h1>
                <p class="text-gray-500 text-sm">Pastikan rincian pesanan Anda sudah benar sebelum melakukan pembayaran.</p>
            </div>
            
            <div class="p-6 sm:p-8 bg-gray-50/50">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
                            <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg">Test Order Midtrans</h3>
                            <p class="text-gray-500 text-sm">1x Transaksi Uji Coba</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block text-xl font-bold text-primary">Rp 10.000</span>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600">Subtotal Produk</span>
                        <span class="font-medium">Rp 10.000</span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600">Biaya Layanan</span>
                        <span class="font-medium text-green-600">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <span class="text-lg font-bold text-gray-900">Total Tagihan</span>
                        <span class="text-2xl font-bold text-primary">Rp 10.000</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 border-t border-gray-100 flex justify-end gap-3 bg-white">
                <button type="button" class="px-6 py-3 rounded-lg border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button id="pay-button" class="px-8 py-3 rounded-lg bg-primary text-white font-semibold hover:bg-primary-600 active:bg-primary-700 transition-colors shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    Bayar Sekarang
                </button>
            </div>
        </div>
        
        <div class="mt-6 flex items-center justify-center gap-2 text-sm text-gray-500">
            <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
            </svg>
            Pembayaran dijamin aman dan terenkripsi oleh Midtrans
        </div>
    </main>

    <script>
        document.getElementById('pay-button').addEventListener('click', async function () {
            const button = this;
            const originalContent = button.innerHTML;
            button.disabled = true;
            button.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...`;

            try {
                // Request snap token from backend
                const response = await fetch('/test-payment/charge', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });
                
                const result = await response.json();
                
                if (result.snap_token) {
                    window.snap.pay(result.snap_token, {
                        onSuccess: function(result){
                            alert("Pembayaran berhasil!"); console.log(result);
                        },
                        onPending: function(result){
                            alert("Menunggu pembayaran!"); console.log(result);
                        },
                        onError: function(result){
                            alert("Pembayaran gagal!"); console.log(result);
                        },
                        onClose: function(){
                            alert("Anda menutup halaman tanpa menyelesaikan pembayaran.");
                        }
                    });
                } else {
                    alert('Gagal mendapatkan token transaksi: ' + (result.error || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                button.disabled = false;
                button.innerHTML = originalContent;
            }
        });
    </script>
</body>
</html>
