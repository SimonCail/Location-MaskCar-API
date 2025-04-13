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
            $table->id();
            $table->string('liste_location');
            $table->date('debut_location');
            $table->date('fin_location');
            $table->enum('etat_location', ['en cours', 'terminée' , 'annulée']);
            $table->decimal('prix_location', 10, 2);
            $table->foreignIdFor(Client::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Voiture::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Garantie::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Avenant::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Retour::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Retrait::class)->constrained()->onDelete('cascade');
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
