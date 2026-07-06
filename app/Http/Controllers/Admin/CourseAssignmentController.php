<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\CourseAssignment;
use App\Models\Group;
use App\Models\Semester;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $assignments = CourseAssignment::with(['teacher', 'subject', 'group.major', 'academicYear', 'semester'])
            ->when($request->filled('year_id'), fn ($q) => $q->where('academic_year_id', $request->year_id))
            ->when($request->filled('semester_id'), fn ($q) => $q->where('semester_id', $request->semester_id))
            ->when($request->filled('group_id'), fn ($q) => $q->where('group_id', $request->group_id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.course-assignments.index', [
            'assignments' => $assignments,
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
            'semesters' => Semester::with('academicYear')->get(),
            'groups' => Group::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.course-assignments.form', $this->formData(new CourseAssignment()));
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        CourseAssignment::create($data);

        return $this->done($request, 'Առարկան կցվեց.');
    }

    public function edit(CourseAssignment $course_assignment)
    {
        return view('admin.course-assignments.form', $this->formData($course_assignment));
    }

    public function update(Request $request, CourseAssignment $course_assignment)
    {
        $data = $this->validateInput($request, $course_assignment->id);
        $course_assignment->update($data);

        return $this->done($request, 'Առարկան թարմացվեց.');
    }

    public function destroy(Request $request, CourseAssignment $course_assignment)
    {
        $course_assignment->delete();

        return $this->done($request, 'Առարկան ջնջվեց.');
    }

    protected function validateInput(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'group_id' => ['required', 'exists:groups,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_id' => ['required', 'exists:semesters,id',
                Rule::unique('course_assignments')->where(fn ($q) => $q
                    ->where('teacher_id', $request->teacher_id)
                    ->where('subject_id', $request->subject_id)
                    ->where('group_id', $request->group_id)
                    ->where('academic_year_id', $request->academic_year_id)
                )->ignore($ignoreId),
            ],
        ]);
    }

    protected function formData(CourseAssignment $assignment): array
    {
        return [
            'assignment' => $assignment,
            'teachers' => Teacher::orderBy('last_name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'groups' => Group::with('major')->orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('starts_on')->get(),
            'semesters' => Semester::with('academicYear')->get(),
        ];
    }

    protected function done(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->route('admin.course-assignments.index')->with('status', $message);
    }
}
