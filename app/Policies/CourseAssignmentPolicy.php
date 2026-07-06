<?php

namespace App\Policies;

use App\Models\CourseAssignment;
use App\Models\User;

class CourseAssignmentPolicy
{
    public function view(User $user, CourseAssignment $assignment): bool
    {
        return $user->isTeacher()
            && $user->teacher
            && $user->teacher->id === $assignment->teacher_id;
    }

    public function gradeStudents(User $user, CourseAssignment $assignment): bool
    {
        if (! $user->isTeacher() || ! $user->teacher) {
            return false;
        }

        if ($user->teacher->id !== $assignment->teacher_id) {
            return false;
        }

        return ! $assignment->is_locked;
    }

    public function lock(User $user, CourseAssignment $assignment): bool
    {
        return $this->gradeStudents($user, $assignment);
    }
}
