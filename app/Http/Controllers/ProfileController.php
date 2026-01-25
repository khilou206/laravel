<?php

namespace App\Http\Controllers;

use App\Models\Profile; // تأكد من استدعاء الموديل
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // أضف هذه الدالة
    public function index()
    {
        $profiles = Profile::all();
        return response()->json($profiles);
    }

    // تأكد أيضاً من وجود دالة store التي ترسل إليها البيانات من React
    public function store(Request $request)
    {
        // كود حفظ البيانات هنا
    }
}