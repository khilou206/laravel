<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UtilisateurController extends Controller
{
    public function store(Request $request)
    {
        // --- Validation لجميع الحقول المهمة ---
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'age' => 'required|integer|min:12',
            'paye' => 'required|string|max:255',
            'sexe' => 'required|string',
            'email' => 'required|email|unique:utilisateurs,email',
            'tel' => 'required|string|min:10',
            'Mot_passe' => 'required|min:6',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Les données envoyées sont invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        // --- معالجة الصورة ---
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('uploads/profiles', 'public');
        }

        // --- إنشاء المستخدم وحفظه ---
        $user = new Utilisateur();
        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->age = $request->age;
        $user->paye = $request->paye;
        $user->sexe = $request->sexe;
        $user->email = $request->email;
        $user->tel = $request->tel;
        $user->Mot_passe = Hash::make($request->Mot_passe);
        $user->photo = $photoPath;
        $user->save();

        // --- Response JSON للـ React ---
        return response()->json([
            'id' => $user->id,
            'message' => 'Utilisateur créé avec succès !',
            'photo_url' => $photoPath ? asset('storage/' . $photoPath) : null
        ], 201);
    }

    public function updateColor(Request $request, $id)
    {
        // --- Validation اللون ---
        $request->validate([
            'couleur' => 'required|string'
        ]);

        $user = Utilisateur::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->couleur = $request->couleur;
        $user->save();

        return response()->json([
            'message' => 'Couleur mise à jour !',
            'user' => $user
        ]);
    }
}
