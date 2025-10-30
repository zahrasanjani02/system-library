<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookItemController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MembershipTypeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FinePolicyController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\FinePaymentController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\WebhookController;

Route::resource('permissions', PermissionController::class);



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua rute web aplikasi.
| Laravel Breeze mengatur rute autentikasi terpisah di auth.php.
|--------------------------------------------------------------------------
*/

// 1️⃣ ROUTE PUBLIK (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// 2️⃣ ROUTE YANG MEMERLUKAN AUTENTIKASI
Route::middleware('auth')->group(function () {

    // --- A. DASHBOARD & PROFILE ---
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- B. AUTHOR MANAGEMENT ---
    Route::middleware('permission:book.manage.authors')->group(function () {
        Route::resource('authors', AuthorController::class)->except(['show']);
    });

    // --- C. ROLE MANAGEMENT ---
    Route::middleware('permission:system.manage.roles')->group(function () {
        Route::resource('user-roles', RoleController::class)
            ->parameters(['user-roles' => 'user_role'])
            ->middleware([]); // hapus verified middleware
    });

    // --- D. BOOK MANAGEMENT ---
// Book Items (tambahan eksemplar fisik)
    Route::resource('book-items', BookItemController::class)->only(['store', 'destroy']);

    // Resource utama untuk buku
// Jangan gunakan middleware di sini, karena tiap aksi sudah dicek di controller
    Route::resource('books', BookController::class)->except(['destroy']);

    // Destroy dipisah karena butuh permission lebih tinggi
    Route::delete('books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

    // --- E. LOAN MANAGEMENT ---
    Route::get('/loans', [LoanController::class, 'index'])
        ->name('loans.index')
        ->middleware('permission:circulation.read.loans');

    Route::get('/circulation/checkout', [LoanController::class, 'create'])
        ->name('circulation.create')
        ->middleware('permission:circulation.create.loans');


    Route::resource('loans', LoanController::class);
    Route::get('/loans/{loan}', [LoanController::class, 'show'])
        ->name('loans.show');

    // --- F. MEMBER & MEMBERSHIP ---
    Route::resource('members', MemberController::class);
    Route::resource('membership-types', MembershipTypeController::class);

    // --- G. RESERVATION ---
    Route::resource('reservations', ReservationController::class);

    // --- H. FINE POLICY ---
    Route::middleware(['auth'])->group(function () {
        Route::resource('fine_policies', FinePolicyController::class);
    });

    // --- I. FINE POLICY ---
    Route::middleware(['auth'])->group(function () {
        Route::resource('staff', App\Http\Controllers\StaffController::class);
    });

    // Payment
    // Route::get('/payment/checkout/{type_id}', [MembershipPaymentController::class, 'checkout'])
    //     ->name('payment.checkout');

    Route::resource('finePayments', FinePaymentController::class);

    // Webhook (callback dari payment gateway)
    Route::post('/webhook/payment', [WebhookController::class, 'handlePayment'])
        ->name('webhook.payment');


    // --- J. FINE PAYMENT ---
    Route::middleware(['auth'])->group(function () {
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
        Route::get('/loans/{id}/pay-fine', [LoanController::class, 'payFine'])->name('loans.payFine');
    });
    Route::get('/payment-status', [LoanController::class, 'paymentStatus'])->name('payment.status');

    // --- K. LOGOUT ---
    Route::get('/loans/{id}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])

        ->middleware('auth')
        ->name('logout');
});

// Member routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Member Dashboard
    Route::get('/member/dashboard', [MemberDashboardController::class, 'index'])
        ->name('member.dashboard');

    // Book Detail
    Route::get('/member/books/{book}', [MemberDashboardController::class, 'bookDetail'])
        ->name('member.book-detail');

    // Reservation (optional)
    Route::post('/member/books/{book}/reserve', [MemberDashboardController::class, 'reserveBook'])
        ->name('member.reserve-book');
});

// --- L. ROUTE RESERVATION SPESIFIK ---
Route::middleware(['auth'])->group(function () {
    Route::resource('reservations', ReservationController::class)
        ->parameters(['reservations' => 'reservation'])
        ->middleware([
            'index' => 'permission:reservation.view',
            'show' => 'permission:reservation.view',
            'create' => 'permission:reservation.create',
            'store' => 'permission:reservation.create',
            'edit' => 'permission:reservation.update',
            'update' => 'permission:reservation.update',
            'destroy' => 'permission:reservation.delete',
        ]);

    Route::put('reservations/{reservation}/confirm', [ReservationController::class, 'confirm'])
        ->name('reservations.confirm')
        ->middleware('permission:reservation.confirm');

    Route::put('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservations.cancel')
        ->middleware('permission:reservation.cancel');

    Route::put('reservations/{reservation}/fulfill', [ReservationController::class, 'fulfill'])
        ->name('reservations.fulfill')
        ->middleware('permission:reservation.fulfill');
});

// --- M. CEK ADMIN LOGIN & ROLE ---
Route::get('/check-admin', function () {
    $user = Auth::user();
    if (!$user)
        return 'Belum login';
    return [
        'user' => $user->name,
        'roles' => $user->getRoleNames(),
        'permissions' => $user->getAllPermissions()->pluck('name'),
    ];
});

// --- N. AUTH ROUTES DEFAULT ---
require __DIR__ . '/auth.php';
