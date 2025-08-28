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
        Schema::create('structures_formees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('structure_id')->constrained('structures')->onDelete('cascade');
            $table->enum('programme', ['CtGA', 'GfC']);
            $table->enum('type_formation', ['MS', 'MRL', 'Cofinanacement']);
            $table->year('annee')->nullable();
            $table->text('commentaire')->nullable();
            // Données liées au projet mis en œuvre
            $table->string('titre_projet')->nullable();
            $table->text('description')->nullable();
            $table->date('date_debut')->nullable();
            $table->string('domaine_projet')->nullable(); // Peut être une FK vers `domaines` plus tard
            $table->string('zone_intervention')->nullable();
            $table->string('beneficiaires')->nullable(); // format texte libre ou JSON si structuré
            $table->unsignedBigInteger('montant_projet')->nullable();
            $table->unsignedBigInteger('montant_mobilise')->nullable();
            $table->string('rapport_pdf')->nullable(); // Chemin du fichier PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structures_formees');
    }
};