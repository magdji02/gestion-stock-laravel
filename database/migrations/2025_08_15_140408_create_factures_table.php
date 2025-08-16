<?php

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
            $table->id();
            $table->string('numero_facture')->unique();
            $table->string('client_nom');
            $table->text('client_adresse')->nullable();
            $table->decimal('taux_tva', 5, 2)->default(18.00);
            $table->decimal('sous_total', 10, 2)->default(0);
            $table->decimal('montant_tva', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('statut', ['brouillon', 'envoyee', 'payee'])->default('brouillon');
            $table->timestamp('date_facture');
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
