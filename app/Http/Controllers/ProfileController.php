<?php

namespace App\Http\Controllers;

use App\Models\Profile; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // لإظهار الأخطاء في سجلات لارافيل

class ProfileController extends Controller
{
    public function index()
    {
        return response()->json(Profile::all());
    }

    public function store(Request $request) {
        try {
            // 1. التحقق الشامل من كل الحقول القادمة من React
            $validatedData = $request->validate([
                'nom'    => 'required',
                'prenom' => 'required',
                'age'    => 'required',
                'paye'   => 'required',
                'sexe'   => 'required',
                'email'  => 'required|email|unique:profiles,email',
                'tel'    => 'required',
                'photo'  => 'nullable' 
            ]);

            // 2. معالجة الصورة
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('profiles', 'public');
                $validatedData['photo'] = $path;
            }

            // 3. الحفظ (استخدام المتغير مباشرة بعد التحقق)
            $profile = Profile::create($validatedData);

            return response()->json([
                'message' => 'تم حفظ البيانات بنجاح!',
                'data' => $profile
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // إذا كان الخطأ بسبب الـ Validation (مثلاً الإيميل مكرر)
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            // لأي خطأ آخر في السيرفر
            Log::error("خطأ في الحفظ: " . $e->getMessage());
            return response()->json(['error' => 'حدث خطأ داخلي: ' . $e->getMessage()], 500);
        }
    }
}