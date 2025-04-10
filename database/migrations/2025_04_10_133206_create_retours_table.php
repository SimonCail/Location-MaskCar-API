<?php

use App\Models\Client;
use App\Models\Location;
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
        Schema::create('retours', function (Blueprint $table) {
            $table->id('id_retour');
            $table->date('date_retour');
            $table->unsignedInteger('kilometrage');
            $table->enum('niveau_essence' , ['Faible', 'Moyen', 'Plein']);
            $table->string('etat_exterieur');
            $table->string('etat_interieur');
            $table->string('commentaire');
            $table->foreignIdFor(Voiture::class)->constrained('voitures', 'id_voiture');
            $table->foreignIdFor(Location::class)->constrained('locations', 'id_location');
            $table->foreignIdFor(Client::class)->constrained('clients', 'id_client');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retours');
    }
};
