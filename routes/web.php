<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Member;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',[HomeController::class,'index']);
Route::get('/product', [ProductController::class,'index']);
Route::get('/category', [CategoryController::class,'index']);
Route::get('/member/login',[UserController::class,'member'])->name('member.login');
Route::get('/member/register',[UserController::class,'regis'])->name('member.register');
Route::post('/member/register',[UserController::class,'register'])->name('member.register');
Route::get('/product/detail/{id}',[ProductController::class,'detail'])->name('product.detail');
Route::get('/product/category/{id}', [ProductController::class, 'category'])->name('product-category');
Route::post('/member/auth',[UserController::class,'authMember'])->name('member.auth');


Route::middleware(['Admin'])->group(function(){
    Route::get('/admin',[AdminController::class,'index'])->name('Admin.dashboard');

    Route::get('/admem',[MemberController::class,'member'])->name('admin.member');
    Route::get('/admin/member/create',[MemberController::class,'create'])->name('admin.create-member');
    Route::post('/admin/member/create',[MemberController::class,'store'])->name('admin.store-post');
    Route::get('/admin/member/delete{id}',[MemberController::class,'delete'])->name('admin.delete-member');
    Route::get('/admin/member/edit/{id}',[MemberController::class,'edit'])->name('admin.edit-member');
    Route::post('/admin/member/edit/{id}',[MemberController::class,'update'])->name('admin.update-member');

    Route::get('/adcate',[CategoryController::class,'category'])->name('admin.category');
    Route::get('/category/create',[CategoryController::class,'create'])->name('admin.create-category');
    Route::post('/category/store',[CategoryController::class,'store'])->name('category.store');
    Route::get('/category/delete{id}',[CategoryController::class,'delete'])->name('admin.category-delete');
    Route::get('/category/edit/{id}',[CategoryController::class,'edit'])->name('admin.edit-category');
    Route::post('/category/edit/{id}',[CategoryController::class,'update'])->name('admin.update-category');

    Route::get('/adpro',[ProductController::class,'product'])->name('admin.product');
    Route::get('/admin/create',[ProductController::class,'create'])->name('admin.create');
    Route::post('/admin/store',[ProductController::class,'store'])->name('admin.store');
    Route::get('/admin/delete/{id}',[ProductController::class,'delete'])->name('admin.delete');
    Route::get('/admin/edit/{id}',[ProductController::class,'edit'])->name('admin.edit');
    Route::post('/admin/edit/{id}',[ProductController::class,'update'])->name('admin.update');

    Route::get('admin/invoice',[InvoiceController::class,'index'])->name('admin.invoice');
    Route::post('admin/invoice/{id}',[InvoiceController::class,'update'])->name('admin.invoice.update');

    Route::get('/admin/logout',[UserController::class,'logout'])->name('admin.logout');
});
Route::get('/adminlog',[UserController::class,'index'])->name('admin.login');
Route::post('/admin/auth', [UserController::class, 'auth'])->name('admin.auth');

Route::middleware(['Member'])->group(function(){
    Route::get('/profile', [UserController::class,'profile']);
    Route::get('/profile/edit/{id}', [MemberController::class,'editpro'])->name('profile-edit');
    Route::post('/profile/edit/{id}', [MemberController::class,'updatepro'])->name('profile.update');


    Route::get('/cart',[CartController::class, 'index'])->name('cart');
    Route::get('/cart/{id}',[CartController::class, 'store'])->name('cart.store');
    Route::get('/cart/delete/{id}',[CartController::class,'delete'])->name('cart.delete');
    Route::get('/checkout',[CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/payment/{id}',[InvoiceController::class,'payment'])->name('payment');
    Route::post('/payment/{id}',[InvoiceController::class,'confirm'])->name('invoice.confirm');
    Route::get('/data',[InvoiceController::class,'index'])->name('invoice.data');
    Route::get('/member/logout',[UserController::class,'logoutMember'])->name('member.logout');
});
