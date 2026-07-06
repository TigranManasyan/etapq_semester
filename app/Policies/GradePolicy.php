<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function update(User $user, Grade $grade): bool
    {
        if (! $user->isTeacher() || ! $user->teacher) {
            return false;
        }

        $assignment = $grade->courseAssignment;

        return $assignment
            && $assignment->teacher_id === $user->teacher->id
            && ! $assignment->is_locked;
    }
}
