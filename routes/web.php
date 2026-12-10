<?php

use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\AccommodationController as AdminAccommodationController;
use App\Http\Controllers\Admin\AddonController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PackagePartnerController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PartnerTaskController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Mitra\DashboardController as MitraDashboardController;
use App\Http\Controllers\Mitra\TaskController as MitraTaskController;
use Illuminate\Support\Facades\Route;

/*
| Halaman publik (bisa dibuka tanpa login)
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinasi.index');
Route::get('/destinasi/{destination}', [DestinationController::class, 'show'])->name('destinasi.show');
Route::get('/paket', [PackageController::class, 'index'])->name('paket.index');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('paket.show');
Route::get('/penginapan', [AccommodationController::class, 'index'])->name('penginapan.index');
Route::get('/galeri', GalleryController::class)->name('galeri');
Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{article}', [ArticleController::class, 'show'])->name('artikel.show');
Route::get('/kontak', [ContactController::class, 'show'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('kontak.store');

/*
| Tamu (belum login)
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
});

/*
| Sudah login (admin & wisatawan)
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Transaksi pemesanan paket wisata
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/baru', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/pesanan/{order}/bayar', [PaymentController::class, 'store'])->name('payments.store');
    Route::post('/pesanan/{order}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');

    // Profil akun
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->name('profile.password');

    /*
    | Khusus admin (Gate "admin" didefinisikan di AppServiceProvider)
    */
    // ---------- Panel mitra (kendaraan, guide, penginapan) ----------
    Route::prefix('mitra')->name('mitra.')->middleware('can:mitra')->group(function () {
        Route::get('/', MitraDashboardController::class)->name('dashboard');
        Route::get('tugas', [MitraTaskController::class, 'index'])->name('tasks.index');
        Route::get('tugas/{task}', [MitraTaskController::class, 'show'])->name('tasks.show');
        Route::patch('tugas/{task}/terima', [MitraTaskController::class, 'accept'])->name('tasks.accept');
        Route::patch('tugas/{task}/tolak', [MitraTaskController::class, 'reject'])->name('tasks.reject');
        Route::patch('tugas/{task}/selesai', [MitraTaskController::class, 'complete'])->name('tasks.complete');
        Route::get('profil', [MitraTaskController::class, 'profile'])->name('profile');
    });

    Route::prefix('admin')->name('admin.')->middleware('can:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('destinations', AdminDestinationController::class)->except('show');
        Route::resource('accommodations', AdminAccommodationController::class)->except('show');
        Route::resource('packages', AdminPackageController::class)->except('show');
        Route::resource('addons', AddonController::class)->except('show');
        Route::resource('partners', PartnerController::class)->except('show');
        Route::put('packages/{package}/mitra', [PackagePartnerController::class, 'update'])->name('packages.partners.update');
        Route::post('tugas/{task}/alihkan', [PartnerTaskController::class, 'reassign'])->name('tasks.reassign');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('articles', AdminArticleController::class)->except('show');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('messages/{message}/read', [MessageController::class, 'read'])->name('messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::patch('payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
        Route::patch('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('laporan/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::patch('orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
        Route::patch('orders/{order}/cancel', [OrderController::class, 'adminCancel'])->name('orders.cancel');
    });
});
