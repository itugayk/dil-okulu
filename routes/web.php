<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/diller-programlar', [PageController::class, 'programs'])->name('programs');
Route::get('/paketler', [PageController::class, 'packages'])->name('packages');
Route::get('/seviye-testi', [PageController::class, 'levelTest'])->name('level-test');
Route::get('/egitmenler', [PageController::class, 'instructors'])->name('instructors');
Route::get('/basari-hikayeleri', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{post}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/kayit', [PageController::class, 'register'])->name('register');
Route::get('/iletisim', [PageController::class, 'contact'])->name('contact');
