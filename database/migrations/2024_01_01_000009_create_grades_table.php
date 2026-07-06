<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->integer('grade')->nullable();
            $table->timestamps();

            $table->unique(['course_assignment_id', 'student_id'], 'grades_assignment_student_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
