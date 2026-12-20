<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\linkcontroller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::post('/demo', function () {
    abort_unless(config('odin.demo'), 404);
    auth()->login(User::where('email', 'reader@example.invalid')->firstOrFail());
    request()->session()->regenerate();

    return redirect()->route('dashboard');
})->middleware('throttle:15,1')->name('demo');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'check.account.status', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/tags', [TagController::class, 'store'])->name('tags.store');
    Route::delete('/tags/{id}', [TagController::class, 'destroy'])->name('tags.destroy');
    Route::post('/links/{id}/favorite', [linkcontroller::class, 'favorite'])->name('links.favorite');
    Route::get('/export', [linkcontroller::class, 'export'])->name('links.export');
    Route::post('/import', [linkcontroller::class, 'import'])->middleware('throttle:6,1')->name('links.import');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('links', linkcontroller::class)->except('show');
});

require __DIR__.'/auth.php';
