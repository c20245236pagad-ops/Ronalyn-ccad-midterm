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
        if (!Schema::hasTable('trainees')) {
            Schema::create('trainees', function (Blueprint $table) {
                $table->id();
                $table->string('trainee_name', 150);
                $table->string('trainee_email', 150);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally empty: the earlier trainees migration owns this table.
    }
};
