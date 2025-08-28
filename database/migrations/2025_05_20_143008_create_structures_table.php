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
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->string('nom_structure', 50);
            $table->string('acronyme', 50)->nullable();
            $table->string('type_demande', 50)->nullable();
            $table->string('categorie_juridique', 50)->nullable();
            $table->string('profil_cible', 50)->nullable();
            $table->string('date_creation', 50)->nullable();
            $table->string('pays', 50)->nullable();
            $table->string('province', 50)->nullable();
            $table->string('region', 50)->nullable();
            $table->string('adresse', 50)->nullable();
            $table->string('site_web', 50)->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('responsable_nom', 50)->nullable();
            $table->string('responsable_fonction', 50)->nullable();
            $table->string('responsable_telephone', 50)->nullable();
            $table->string('responsable_email', 50)->nullable();
            $table->text('objectifs')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->enum('zone_intervention', ['Rurale', 'Nationale', 'Internationale'])->nullable();
            $table->text('partenaires')->nullable();
            $table->text('exp_mobilisation_ressources')->nullable();
            $table->text('exp_mobilisation_soutien')->nullable();
            $table->text('autre_experiences')->nullable();
            $table->text('attentes')->nullable();
            $table->string('recepisse')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structures');
    }
};