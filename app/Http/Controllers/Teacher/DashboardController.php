<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseAssignment;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user()->teacher;
        abort_unless($teacher, 403);

        $assignments = CourseAssignment::with(['subject', 'group.major', 'academicYear', 'semester'])
            ->where('teacher_id', $teacher->id)
            ->get();

        // Group by major.name → group.name
        $grouped = $assignments->groupBy(fn ($a) => $a->group->major->name ?? '—')
            ->map(fn ($byMajor) => $byMajor->groupBy(fn ($a) => $a->group->name));

        return view('teacher.dashboard', compact('grouped'));
    }
}
