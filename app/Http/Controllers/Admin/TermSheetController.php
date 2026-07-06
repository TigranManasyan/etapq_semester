<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TermSheetExport;
use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\CourseAssignment;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Semester;
use App\Services\GradeSheetService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TermSheetController extends Controller
{
    public function __construct(protected GradeSheetService $service)
    {
    }

    public function form()
    {
        return view('admin.term-sheets.form', [
            'groups' => Group::with('major')->orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
            'semesters' => Semester::with('academicYear')->get(),
        ]);
    }

    public function show(Request $request)
    {
        $params = $this->validateParams($request);
        [$group, $year, $semester] = $this->resolve($params);
        $sheet = $this->service->build($group, $year, $semester);

        return view('admin.term-sheets.show', compact('sheet'));
    }

    public function updateGrade(Request $request)
    {
        $data = $request->validate([
            'course_assignment_id' => ['required', 'exists:course_assignments,id'],
            'student_id' => ['required', 'exists:students,id'],
            'grade' => ['nullable', 'numeric', 'min:0', 'max:10'],
        ]);

        $grade = Grade::updateOrCreate(
            [
                'course_assignment_id' => $data['course_assignment_id'],
                'student_id' => $data['student_id'],
            ],
            ['grade' => $data['grade'] ?? null]
        );

        return response()->json(['ok' => true, 'message' => 'Գնահատականը պահպանվեց.', 'data' => $grade]);
    }

    public function pdf(Request $request)
    {
        $params = $this->validateParams($request);
        [$group, $year, $semester] = $this->resolve($params);
        $sheet = $this->service->build($group, $year, $semester);

        $pdf = Pdf::loadView('pdf.term-sheet', compact('sheet'))
            ->setPaper('a4', 'landscape');

        $filename = sprintf(
            'Ամփոփագիր-%s-%s-%s.pdf',
            $group->name,
            $year->label,
            $semester->name
        );

        return $pdf->download($filename);
    }

    public function excel(Request $request)
    {
        $params = $this->validateParams($request);
        [$group, $year, $semester] = $this->resolve($params);

        $filename = sprintf(
            'Ամփոփագիր-%s-%s-%s.xlsx',
            $group->name,
            $year->label,
            $semester->name
        );

        return Excel::download(
            new TermSheetExport($group, $year, $semester, $this->service),
            $filename
        );
    }

    protected function validateParams(Request $request): array
    {
        return $request->validate([
            'group_id' => ['required', 'exists:groups,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
        ]);
    }

    protected function resolve(array $params): array
    {
        return [
            Group::with('major')->findOrFail($params['group_id']),
            AcademicYear::findOrFail($params['academic_year_id']),
            Semester::findOrFail($params['semester_id']),
        ];
    }
}
