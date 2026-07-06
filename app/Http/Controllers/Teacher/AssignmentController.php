<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function show(CourseAssignment $course_assignment)
    {
        $this->authorizeOwner($course_assignment);

        $course_assignment->load(['subject', 'group.major', 'academicYear', 'semester']);

        $students = $course_assignment->group
            ->students()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $grades = $course_assignment->grades()
            ->get()
            ->keyBy('student_id');

        return view('teacher.assignment', [
            'assignment' => $course_assignment,
            'students' => $students,
            'grades' => $grades,
        ]);
    }

    public function lock(Request $request, CourseAssignment $course_assignment)
    {
        $this->authorize('lock', $course_assignment);

        $course_assignment->update([
            'is_locked' => true,
            'locked_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Գնահատականը դրված է.']);
        }

        return redirect()->route('teacher.assignments.show', $course_assignment)
            ->with('status', 'Գնահատականը դրված է.');
    }

    protected function authorizeOwner(CourseAssignment $assignment): void
    {
        $teacher = auth()->user()->teacher;
        abort_unless($teacher && $teacher->id === $assignment->teacher_id, 403);
    }
}
