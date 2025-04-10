<?php

use App\Models\Avenant;
use App\Models\Client;
use App\Models\Garantie;
use App\Models\Retour;
use App\Models\Retrait;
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
        Schema::create('locations', function (Blueprint $table) {
            $table->id('id_location');
            $table->string('liste_location_location');
            $table->date('debut_location');
            $table->date('fin_location');
            $table->enum('etat_location', ['en cours', 'terminée']);
            $table->decimal('prix_location', 10, 2);
            $table->foreignIdFor(Client::class)->constrained('clients', 'id_client');
            $table->foreignIdFor(Voiture::class)->constrained('voitures', 'id_voiture');
            $table->foreignIdFor(Garantie::class)->constrained('garanties', 'id_garantie');
            $table->foreignIdFor(Avenant::class)->constrained('avenants', 'id_avenant');
            $table->foreignIdFor(Retour::class)->constrained('retours', 'id_retour');
            $table->foreignIdFor(Retrait::class)->constrained('retraits', 'id_retrait');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
