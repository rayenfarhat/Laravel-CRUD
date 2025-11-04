<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AuthController;

// Page d’accueil protégée par authentification
Route::get('/', function () {
    return view('home'); // -> resources/views/home.blade.php
})->middleware('auth');

// Routes pour les clients (protégées aussi si tu veux)
Route::resource('clients', ClientController::class)->middleware('auth');

// Routes pour les fournisseurs (protégées aussi si tu veux)
Route::resource('fournisseurs', FournisseurController::class)->middleware('auth');

// Authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
