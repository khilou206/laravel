<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // هذه المصفوفة ضرورية جداً، بدونها لن يتم حفظ البيانات
    protected $fillable = [
        'nom', 
        'prenom', 
        'age', 
        'paye', 
        'sexe', 
        'tel', 
        'photo',
        'email' // أضف الإيميل إذا كنت ترسل إيميل من React
    ];
}