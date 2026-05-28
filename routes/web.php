<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {

    Route::get('/admin', function () {

        $usuarios = User::all();

        return view('admin', compact('usuarios'));
    });

});

Route::middleware(['auth', 'role:usuario'])->group(function () {

    Route::get('/perfil', function () {
        return view('perfil');
    });

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';