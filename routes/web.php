<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CustomerManagementController;
use App\Http\Controllers\ActivityLogController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/**
 * Helper Fungsi Redirect Berdasarkan Role
 */
function redirectBasedOnRole($user) {
    if ($user->role === 'customer') {
        return redirect()->route('customer.catalog');
    }
    if ($user->role === 'owner') {
        return redirect()->route('owner.dashboard');
    }
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('cashier.index');
}

// 1. HALAMAN UTAMA (Jika sudah login, langsung lempar sesuai role. Jika belum, ke login)
Route::get('/', function () {
    if (Auth::check()) {
        return redirectBasedOnRole(Auth::user());
    }
    return redirect()->route('login');
});

// Nonaktifkan route auth bawaan laravel
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

// ==========================================
// ROUTE AUTENTIKASI MANUAL (LOGIN & REGISTER)
// (Dilengkapi pengecekan: Jika sudah login, cegah masuk ke halaman login/register)
// ==========================================
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [CustomerAuthController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [CustomerAuthController::class, 'store']);

// ==========================================
// ROUTE LUPA PASSWORD & RESET PASSWORD
// ==========================================
Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// ==========================================
// ROUTE VERIFIKASI EMAIL
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirectBasedOnRole($request->user());
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Tautan verifikasi baru telah dikirim ke email Anda!');
    })->middleware(['throttle:6,1'])->name('verification.send');
});

// ==========================================
// ROUTE KATALOG PUBLIK / CUSTOMER
// ==========================================
Route::get('/catalog', [CustomerController::class, 'catalog'])->name('customer.catalog');

// ==========================================
// ROUTE UTAMA TERPROTEKSI (AUTH & VERIFIED)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. AKSES KASIR & OPERASIONAL POS
    Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');
    Route::post('/cashier/order', [CashierController::class, 'storeOrder'])->name('cashier.order.store');
    
    // Manajemen Produk & Stok dari POS
    Route::get('/cashier/product/create', [CashierController::class, 'createProduct'])->name('cashier.product.create');
    Route::post('/cashier/product', [CashierController::class, 'storeProduct'])->name('cashier.product.store');
    Route::put('/product/{id}', [CashierController::class, 'updateProduct'])->name('product.update');

    // ==========================================
    // KELOLA CUSTOMER (Owner, Admin, Kasir)
    // ==========================================
    Route::prefix('manage-customers')->name('customer-management.')->group(function () {
        Route::get('/', [CustomerManagementController::class, 'index'])->name('index');
        Route::post('/', [CustomerManagementController::class, 'store'])->name('store');
        Route::put('/{id}', [CustomerManagementController::class, 'update'])->name('update');
    });
    Route::delete('/customer-management/{id}', [CustomerManagementController::class, 'destroy'])->name('customer-management.destroy');

    
    // Buku Utang / Bon Pelanggan
    Route::get('/debts', [DebtController::class, 'index'])->name('debts.index');
    Route::get('/debts/{id}', [DebtController::class, 'show'])->name('debts.show');
    Route::post('/debts/{id}/pay', [DebtController::class, 'pay'])->name('debts.pay');
    Route::delete('/debts/archive-paid', [DebtController::class, 'archivePaid'])->name('debts.archive');
    Route::delete('/debts/archive-paid-alt', [DebtController::class, 'archivePaid'])->name('debts.archivePaid');

    Route::get('/catalog', [CustomerController::class, 'catalog'])->name('customer.catalog');
    Route::get('/my-debts', [CustomerController::class, 'myDebts'])->name('customer.debts');
    Route::get('/my-account', [CustomerController::class, 'account'])->name('customer.account');
    Route::put('/my-account/profile', [CustomerController::class, 'updateProfile'])->name('customer.account.update');
    Route::put('/my-account/password', [CustomerController::class, 'updatePassword'])->name('customer.account.password');
    Route::post('/cashier/orders/{id}/void', [CashierController::class, 'voidOrder'])->name('cashier.orders.void');

    // Ringkasan Shift Kasir
    Route::get('/cashier/summary', [CashierController::class, 'dailySummary'])->name('cashier.summary');

    // Log Aktivitas (Owner, Admin, Kasir)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // 2. AKSES KHUSUS ADMIN
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
        Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
        Route::delete('/admin/products/{id}', [CashierController::class, 'deleteProduct'])->name('admin.products.destroy');
        Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('admin.categories.create');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
        Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    });

    // 3. AKSES KHUSUS OWNER
    Route::middleware(['role:owner'])->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
        Route::get('/reports', [OwnerController::class, 'reports'])->name('reports');
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::resource('employees', EmployeeController::class)->except(['show', 'edit']);
    });

    // 4. AKSES KHUSUS BACKUP & RESTORE DATABASE (Admin & Owner)
    Route::prefix('database')->group(function () {
        Route::get('/backup-restore', function () {
            if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'owner'])) {
                abort(403, 'Unauthorized action.');
            }
            return view('backup.index');
        })->name('database.index');
        Route::get('/', [BackupController::class, 'index'])->name('database.index');
        Route::get('/backup', [BackupController::class, 'backup'])->name('database.backup');
        Route::post('/restore', [BackupController::class, 'restore'])->name('database.restore');
    });
});