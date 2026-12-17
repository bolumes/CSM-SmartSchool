<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_matiere', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->foreignId('classe_id')
                  ->constrained('classes')
                  ->onDelete('cascade');

            $table->foreignId('matiere_id')
                  ->constrained('matieres')
                  ->onDelete('cascade');

            $table->foreignId('annee_scolaire_id')
                  ->constrained('annees_scolaires')
                  ->onDelete('cascade');

            $table->timestamps();

            $table->unique([
                'user_id',
                'classe_id',
                'matiere_id',
                'annee_scolaire_id'
            ], 'user_matiere_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_matiere');
    }
};