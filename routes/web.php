<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
});



Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return "<h1>Panneau d'administration du Roi à</h1>";
    });
});
Route::get('/profile', function () {
    return view('profile-page');
})->name('profile');


Route::middleware(['auth'])->get('/decrees', function () {
    return view('decrees-page');
})->name('decrees');

Route::middleware(['auth', 'admin'])->get('/personnages', function () {
    return view('personnages-page');
})->name('personnages');

Route::middleware(['auth', 'admin'])->get('/tags', function () {
    return view('tags-page');
})->name('tags');


Route::middleware(['auth'])->get('/arbre/{id?}', function ($id = null) {
    return view('arbre-page', ['id' => $id]);
})->name('arbre');


Route::middleware(['auth'])->get('/personnages/{id?}', function ($id) {
    return view('infos-page', ['id' => $id]);
})->name('infos');

Route::get('/chronologie', function () {
    return view('chronologie-page');
})->name('chronologie');


});

Route::get('/', function () {

    if (Auth::check()) {
        return view('welcome');
    } else {
        return view('personnages-page');
    }

})->name('home');

// Route de secours pour les images sur disque non-NTFS
Route::get('/storage/{path}', function ($path) {
    // On reconstruit le chemin complet vers le fichier
    $filePath = storage_path('app/public/' . $path);


    if (!file_exists($filePath)) {
        abort(404);
    }

    return response()->file($filePath);
})->where('path', '.*');
