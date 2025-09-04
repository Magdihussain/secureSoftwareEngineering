<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\PoliceController;
use App\Http\Controllers\ProsecutorController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\ProfileController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('welcome');
});

// لوحة التحكم
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Citizen routes
Route::middleware(['auth','role:citizen'])->group(function () {
    Route::get('/citizen/complaints', [CitizenController::class, 'index'])->name('citizen.complaints.index');
    Route::get('/citizen/complaints/create', [CitizenController::class, 'create'])->name('citizen.complaints.create');
    Route::post('/citizen/complaints', [CitizenController::class, 'store'])->name('citizen.complaints.store');
});

// Police routes
Route::middleware(['auth','role:police'])->group(function () {
    Route::get('/police/complaints', [PoliceController::class, 'index'])->name('police.complaints.index');
    Route::post('/police/complaints/{id}/pickup', [PoliceController::class, 'pickup'])->name('police.complaints.pickup');
    Route::post('/police/complaints/{id}/forward', [PoliceController::class, 'forwardToProsecutor'])->name('police.complaints.forward');
});

// Prosecutor routes
Route::middleware(['auth','role:prosecutor'])->group(function () {
    Route::get('/prosecutor/complaints', [ProsecutorController::class, 'index'])->name('prosecutor.complaints.index');
    Route::post('/prosecutor/complaints/{id}/forward', [ProsecutorController::class, 'forwardToCourt'])->name('prosecutor.complaints.forward');
});

// Court routes
Route::middleware(['auth','role:court'])->group(function () {
    Route::get('/court/complaints', [CourtController::class, 'index'])->name('court.complaints.index');
    Route::post('/court/complaints/{id}/decision', [CourtController::class, 'makeDecision'])->name('court.complaints.decision');
});

// الملف الشخصي
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

