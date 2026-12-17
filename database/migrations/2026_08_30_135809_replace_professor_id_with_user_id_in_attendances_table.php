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
        Schema::table('attendances', function (Blueprint $table) {
        
        $table->dropForeign(['professor_id']);
        $table->dropColumn('professor_id');
        });

        Schema::table('attendances', function (Blueprint $table) {
        $table->foreignId('user_id')
        ->constrained('users')
        ->onDelete('cascade');
        });
       }

    /**
     * Reve*se the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            $table->dropForeign(['user_id']);

            $table->renameColumn('professor_id', 'user_id');
        });

        Schema::table('attendances', function (Blueprint $table) {

            $table->foreign('professor_id')
                ->references('id')
                ->on('professors')
                ->cascadeOnDelete();
        });
    }
};

