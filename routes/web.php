<?php

use App\Http\Controllers\Admin\AkunGameController;
use App\Http\Controllers\Admin\ChatAdminController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderStatusController;
use App\Http\Controllers\Admin\PaketJokiController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\BeliController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// BERANDA
Route::get('/', [GameController::class, 'index'])
    ->name('beranda');

// DETAIL GAME
Route::get('/game/{slug}', [GameController::class, 'show'])
    ->name('game.show');

// DETAIL AKUN
Route::get('/game/{slug}/account/{akun}', [GameController::class, 'showAkun'])
    ->name('game.akun.show');

// DETAIL JOKI
Route::get('/game/{slug}/joki/{kategori?}', [GameController::class, 'showJoki'])
    ->name('game.joki.show');

// TRANSAKSI PELANGGAN
Route::middleware('auth')->group(function () {
    Route::post('/beli/{akunGame}', [BeliController::class, 'store'])
        ->name('beli.akun.store');

    Route::post('/joki-beli', [BeliController::class, 'storeJoki'])
        ->name('beli.joki.store');

    Route::get('/pembayaran/{pembayaran}', [BeliController::class, 'show'])
        ->name('pembayaran.show');

    Route::post('/pembayaran/{pembayaran}/data-akun', [BeliController::class, 'simpanDataAkun'])
        ->name('pembayaran.data-akun');

    Route::post('/pembayaran/{pembayaran}/bukti', [BeliController::class, 'unggahBukti'])
        ->name('pembayaran.bukti');

    Route::post('/pembayaran/{pembayaran}/review', [ReviewController::class, 'store'])
        ->name('pembayaran.review.store');

    Route::post('/pembayaran/{pembayaran}/batal', [BeliController::class, 'batalkan'])
        ->name('pembayaran.batal');

    Route::post('/favorites/akun/{akunGame}', [FavoriteController::class, 'toggleAkun'])
        ->name('favorites.akun.toggle');

    Route::post('/favorites/joki/{paketJoki}', [FavoriteController::class, 'toggleJoki'])
        ->name('favorites.joki.toggle');

    // CHAT PELANGGAN
    Route::middleware('customer')->group(function () {
        Route::get('/chat', [ChatController::class, 'index'])
            ->name('chat');

        Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])
            ->name('chat.unread');

        Route::get('/chat/poll', [ChatController::class, 'poll'])
            ->name('chat.poll');

        Route::post('/chat/messages', [ChatController::class, 'send'])
            ->name('chat.send');

        Route::delete('/chat/messages/{detailChat}', [ChatController::class, 'destroyMessage'])
            ->name('chat.messages.destroy');

        Route::delete('/chat/clear', [ChatController::class, 'clear'])
            ->name('chat.clear');
    });
});

// DASHBOARD ADMIN
Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

// CRUD AKUN GAME ADMIN
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/admin/akun/create', [AkunGameController::class, 'create'])
        ->name('admin.akun.create');

    Route::post('/admin/akun', [AkunGameController::class, 'store'])
        ->name('admin.akun.store');

    Route::get('/admin/akun/{akunGame}/edit', [AkunGameController::class, 'edit'])
        ->name('admin.akun.edit');

    Route::put('/admin/akun/{akunGame}', [AkunGameController::class, 'update'])
        ->name('admin.akun.update');

    Route::delete('/admin/akun/{akunGame}', [AkunGameController::class, 'destroy'])
        ->name('admin.akun.destroy');

    Route::post('/admin/joki', [PaketJokiController::class, 'store'])
        ->name('admin.joki.store');

    Route::get('/admin/joki/{paketJoki}/edit', [PaketJokiController::class, 'edit'])
        ->name('admin.joki.edit');

    Route::put('/admin/joki/{paketJoki}', [PaketJokiController::class, 'update'])
        ->name('admin.joki.update');

    Route::delete('/admin/joki/{paketJoki}', [PaketJokiController::class, 'destroy'])
        ->name('admin.joki.destroy');

    Route::patch('/admin/orders/{type}/{id}/status', [OrderStatusController::class, 'update'])
        ->name('admin.orders.status');

    Route::post('/admin/orders/akun/{transaksiAkun}/kirim-akun', [OrderStatusController::class, 'kirimAkun'])
        ->name('admin.orders.kirim-akun');

    Route::patch('/admin/pembayaran/{pembayaran}/verifikasi', [PaymentVerificationController::class, 'verifikasi'])
        ->name('admin.pembayaran.verifikasi');

    Route::patch('/admin/pembayaran/{pembayaran}/tolak', [PaymentVerificationController::class, 'tolak'])
        ->name('admin.pembayaran.tolak');

    Route::delete('/dashboard/reviews/{review}', [AdminDashboardController::class, 'destroyReview'])
        ->name('dashboard.reviews.destroy');

    Route::get('/admin/chat', [ChatAdminController::class, 'index'])
        ->name('admin.chat');

    Route::get('/admin/chat/unread-count', [ChatAdminController::class, 'unreadCount'])
        ->name('admin.chat.unread');

    Route::get('/admin/chat/{chat}', [ChatAdminController::class, 'show'])
        ->name('admin.chat.show');

    Route::get('/admin/chat/{chat}/poll', [ChatAdminController::class, 'poll'])
        ->name('admin.chat.poll');

    Route::post('/admin/chat/{chat}/messages', [ChatAdminController::class, 'send'])
        ->name('admin.chat.send');

    Route::delete('/admin/chat/{chat}', [ChatAdminController::class, 'destroy'])
        ->name('admin.chat.destroy');

    Route::delete('/admin/chat/{chat}/messages/{detailChat}', [ChatAdminController::class, 'destroyMessage'])
        ->name('admin.chat.messages.destroy');

    Route::delete('/admin/chat/{chat}/clear', [ChatAdminController::class, 'clear'])
        ->name('admin.chat.clear');
});

// WEBHOOK MIDTRANS
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.webhook');

// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-dashboard', [DashboardController::class, 'customer'])
        ->name('customer.dashboard');
});

require __DIR__.'/auth.php';
