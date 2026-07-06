<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Semester;

class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        abort_unless($student, 403);

        return view('student.dashboard', [
            'student' => $student->load('group.major'),
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
            'semesters' => Semester::with('academicYear')->get(),
        ]);
    }
}
