<?php
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

// المرحلة 1: إنشاء مستخدم جديد مع صورة
Route::post('/utilisateurs', [UtilisateurController::class, 'store']);

// المرحلة 2: تحديث اللون بناءً على الـ ID
// نستخدم PUT أو PATCH للتحديث
Route::patch('/utilisateurs/{id}/couleur', [UtilisateurController::class, 'updateColor']);
