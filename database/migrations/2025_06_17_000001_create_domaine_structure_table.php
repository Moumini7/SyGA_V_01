<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('domainestructures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('structure_id');
            $table->string('nom_domaine', 255)->nullable();
            $table->timestamps();

            // Optionnel : clé étrangère vers la table structures
            $table->foreign('structure_id')->references('id')->on('structures')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domaine_structure');
    }
};