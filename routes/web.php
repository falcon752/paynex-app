<?php

use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\UsersController;
use App\Http\Controllers\admin\EventsController;
use App\Http\Controllers\admin\ReportsController;
use App\Http\Controllers\admin\EmailController;
use App\Http\Controllers\admin\WhatsAppController;
use App\Http\Controllers\admin\UserManagementController;
use App\Http\Controllers\admin\KycManagementController;
use App\Http\Controllers\public\PagesController;
use App\Http\Controllers\AuthController as PublicAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\QrCodeController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\admin\AdminWalletController;
use App\Http\Controllers\admin\AdminTransactionController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ConversionController;
use App\Http\Controllers\Admin\PlatformWithdrawalController;
use App\Http\Controllers\KycLinkController;
use App\Http\Controllers\InternalWebhookController;
use App\Http\Controllers\admin\WalletActivationController;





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




Route::post('/internal/webhook/create-wallet', [InternalWebhookController::class, 'createWallet'])
    ->name('internal.webhook.create-wallet');


Route::get('/', [PagesController::class , 'home'])->name('home');
Route::get('/about', [PagesController::class , 'about'])->name('about');
Route::get('/features', [PagesController::class , 'features'])->name('features');
Route::get('/api', [PagesController::class , 'api'])->name('api');
Route::get('/services', [PagesController::class , 'services'])->name('services');
Route::get('/projects', [PagesController::class , 'projects'])->name('projects');
Route::get('/gallery', [PagesController::class , 'gallery'])->name('gallery');
Route::get('/contact', [PagesController::class , 'contact'])->name('contact');

// Public Authentication Routes
Route::get('/auth', [PublicAuthController::class, 'showAuth'])->name('auth');
Route::post('/login', [PublicAuthController::class, 'login'])->name('login');
Route::post('/register', [PublicAuthController::class, 'register'])->name('register');
Route::post('/logout', [PublicAuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [PublicAuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');
Route::view('/transfer', 'public.transfer')->name('transfer');


Route::get('/profile', [PublicAuthController::class, 'profile'])->name('profile')->middleware('auth');
Route::post('/profile', [PublicAuthController::class, 'updateProfile'])->name('profile.update')->middleware('auth');
Route::get('/settings', [PublicAuthController::class, 'settings'])->name('settings')->middleware('auth');
Route::post('/settings', [PublicAuthController::class, 'updateSettings'])->name('settings.update')->middleware('auth');
Route::get('/kyc', [App\Http\Controllers\KycController::class, 'index'])->name('kyc')->middleware('auth');
Route::post('/kyc', [App\Http\Controllers\KycController::class, 'store'])->name('kyc.store')->middleware('auth');
Route::get('/kyc/{id}/download/{type}', [App\Http\Controllers\KycController::class, 'downloadDocument'])->name('kyc.download')->middleware('auth');

// Public/User Wallet & Transaction Routes
Route::middleware('auth')->group(function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::post('/convert', [ConversionController::class, 'convert'])->name('wallet.convert');

    });

    // Wallets
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/{id}', [WalletController::class, 'show'])->name('wallet.show');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/deposit', [TransactionController::class, 'deposit'])->name('transactions.deposit');
    Route::post('/transactions/withdraw', [TransactionController::class, 'withdraw'])->name('transactions.withdraw');

    Route::get('/transfer', [TransactionController::class, 'showTransferPage'])->name('transfer');
    
    // API endpoints for AJAX
    Route::post('/transfer/internal', [TransactionController::class, 'internalTransfer'])->name('transfer.internal');
    Route::post('/transfer/outbound', [TransactionController::class, 'outboundWithdrawal'])->name('transfer.outbound');

    //KYC link
    Route::get('/kyc/redirect', [KycLinkController::class, 'redirectToKyc'])->name('kyc.redirect');



});

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/', [AuthController::class , 'login'])->name('admin-login');
    Route::post('/', [AuthController::class , 'login_request'])->name('login-request');
    Route::get('/logout', [AuthController::class , 'logout'])->name('admin-logout');
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('admin.forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendForgotPassword'])->name('admin.forgot-password.send');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('admin.password.reset');
    Route::post('/resetting-password', [AuthController::class, 'updatePassword'])->name('admin.password.update');
     // Protected Routes
    Route::middleware('auth:admin')->group(function () {
         // Admin Dashboard - only accessible by admin users
        Route::get('/dashboard', [DashboardController::class , 'dashboard'])->name('admin-dashboard')->middleware('admin.only');
        Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile.index');
        Route::put('/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
        
        // User Management Routes
        Route::prefix('users')->name('admin.users.')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::get('/{id}', [UserManagementController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [UserManagementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UserManagementController::class, 'update'])->name('update');
            Route::post('/bulk-action', [UserManagementController::class, 'bulkAction'])->name('bulk-action');
        });


        Route::get('wallet-activation', [WalletActivationController::class, 'index'])
            ->name('admin.wallet.activation.index');

        Route::post('wallet-activation/{userId}/activate', [WalletActivationController::class, 'activate'])
            ->name('admin.wallet.activation.activate');
        
        // KYC Management Routes
        Route::prefix('kyc')->name('admin.kyc.')->group(function () {
            Route::get('/', [KycManagementController::class, 'index'])->name('index');
            Route::get('/{id}', [KycManagementController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [KycManagementController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [KycManagementController::class, 'reject'])->name('reject');
            Route::post('/{id}/under-review', [KycManagementController::class, 'underReview'])->name('under-review');
            Route::get('/{id}/download/{type}', [KycManagementController::class, 'downloadDocument'])->name('download');
            Route::post('/bulk-action', [KycManagementController::class, 'bulkAction'])->name('bulk-action');
        });
        // Platform Wallet Withdrawal Routes
        Route::prefix('platform-withdrawal')->name('admin.platform.withdrawal.')->group(function () {
            // Show the withdrawal page
            Route::get('/', [PlatformWithdrawalController::class, 'index'])->name('index');
            Route::post('/', [PlatformWithdrawalController::class, 'withdraw'])->name('process');
        });


    });
 
});
