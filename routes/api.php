<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// هذا السطر هو المسؤول عن استقبال البيانات من React
Route::post('/profiles', [ProfileController::class, 'store']);

// وهذا السطر لجلب البيانات (اختياري للعرض)
