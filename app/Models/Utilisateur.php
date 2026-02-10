<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateurs'; 

    protected $fillable = [
        'nom', 'prenom', 'age', 'paye', 
        'sexe', 'email', 'tel', 'Mot_passe', 'photo', 'couleur'
    ];

    // إخفاء البيانات الحساسة
    protected $hidden = [
        'Mot_passe',
    ];

    // إضافة حقل وهمي يظهر في JSON يحتوي على الرابط الكامل للصورة
    protected $appends = ['photo_full_url'];

    public function getPhotoFullUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }
}