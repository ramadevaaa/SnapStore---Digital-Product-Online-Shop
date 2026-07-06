<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process')->middleware('throttle:5,1');
    Route::get('/payment/success', [App\Http\Controllers\CheckoutController::class, 'success'])->name('payment.success');
    Route::get('/payment/pending', [App\Http\Controllers\CheckoutController::class, 'pending'])->name('payment.pending');
    Route::get('/payment/failed', [App\Http\Controllers\CheckoutController::class, 'failed'])->name('payment.failed');
    Route::get('/payment/pay', [App\Http\Controllers\CheckoutController::class, 'pay'])->name('payment.pay');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/user/orders', [App\Http\Controllers\UserDashboardController::class, 'orders'])->name('user.orders');
    Route::get('/user/orders/{order}/chat-admin', [App\Http\Controllers\UserDashboardController::class, 'chatAdmin'])->name('user.orders.chat_admin');
    Route::post('/user/orders/{order}/complain', [App\Http\Controllers\UserDashboardController::class, 'storeComplaint'])->name('user.complaint.store');
    
    Route::get('/user/complaints', [App\Http\Controllers\UserDashboardController::class, 'complaints'])->name('user.complaints');
    Route::post('/user/complaints', [App\Http\Controllers\UserDashboardController::class, 'storeComplaintFromPage'])->name('user.complaints.store_from_page');
    Route::get('/user/complaints/{complaint}', [App\Http\Controllers\UserDashboardController::class, 'showComplaintChat'])->name('user.complaint.chat');
    Route::post('/user/complaints/{complaint}/message', [App\Http\Controllers\UserDashboardController::class, 'storeComplaintMessage'])->name('user.complaint.message.store')->middleware('throttle:30,1');
    Route::post('/user/orders/{order}/review', [App\Http\Controllers\UserDashboardController::class, 'storeReview'])->name('user.review.store');
});

require __DIR__.'/auth.php';

// Test Payment (hanya untuk admin di sandbox)
use App\Http\Controllers\TestPaymentController;
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/test-payment', [TestPaymentController::class, 'index']);
    Route::post('/test-payment/charge', [TestPaymentController::class, 'charge']);
});

// Midtrans Webhook (CSRF excluded, rate limited)
Route::post('/midtrans/notification', [App\Http\Controllers\CheckoutController::class, 'notification'])
    ->name('midtrans.notification')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/transactions', [App\Http\Controllers\Admin\AdminDashboardController::class, 'transactions'])->name('transactions.index');
    Route::post('/transactions/{order}/update-status', [App\Http\Controllers\Admin\AdminDashboardController::class, 'updateStatus'])->name('transactions.update_status');

    // Chat / Komplain
    Route::get('/chats', [App\Http\Controllers\Admin\AdminChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{complaint}', [App\Http\Controllers\Admin\AdminChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{complaint}/message', [App\Http\Controllers\Admin\AdminChatController::class, 'storeMessage'])->name('chats.message.store');
    Route::post('/chats/{complaint}/resolve', [App\Http\Controllers\Admin\AdminChatController::class, 'resolve'])->name('chats.resolve');
    Route::post('/chats/{complaint}/reject', [App\Http\Controllers\Admin\AdminChatController::class, 'reject'])->name('chats.reject');

    // Katalog Produk
    Route::resource('products', App\Http\Controllers\Admin\AdminProductController::class);
});
