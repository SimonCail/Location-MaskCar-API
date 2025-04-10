<?php

use App\Models\Location;
use App\Models\User;
use App\Models\Voiture;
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
        Schema::create('retraits', function (Blueprint $table) {
            $table->id('id_retrait');
            $table->date('date_retrait');
            $table->unsignedInteger('kilometrage');
            $table->enum('niveau_essence' , ['Faible', 'Moyen', 'Plein']);
            $table->string('etat_exterieur');
            $table->string('etat_interieur');
            $table->string('commentaire');
            $table->foreignIdFor(User::class)->constrained('users', 'id_user');
            $table->foreignIdFor(Voiture::class)->constrained('voitures', 'id_voiture');
            $table->foreignIdFor(Location::class)->constrained('locations', 'id_location');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retraits');
    }
};
