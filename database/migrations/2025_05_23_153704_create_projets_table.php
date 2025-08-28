<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjetsTable extends Migration
{
    public function up()
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id(); // id BIGINT [pk, increment]
            $table->string('type', 50)->nullable(); // type VARCHAR(50)
            $table->string('titre', 50)->nullable();            // titre VARCHAR(50)
            $table->string('rapport')->nullable(); // rapport VARCHAR(255) (ajouté pour stocker le nom du fichier de rapport)
            $table->text('description')->nullable(); // description TEXT
            $table->foreignId('structure_id')->constrained('structures')->onDelete('cascade'); // relation et suppression en cascade


            $table->timestamps(); // created_at & updated_at avec valeurs par défaut
        });
    }

    public function down()
    {
        Schema::dropIfExists('projets');
    }
}
