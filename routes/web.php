<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\ProductCategoryPage;
use App\Livewire\Admin\LoginPage;
use App\Livewire\Admin\RolePage;
use App\Livewire\Admin\UserPage;
use App\Livewire\Admin\ProductUnitPage;
use App\Livewire\Admin\Product\ProductPage;
use App\Livewire\Admin\Product\CreateProductPage;
use App\Livewire\Admin\Product\EditProductPage;
use App\Livewire\Admin\StockAdjusment\StockAdjusmentPage;
use App\Livewire\Admin\StockAdjusment\CreatePage;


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
Route::get('/cms/login', LoginPage::class)
    ->name('cms.login')
    ->middleware('guest');
Route::prefix('cms')
    ->as('cms.')
    ->middleware(['auth','can:admin'])
    ->group(function () {
        Route::get('/dashboard', Dashboard::class)->name('dashboard');
        Route::get('/productCategory', ProductCategoryPage::class)->name('productCategory');
        Route::get('/role', RolePage::class)->name('role');
        Route::get('/user', UserPage::class)->name('user');
        Route::get('/productUnit', ProductUnitPage::class)->name('productUnit');
        Route::get('/product', ProductPage::class)->name('product');
        Route::get('/product/create', CreateProductPage::class)->name('product.create');
        Route::get('/product/{id}/edit', EditProductPage::class)->name('product.edit');
        Route::get('/stockAdjusment', StockAdjusmentPage::class)->name('stockAdjusment');
        Route::get('/stockAdjusment/create', CreatePage::class)->name('stockAdjusment.create');
    });

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::get('/', [HomeController::class, 'index']);
Route::get('/products/{id}', [HomeController::class, 'productDetail']);
