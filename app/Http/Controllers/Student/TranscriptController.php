<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\CourseAssignment;
use App\Models\Semester;
use Illuminate\Http\Request;

class TranscriptController extends Controller
{
    public function show(Request $request)
    {
        $student = auth()->user()->student;
        abort_unless($student, 403);

        $params = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
        ]);

        $year = AcademicYear::findOrFail($params['academic_year_id']);
        $semester = Semester::findOrFail($params['semester_id']);

        $assignments = CourseAssignment::with(['subject', 'teacher'])
            ->where('group_id', $student->group_id)
            ->where('academic_year_id', $year->id)
            ->where('semester_id', $semester->id)
            ->get();

        $rows = $assignments->map(function ($assignment) use ($student) {
            $grade = $assignment->grades()
                ->where('student_id', $student->id)
                ->first();

            return [
                'subject' => $assignment->subject,
                'teacher' => $assignment->teacher,
                'grade' => $grade?->grade,
            ];
        });

        return view('student.transcript', [
            'student' => $student->load('group.major'),
            'year' => $year,
            'semester' => $semester,
            'rows' => $rows,
        ]);
    }
}
