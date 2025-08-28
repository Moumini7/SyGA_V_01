<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('structure_formee_id')->constrained('structures_formees')->onDelete('cascade');
            $table->date('date_suivi');
            $table->text('action_realisee');
            $table->text('resultat_suivi');
            $table->text('difficulte_rencontree')->nullable();
            $table->text('solution_proposee')->nullable();
            $table->text('suggestion_proposee')->nullable();
            $table->text('suggestion_suiveur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivis');
    }
};