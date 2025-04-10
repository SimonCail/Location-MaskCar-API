<?php

use App\Models\Agence;
use App\Models\Categorie;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('voitures', function (Blueprint $table) {
            $table->id('id_voiture');
            $table->string('immatriculation')->unique();
            $table->string('marque');
            $table->string('modele');
            $table->unsignedInteger('kilometrage');
            $table->enum('etat', ['disponible', 'réservée', 'louée', 'en_reparation', 'en_maintenance']);
            $table->string('image')->nullable();
            $table->foreignIdFor(Agence::class)->constrained('agences', 'id_agence');
            $table->foreignIdFor(Categorie::class)->constrained('categories', 'id_categorie');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voitures');
    }
};
