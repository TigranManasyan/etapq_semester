<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function upsert(Request $request, CourseAssignment $course_assignment)
    {
        $this->authorize('gradeStudents', $course_assignment);

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'grade' => ['nullable', 'numeric', 'min:0', 'max:10'],
        ]);

        abort_unless(
            $course_assignment->group->students()->whereKey($data['student_id'])->exists(),
            422,
            'Ուսանողը խմբին չի պատկանում.'
        );

        $grade = Grade::updateOrCreate(
            [
                'course_assignment_id' => $course_assignment->id,
                'student_id' => $data['student_id'],
            ],
            ['grade' => $data['grade'] ?? null]
        );

        return response()->json([
            'ok' => true,
            'message' => 'Պահպանված է',
            'data' => [
                'student_id' => (int) $data['student_id'],
                'grade' => $grade->grade !== null ? (float) $grade->grade : null,
            ],
        ]);
    }
}
