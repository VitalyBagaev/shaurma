<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/catalog', [UserController::class, 'catalog'])->name('catalog');
Route::get('/registerPage', [UserController::class, 'registerPage'])->name('registerPage');
Route::post('/register', [UserController::class, 'register'])->name('register');
Route::get('/authPage', [UserController::class, 'authPage'])->name('authPage');
Route::get('/login', [UserController::class, 'authPage'])->name('login');
Route::post('/auth', [UserController::class, 'auth'])->name('auth');
Route::get('/filtration/{category}', [UserController::class, 'filtration'])->name('filtration');
Route::get('/productCard/{product}', [ProductController::class, 'productCard'])->name('productCard');
Route::get('/user', [UserController::class, 'user'])->name('user');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::post('/addProductToCart/{product}', [CartController::class, 'addProductToCart'])->name('addProductToCart');
Route::post('/deleteProductFromCart/{cart}', [CartController::class, 'deleteProductFromCart'])->name('deleteProductFromCart');
Route::post('/placeAnOrder', [OrderController::class, 'placeAnOrder'])->name('placeAnOrder');
Route::post('/deleteOrder/{order}', [OrderController::class, 'deleteOrder'])->name('deleteOrder');
Route::get('/addCategory', [CategoryController::class, 'addCategory'])->name('addCategory');
Route::post('/categoryStore', [CategoryController::class, 'categoryStore'])->name('categoryStore');
Route::get('/editCategory/{category}', [CategoryController::class, 'editCategory'])->name('editCategory');
Route::post('/updateCategory/{category}', [CategoryController::class, 'updateCategory'])->name('updateCategory');
Route::post('/deleteCategory/{category}', [CategoryController::class, 'deleteCategory'])->name('deleteCategory');
Route::get('/productsAdmin', [ProductController::class, 'productsAdmin'])->name('productsAdmin');
Route::get('/addProduct', [ProductController::class, 'addProduct'])->name('addProduct');
Route::post('/storeProduct', [ProductController::class, 'storeProduct'])->name('storeProduct');
Route::get('/editProduct/{product}', [ProductController::class, 'editProduct'])->name('editProduct');
Route::post('/updateProduct/{product}', [ProductController::class, 'updateProduct'])->name('updateProduct');
Route::post('/deleteProduct/{product}', [ProductController::class, 'deleteProduct'])->name('deleteProduct');
Route::get('/admin', [AdminController::class, 'admin'])->name('admin');
Route::post('/statusUpdate/{order}', [OrderController::class, 'statusUpdate'])->name('statusUpdate');
Route::post('/cancellReason/{order}', [OrderController::class, 'cancellReason'])->name('cancellReason');
