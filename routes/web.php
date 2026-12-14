<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Project Akhir PBF (Platform Penggalangan Dana Online)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. FRONTEND / PUBLIK (Template: RoyalHeart)
// ==========================================
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/campaigns', [LandingController::class, 'causes'])->name('campaigns.index');
Route::get('/campaigns/{campaign}', [LandingController::class, 'show'])->name('campaigns.show');

Route::get('/donate', [DonationController::class, 'create'])->name('donate');
Route::post('/donate', [DonationController::class, 'store'])->name('donate.store');
Route::get('/donate/receipts', [DonationController::class, 'receipts'])->name('donate.receipts');
Route::get('/donate/receipt/{donation}', [DonationController::class, 'receipt'])->name('donate.receipt');
Route::post('/donate/receipt/{donation}/send-email', [DonationController::class, 'sendReceiptEmail'])->name('donate.receipt.email');
Route::post('/donate/receipt/{donation}/sync-status', [DonationController::class, 'syncStatus'])->name('donate.receipt.sync');
Route::post('/midtrans/notification', [DonationController::class, 'notification'])->name('midtrans.notification');


// ==========================================
// 2. BACKOFFICE / ADMIN (Template: Unikit)
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/campaigns', [AdminCampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/campaigns/create', [AdminCampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/campaigns', [AdminCampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/campaigns/{campaign}/edit', [AdminCampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('/campaigns/{campaign}', [AdminCampaignController::class, 'update'])->name('campaigns.update');
        Route::delete('/campaigns/{campaign}', [AdminCampaignController::class, 'destroy'])->name('campaigns.destroy');

        Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
        Route::patch('/donations/{donation}/verify', [AdminDonationController::class, 'verify'])->name('donations.verify');
        Route::patch('/donations/{donation}/reject', [AdminDonationController::class, 'reject'])->name('donations.reject');
    });
});
