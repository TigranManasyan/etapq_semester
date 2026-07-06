<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->boolean('is_locked')->default(false);
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['teacher_id', 'subject_id', 'group_id', 'academic_year_id', 'semester_id'],
                'course_assignments_unique'
            );
            $table->index(['group_id', 'academic_year_id', 'semester_id'], 'course_assignments_group_term_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignments');
    }
};
