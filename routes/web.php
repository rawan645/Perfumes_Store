<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function () {
    // Here you can add your contact form handling logic
    return redirect()->back()->with('success', 'Your message has been sent successfully!');
})->name('contact.submit');

Route::get('/home', [ProductController::class, 'index_3'])->middleware(['auth', 'verified'])->name('home');

Route::get('/dashboard', function () {
    return view('Dashboard.index');
})->middleware(['auth'])->name('dashboard');

Route::get('/products', function () {
    return view('products');
});

//Route::post('/buy-now/{product}', [OrderController::class, 'buyNow'])->name('buy.now')->middleware('auth');
Route::post('/buy-now/{product}', [OrderController::class, 'buyNow'])->name('buy.now');

Route::get('/my-orders', [OrderController::class, 'index'])->middleware('auth')->name('orders');

//Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

Route::get('/dashboard/items', [ProductController::class, 'index'])->name('products.index');

Route::get('/dashboard/items/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/dashboard/items', [ProductController::class, 'store'])->name('products.store');

Route::get('/products', [ProductController::class, 'index_2']);

Route::get('/client', function () {
    return view('client');
})->name('client');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
