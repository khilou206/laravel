<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // تحديد الجدول إذا كان اسمه مختلفاً (اختياري)
    protected $table = 'profiles';

    // الحقول المسموح بتعبئتها (مهم جداً لربطه مع React)
    protected $fillable = [
        'nom',
        'prenom',
        'age',
        'paye',
        'sexe',
        'email',
        'tel',
        'photo'
    ];
}