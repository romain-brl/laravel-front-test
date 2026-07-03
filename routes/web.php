<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController; 

Route::get('/', fn() => view('home'));
Route::get('/faq', fn() => view('faq'));
Route::get('/products', fn() => view('products'));
Route::get('/about', fn() => view('about'));

Route::get('/modal-form', [ContactController::class, 'contact'])->name('modal-form'); // ✅ 'contact' pas 'modal-form'
Route::post('/modal-form', [ContactController::class, 'store'])->name('modal-form.store'); // ✅ nom différent