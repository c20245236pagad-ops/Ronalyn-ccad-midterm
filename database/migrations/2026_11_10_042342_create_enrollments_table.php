<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trainee_id')
                ->constrained('trainees')
                ->cascadeOnDelete();

            $table->foreignId('trade_course_id')
                ->constrained('trade_courses')
                ->restrictOnDelete();

            $table->decimal('assessment_score', 5, 2)
                ->nullable();

            $table->timestamps();

            $table->unique(
                ['trainee_id', 'trade_course_id'],
                'unique_trainee_course'
            );

            $table->index('assessment_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
