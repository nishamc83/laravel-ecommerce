<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController; 
use App\Http\Controllers\Admin\RoleController;

// User Controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\User\OrderController as UserOrderController;

//
// ================= USER ROUTES =================
//
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:User'])
    ->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Products listing for users
    Route::get('/products', [UserDashboardController::class, 'products'])->name('products');

    // Cart
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');      // cart.index
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::post('/remove/{product}', [CartController::class, 'remove'])->name('remove');
        Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [UserOrderController::class, 'index'])->name('index'); // Order history
        Route::get('/{order}', [UserOrderController::class, 'show'])->name('show'); // Single order
        Route::get('/{order}/invoice', [UserOrderController::class, 'invoice'])->name('invoice'); // Invoice download
    });
});


//
// ================= ADMIN ROUTES =================
//
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:Admin'])
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Export users
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');

    // Users CRUD
    Route::resource('users', UserController::class);

    // Products CRUD
    Route::resource('products', ProductController::class);

    // Orders (admin only can view)
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);

    // Roles CRUD
    Route::resource('roles', RoleController::class);
});


//
// ================= ROOT & DASHBOARD REDIRECT =================
//
Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('User')) {
            return redirect()->route('user.dashboard');
        }

        abort(403, 'Unauthorized');
    })->name('dashboard');
});


//
// ================= PROFILE =================
//
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
