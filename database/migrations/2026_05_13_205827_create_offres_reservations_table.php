<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offres_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appartement_id')->constrained('appartements')->cascadeOnDelete();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->decimal('prix_echelle_inf_10', 8, 2);
            $table->decimal('prix_echelle_sup_11', 8, 2);
            $table->integer('nombre_places');
            $table->enum('statut', ['ouverte', 'fermee', 'expiree'])->default('ouverte');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offres_reservations');
    }
};