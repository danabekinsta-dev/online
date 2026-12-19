<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MineController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MineController::class, 'indexHomeProduct'])->name('home');
Route::get('descproduct/{id}', [MineController::class, 'descProduct'])->name('descProduct');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/dash', [MineController::class, 'dashboard'])->name('dash');

    Route::get('cart-view-product', [MineController::class, 'cartViewProduct'])->name('cartViewProduct');
    Route::post('addToCart/{id}', [MineController::class, 'addToCart'])->name('addToCart');
    Route::post('addtoCartSaved/{id}', [MineController::class, 'addToCartSaved'])->name('addtoCartSaved');
    Route::post('addToOrder', [MineController::class, 'addToOrder'])->name('addToOrder');
    Route::post('deleteFromCart/{id}', [MineController::class, 'deleteFromCart'])->name('deleteFromCart');

    Route::get('descriptionproduct/{id}', [MineController::class, 'descriptionProduct'])->name('descriptionProduct');
    Route::post('addToSave/{id}', [MineController::class, 'addToSave'])->name('addToSave');
    Route::get('view-saved-product', [MineController::class, 'viewSavedProduct'])->name('viewSavedProduct');
    Route::post('deleteFromSaved/{id}', [MineController::class, 'deleteFromSaved'])->name('deleteFromSaved');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    // Category management
    Route::get('categoryIndex', [CategoryController::class, 'categoryIndex'])->name('categoryIndex');
    Route::get('categoryAdd', [CategoryController::class, 'categoryAdd'])->name('categoryAdd');
    Route::get('categoryEdit/{id}', [CategoryController::class, 'categoryEdit'])->name('categoryEdit');
    Route::post('categoryDelete/{id}', [CategoryController::class, 'categoryDelete'])->name('categoryDelete');
    Route::post('categoryStore', [CategoryController::class, 'categoryStore'])->name('categoryStore');
    Route::post('categoryUpdate', [CategoryController::class, 'categoryUpdate'])->name('categoryUpdate');

    // Product management
    Route::get('productIndex', [ProductController::class, 'productIndex'])->name('productIndex');
    Route::get('productAdd', [ProductController::class, 'productAdd'])->name('productAdd');
    Route::post('productStore', [ProductController::class, 'productStore'])->name('productStore');
    Route::get('productEdit/{id}', [ProductController::class, 'productEdit'])->name('productEdit');
    Route::post('productUpdate', [ProductController::class, 'productUpdate'])->name('productUpdate');
    Route::get('productSearch', [ProductController::class, 'productSearch'])->name('productSearch');
    Route::post('productDelete/{id}', [ProductController::class, 'productDelete'])->name('productDelete');

    // Order management
    Route::get('viewAllOrders', [MineController::class, 'viewAllOrders'])->name('viewAllOrders');
    Route::get('orderSearch', [MineController::class, 'orderSearch'])->name('orderSearch');
    Route::post('updateStatus/{id}', [MineController::class, 'updateStatus'])->name('updateStatus');
    Route::get('pdf/{id}', [MineController::class, 'pdf'])->name('pdf');
    Route::get('pfd/{id}', [MineController::class, 'pfd'])->name('pfd');
});
