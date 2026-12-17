<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {

            $table->dropForeign(['professor_id']);
            $table->dropColumn('professor_id');

            $table->foreignId('user_id')
                ->after('matiere_id')
                ->constrained('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            $table->foreignId('professor_id')
                ->after('matiere_id')
                ->constrained('professors')
                ->onDelete('cascade');
        });
    }
};