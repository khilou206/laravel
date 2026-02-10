<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_utilisateurs_table.php

public function up(): void
{
    Schema::create('utilisateurs', function (Blueprint $table) {
        $table->id(); 
        $table->string('nom');
        $table->string('prenom');
        $table->integer('age');
        $table->string('paye');
        $table->string('sexe');
        $table->string('email')->unique();
        $table->string('tel');
        $table->string('Mot_passe');
        $table->string('photo')->nullable(); // حقل الصورة (سيخزن المسار)
        $table->string('couleur')->nullable(); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
