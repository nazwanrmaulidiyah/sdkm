<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriProdukController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CollaboratorController as AdminCollaboratorController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CustomController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\InvoiceController;
/*
|--------------------------------------------------------------------------
| Public homepage
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    // pastikan file resources/views/homepage.blade.php ada
    return view('homepage');
})->name('homepage');

/*
|--------------------------------------------------------------------------
| Logout (simple)
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('homepage'); // kembali ke homepage yang bernama
})->name('logout');

/*
|--------------------------------------------------------------------------
| LOGIN & REGISTER
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Protected routes (requires auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Dashboard route (contoh: redirect ke homepage atau ganti sesuai kebutuhan)
    Route::get('/dashboard', function () {
        return redirect()->route('homepage'); 
    })->name('dashboard');

    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Admin area (protected)
    Route::prefix('admin')->name('admin.')->group(function(){
        Route::get('/', function () {
            return view('admin.layouts.admin');
        })->name('dashboard');

        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::resource('collaborators', AdminCollaboratorController::class);
        Route::resource('kategori_produk', KategoriProdukController::class);
    });
});

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

// Product resource (public-facing)
Route::resource('products', ProductController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy', 'show']);

// If you prefer explicit show route, resource already includes it; kept here only if you want custom behavior
// Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/collaborators', [CollaboratorController::class, 'index'])->name('collaborators.index');
Route::get('/collaborators/{collaborator}', [CollaboratorController::class, 'show'])->name('collaborators.show');

Route::get('/about', [AboutController::class, 'index'])->name('about');

// story product
Route::get('/story-product', [ProductController::class, 'storyProduct'])->name('story.product');

// Menampilkan review (boleh untuk semua)
Route::get('/reviews/{productId?}', [ReviewController::class, 'index'])->name('reviews.index');

// Menyimpan review — HANYA untuk user login
Route::post('/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store')
    ->middleware('auth');

Route::get('/reviews/{productId}', [ReviewController::class, 'view'])
    ->name('reviews.view');


Route::get('/custom', [CustomController::class, 'index'])->name('custom.index');

Route::get('/custom/create', [CustomController::class, 'create'])->name('custom.create');

Route::post('/custom', [CustomController::class, 'store'])->name('custom.store');


Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/checkout/success', function () {
    return view('checkout.success');
})->name('checkout.success');



Route::middleware('auth')->group(function () {
    Route::get('/orders/history', [OrderHistoryController::class, 'index'])
        ->name('orders.history');
});

 
Route::get('/orders/{payment}/invoice', [InvoiceController::class, 'show'])
    ->name('orders.invoice');