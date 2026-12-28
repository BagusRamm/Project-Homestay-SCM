<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/admin', function () {
    return 'Halaman admin';
})->middleware(['auth', 'role:admin']);

Route::get('/admin', fn () => redirect()->route('admin.rooms.index'))
    ->middleware(['auth', 'role:admin']);

// ===== FITUR KAMAR (Justin) =====
Route::get('/kamar', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/kamar/{room}', [RoomController::class, 'show'])->name('rooms.show');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('kamar', AdminRoomController::class)
            ->parameters(['kamar' => 'room'])
            ->names('rooms')
            ->except('show');
    });

// ===== FITUR BOOKING (Samuel) =====
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/kamar/{room}/booking', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/kamar/{room}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

// ===== FITUR PEMBAYARAN (Reyhan) =====
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/booking/{booking}/bayar', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/booking/{booking}/bayar', [PaymentController::class, 'store'])->name('payments.store');
});

Route::get('/pembayaran/{payment}/bukti', [PaymentController::class, 'proof'])
    ->middleware('auth')
    ->name('payments.proof');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::patch('/pembayaran/{payment}/konfirmasi', [AdminPaymentController::class, 'confirm'])->name('payments.confirm');
        Route::patch('/pembayaran/{payment}/tolak', [AdminPaymentController::class, 'reject'])->name('payments.reject');
    });
