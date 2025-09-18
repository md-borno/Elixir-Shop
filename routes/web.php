<?php

use App\Http\Controllers\AdminControler;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Auth::routes();

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::middleware(['auth'])->group(function () {
        Route::get('/account-dashboard', [UserController::class, 'index'])->name('user.index');
});
Route::middleware(['auth', AuthAdmin::class])->group(function () {
        Route::get('/admin', [AdminControler::class, 'index'])->name('admin.index');
        // brands---------------
        Route::get('/admin/brands', [AdminControler::class, 'brands'])->name('admin.brands');
        Route::get('/admin/brand/add', [AdminControler::class, 'add_brand'])->name('admin.brand.add');
        Route::post('/admin/brand/store', [AdminControler::class, 'brand_store'])->name('admin.brand.store');
        Route::get('/admin/brand/edit/{id}', [AdminControler::class, 'brand_edit'])->name('admin.brand.edit');
        Route::put('/admin/brand/update', [AdminControler::class, 'brand_update'])->name('admin.brand.update');
        Route::delete('/admin/brand/delete/{id}', [AdminControler::class, 'brand_delete'])->name('admin.brand.delete');
        // categories-------------
        Route::get('/admin/categories', [AdminControler::class, 'categories'])->name('admin.categories');
        Route::get('/admin/category/add', [AdminControler::class, 'category_add'])->name('admin.category.add');
        Route::post('/admin/category/store', [AdminControler::class, 'category_store'])->name('admin.category.store');
        Route::get('/admin/category/edit/{id}', [AdminControler::class, 'category_edit'])->name('admin.category.edit');
        Route::put('/admin/category/update', [AdminControler::class, 'category_update'])->name('admin.category.update');
        Route::delete('/admin/category/delete/{id}', [AdminControler::class, 'category_delete'])->name('admin.category.delete');
      
        // products
        Route::get('/admin/products', [AdminControler::class, 'products'])->name('admin.products');
        Route::get('/admin/product/add', [AdminControler::class, 'products_add'])->name('admin.product.add');
        Route::post('/admin/product/store', [AdminControler::class, 'product_store'])->name('admin.product.store');
        Route::get('/admin/product/edit/{id}', [AdminControler::class, 'edit_product'])->name('admin.product.edit');
        Route::put('/admin/product/update',[AdminControler::class,'update_product'])->name('admin.product.update');
        // Route::put('/admin/product/update',[AdminControler::class,'update_product'])->name('admin.product.update');

});
