<?php

use App\Models\Client;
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
        Schema::create('factures', function (Blueprint $table) {
            $table->id('id_facture');
            $table->string('nom_rue_facture');
            $table->string('num_rue_facture');
            $table->string('code_postal_facture');
            $table->string('ville_facture');
            $table->string('pays_facture');
            $table->foreignIdFor(Client::class)->constrained('clients' , 'id_client');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
