<?php

use App\Livewire\CategoryListPage;
use App\Livewire\CategoryProductsPage;
use App\Livewire\HomePage;
use App\Livewire\ProductDetailPage;
use App\Livewire\ProductListPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/kategoriler', CategoryListPage::class)->name('categories.index');
Route::get('/kategoriler/{category}', CategoryProductsPage::class)->name('categories.show');
Route::get('/urunler', ProductListPage::class)->name('products.index');
Route::get('/urunler/{product}', ProductDetailPage::class)->name('products.show');
